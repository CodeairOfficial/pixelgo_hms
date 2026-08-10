<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\TenantCustomDomain;

class AdminDomainController extends Controller
{
    public function index(Request $request)
    {
        $query = TenantCustomDomain::query();

        if ($request->filled('search')) {
            $query->where('custom_domain', 'like', '%' . $request->search . '%')
                ->orWhereHas('vendor', function ($q) use ($request) {
                    $q->where('username', 'like', '%' . $request->search . '%');
                });
        }

        $domains = $query->with('vendor')->latest()->paginate(10);
        $pageTitle = 'All Custom Domains';
        return view('admin.domains.index', compact('domains', 'pageTitle'));
    }

    public function verify(Request $request, $id)
    {
        $domain = TenantCustomDomain::findOrFail($id);

        try {
            $cnameRecords = dns_get_record($domain->custom_domain, DNS_CNAME);
            $isVerified = false;
            if (!empty($cnameRecords)) {
                foreach ($cnameRecords as $record) {
                    if (isset($record['target']) && rtrim($record['target'], '.') === rtrim($domain->cname_target, '.')) {
                        $isVerified = true;
                        break;
                    }
                }
            }

            if ($isVerified) {
                $domain->verification_status = 'verified';
                $domain->last_verified_at = now();
                $domain->save();
                $notify[] = ['success', 'Domain verified successfully!'];
            } else {
                $domain->verification_status = 'failed';
                $domain->save();
                $notify[] = ['error', 'CNAME record not found or does not match the target.'];
            }
        } catch (\Exception $e) {
            $notify[] = ['error', 'An error occurred during domain verification: ' . $e->getMessage()];
        }

        return back()->withNotify($notify);
    }

    public function updateStatus(Request $request, $id)
    {
        $domain = TenantCustomDomain::findOrFail($id);
        
        if ($domain->verification_status != 'verified') {
            $notify[] = ['error', 'You can only activate or deactivate a verified domain.'];
            return back()->withNotify($notify);
        }

        $domain->is_active = !$domain->is_active;
        $domain->save();

        $message = $domain->is_active ? 'activated' : 'deactivated';
        $notify[] = ['success', "Domain has been {$message} successfully."];
        return back()->withNotify($notify);
    }
}
