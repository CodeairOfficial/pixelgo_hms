<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Lib\FormProcessor;
use App\Models\Form;
use Illuminate\Http\Request;

class OwnerFormController extends Controller
{
    public function setting()
    {
        
        $form = Form::where('act', 'owner_form')->first();
        return responseSuccess('success', ['Data fetched successfully'], ['form' => $form]);
    }

    public function settingUpdate(Request $request)
    {
        $formProcessor = new FormProcessor();
        $generatorValidation = $formProcessor->generatorValidation();
        $request->validate($generatorValidation['rules'], $generatorValidation['messages']);
        $exist = Form::where('act', 'owner_form')->first();
        if ($exist) {
            $isUpdate = true;
        } else {
            $isUpdate = false;
        }
        $formProcessor->generate('owner_form', $isUpdate, 'act');

        return responseSuccess('success', ['Owner form data updated successfully']);
    }
}
