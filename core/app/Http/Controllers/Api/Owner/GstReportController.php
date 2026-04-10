<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GstReportController extends Controller
{
    public function gstr1()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'GSTR-1 report retrieved',
            'data' => [
                'report' => []
            ]
        ]);
    }

    public function gstr3b()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'GSTR-3B report retrieved',
            'data' => [
                'report' => []
            ]
        ]);
    }

    public function gstr9()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'GSTR-9 report retrieved',
            'data' => [
                'report' => []
            ]
        ]);
    }

    public function cmp08()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'CMP-08 report retrieved',
            'data' => [
                'report' => []
            ]
        ]);
    }

    public function gstr4()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'GSTR-4 report retrieved',
            'data' => [
                'report' => []
            ]
        ]);
    }
}
