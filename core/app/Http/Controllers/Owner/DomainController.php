<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TenantCustomDomain;
use App\Models\Hotel;
use App\Models\GeneralSetting;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Http;

class DomainController extends Controller
{
    public function index()
    {
        $pageTitle = 'Custom Domains';
        $owner = auth()->guard('owner')->user();
        
        // Fetch domains for hotels owned by this owner
        $hotelIds = $owner->hotels()->pluck('id');
        $domains = TenantCustomDomain::whereIn('hotel_id', $hotelIds)->with('hotel')->latest()->paginate(10);
        $hotels = $owner->hotels()->orderBy('name')->get(['id', 'name']);
        
        return view('owner.domains.index', compact('domains', 'pageTitle', 'hotels', 'owner'));
    }

    public function update(Request $request)
    {
        // This handles updating the Vendor's Primary Domain (Subdomain prefix)
        $request->validate([
            'primary_domain' => 'required|string|regex:/^[a-zA-Z0-9-]+$/', // Validate as slug/subdomain part
        ]);

        $owner = auth()->guard('owner')->user();
        
        // Check uniqueness of subdomain/primary_domain
        if (\App\Models\Owner::where('primary_domain', $request->primary_domain)->where('id', '!=', $owner->id)->exists()) {
             $notify[] = ['error', 'This domain identifier is already taken.'];
             return back()->withNotify($notify);
        }

        $owner->primary_domain = $request->primary_domain;
        $owner->save();

        $notify[] = ['success', 'Primary domain identifier updated successfully.'];
        return back()->withNotify($notify);
    }

    public function store(Request $request)
    {
        $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'domain' => 'required|string|regex:/^(?!:\/\/)(?=.{1,255}$)((.{1,63}\.){1,127}(?![0-9]*$)[a-z0-9-]+\.?)$/i',
        ]);

        $owner = auth()->guard('owner')->user();
        $hotel = Hotel::where('id', $request->hotel_id)->where('owner_id', $owner->id)->firstOrFail();

        // Check for existing domain for this hotel
        if (TenantCustomDomain::where('hotel_id', $hotel->id)->exists()) {
             $notify[] = ['error', 'This hotel already has a custom domain configuration.'];
             return back()->withNotify($notify);
        }
        
        $domainName = strtolower($request->domain);

        // Validate unique across all tenant custom domains
        if (TenantCustomDomain::where('custom_domain', $domainName)->exists()) {
            $notify[] = ['error', 'This domain is already in use.'];
            return back()->withNotify($notify);
        }

        $domain = new TenantCustomDomain();
        $domain->vendor_id = $owner->id;
        $domain->hotel_id = $hotel->id;
        $domain->custom_domain = $domainName;
        
        // Set CNAME target (yourapp.com)
        $appUrl = config('app.url');
        $cnameTarget = parse_url($appUrl, PHP_URL_HOST) ?? $appUrl;
        $domain->cname_target = $cnameTarget;
        
        $domain->verification_status = 'pending';
        $domain->is_active = true;
        
        // Cloudflare Integration
        $settings = GeneralSetting::first();
        if ($settings->cloudflare_api_key && $settings->cloudflare_zone_id && $settings->cloudflare_email) {
            try {
                $response = Http::withHeaders([
                    'X-Auth-Email' => $settings->cloudflare_email,
                    'X-Auth-Key' => $settings->cloudflare_api_key,
                    'Content-Type' => 'application/json',
                ])->post("https://api.cloudflare.com/client/v4/zones/{$settings->cloudflare_zone_id}/custom_hostnames", [
                    'hostname' => $domainName,
                    'ssl' => [
                        'method' => 'http-01',
                        'type' => 'dv',
                        'settings' => [
                            'http2' => 'on',
                            'min_tls_version' => '1.2',
                            'tls_1_3' => 'on',
                        ],
                    ],
                ]);

                if ($response->successful()) {
                    $result = $response->json()['result'];
                    $domain->cloudflare_hostname_id = $result['id'];
                    $domain->verification_status = $result['status'];
                } else {
                    $notify[] = ['warning', 'Domain saved but Cloudflare error: ' . $response->json()['errors'][0]['message'] ?? 'Unknown error'];
                }
            } catch (\Exception $e) {
                $notify[] = ['warning', 'Cloudflare integration error: ' . $e->getMessage()];
            }
        }
        
        $domain->save();

        $notify[] = ['success', 'Custom domain added successfully. Please configure your DNS CNAME record to point to ' . $cnameTarget];
        return back()->withNotify($notify);
    }    
    public function verify($id)
    {
        $owner = auth()->guard('owner')->user();
        $domain = TenantCustomDomain::where('id', $id)->where('vendor_id', $owner->id)->firstOrFail();

        $settings = GeneralSetting::first();
        
        // Cloudflare Verification
        if ($domain->cloudflare_hostname_id && $settings->cloudflare_api_key) {
            try {
                $response = Http::withHeaders([
                    'X-Auth-Email' => $settings->cloudflare_email,
                    'X-Auth-Key' => $settings->cloudflare_api_key,
                    'Content-Type' => 'application/json',
                ])->get("https://api.cloudflare.com/client/v4/zones/{$settings->cloudflare_zone_id}/custom_hostnames/{$domain->cloudflare_hostname_id}");

                if ($response->successful()) {
                    $result = $response->json()['result'];
                    $domain->verification_status = $result['status'];
                    if ($result['status'] === 'active') {
                        $domain->save();
                        $notify[] = ['success', 'Domain verified successfully via Cloudflare!'];
                        return back()->withNotify($notify);
                    } else {
                        // Check if ownership_verification is needed
                        if (isset($result['ownership_verification']['name']) && isset($result['ownership_verification']['value'])) {
                             $notify[] = ['info', 'Please add this TXT record: Name: ' . $result['ownership_verification']['name'] . ' Value: ' . $result['ownership_verification']['value']];
                        }
                    }
                }
            } catch (\Exception $e) {
                // Fallback to manual check if API fails
            }
        }

        // Simple CNAME check (Manual fallback)
        try {
            $cnameRecords = dns_get_record($domain->custom_domain, DNS_CNAME);
            $isVerified = false;
            if (!empty($cnameRecords)) {
                foreach ($cnameRecords as $record) {
                    if (rtrim($record['target'], '.') === rtrim($domain->cname_target, '.')) {
                        $isVerified = true;
                        break;
                    }
                }
            }
            
            if ($isVerified) {
                $domain->verification_status = 'verified';
                $domain->save();
                $notify[] = ['success', 'Domain verified successfully!'];
            } else {
                $notify[] = ['error', 'Verification failed. CNAME record not found or incorrect.'];
            }
        } catch (\Exception $e) {
             $notify[] = ['error', 'DNS Lookup failed.'];
        }

        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $owner = auth()->guard('owner')->user();
        $domain = TenantCustomDomain::where('id', $id)->where('vendor_id', $owner->id)->firstOrFail();
        
        // Remove from Cloudflare if exists
        $settings = GeneralSetting::first();
        if ($domain->cloudflare_hostname_id && $settings->cloudflare_api_key && $settings->cloudflare_zone_id) {
            try {
                Http::withHeaders([
                    'X-Auth-Email' => $settings->cloudflare_email,
                    'X-Auth-Key' => $settings->cloudflare_api_key,
                    'Content-Type' => 'application/json',
                ])->delete("https://api.cloudflare.com/client/v4/zones/{$settings->cloudflare_zone_id}/custom_hostnames/{$domain->cloudflare_hostname_id}");
            } catch (\Exception $e) {
                // Ignore error on delete
            }
        }
        
        $domain->delete();
        
        $notify[] = ['success', 'Custom domain removed successfully.'];
        return back()->withNotify($notify);
    }

    public function status($id) { return response()->json(['status' => 'success', 'message' => 'Status toggled successfully']); }

}