<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessDocument;
use Illuminate\Support\Facades\Validator;

class DocumentController extends Controller
{
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'document_type' => 'required|in:gst,liquor_license,fssai,trade_license',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all(), 422);
        }

        $owner_id = auth()->user()->id;
        
        $path = $request->file('file')->store('documents/' . $owner_id, 'public');

        $doc = BusinessDocument::updateOrCreate(
            ['owner_id' => $owner_id, 'document_type' => $request->document_type],
            ['file_path' => $path, 'status' => 'pending']
        );

        return responseSuccess('document_uploaded', ['Document uploaded successfully. Waiting for verification.'], $doc);
    }

    public function index()
    {
        $owner_id = auth()->user()->id;
        $docs = BusinessDocument::where('owner_id', $owner_id)->get();
        return responseSuccess('documents_data', ['Documents fetched successfully'], $docs);
    }
}
