<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Owner\GstReportController as OwnerGstReportController;
use Illuminate\Http\Request;

/**
 * API wrapper around the owner GST reports. Delegates aggregation to the web
 * controller (single source of truth) and forces JSON output.
 */
class GstReportController extends Controller
{
    private function call(Request $request, string $method)
    {
        $request->headers->set('Accept', 'application/json');
        return app(OwnerGstReportController::class)->{$method}($request);
    }

    public function gstr1(Request $request)  { return $this->call($request, 'gstr1');  }
    public function gstr3b(Request $request) { return $this->call($request, 'gstr3b'); }
    public function gstr9(Request $request)  { return $this->call($request, 'gstr9');  }
    public function cmp08(Request $request)  { return $this->call($request, 'cmp08');  }
    public function gstr4(Request $request)  { return $this->call($request, 'gstr4');  }
}
