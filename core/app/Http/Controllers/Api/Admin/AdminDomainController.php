<?php

namespace App\Http\Controllers\Api\Admin;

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
        
        return responseSuccess('success', ['Data fetched successfully'], ['domains' => $domains]);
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
                return responseSuccess('success', ['Domain verified successfully!']);
            } else {
                $domain->verification_status = 'failed';
                $domain->save();
                return responseError('validation_error', ['CNAME record not found or does not match the target.']);
            }
        } catch (\Exception $e) {
            return responseError('validation_error', ['An error occurred during domain verification: ' . $e->getMessage()]);
        }

        return responseSuccess('success', ['Action completed']);
    }

    public function updateStatus(Request $request, $id)
    {
        $domain = TenantCustomDomain::findOrFail($id);
        
        if ($domain->verification_status != 'verified') {
            return responseError('validation_error', ['You can only activate or deactivate a verified domain.']);
        }

        $domain->is_active = !$domain->is_active;
        $domain->save();

        $message = $domain->is_active ? 'activated' : 'deactivated';
        return responseSuccess('success', ["Domain has been {$message} successfully."]);
    }
}
