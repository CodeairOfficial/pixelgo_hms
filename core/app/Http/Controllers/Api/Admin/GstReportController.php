<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GstReportController extends Controller
{
    public function gstr1()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Admin GSTR-1 report retrieved',
            'data' => [
                'report' => []
            ]
        ]);
    }

    public function gstr3b()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Admin GSTR-3B report retrieved',
            'data' => [
                'report' => []
            ]
        ]);
    }

    public function gstr9()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Admin GSTR-9 report retrieved',
            'data' => [
                'report' => []
            ]
        ]);
    }

    public function gstr9c()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Admin GSTR-9C report retrieved',
            'data' => [
                'report' => []
            ]
        ]);
    }

    public function gstr8()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Admin GSTR-8 report retrieved',
            'data' => [
                'report' => []
            ]
        ]);
    }

    public function gstr7()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Admin GSTR-7 report retrieved',
            'data' => [
                'report' => []
            ]
        ]);
    }

    public function gstr5a()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Admin GSTR-5A report retrieved',
            'data' => [
                'report' => []
            ]
        ]);
    }
}
