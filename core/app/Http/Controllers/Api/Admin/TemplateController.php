<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Template;

class TemplateController extends Controller
{
    public function index()
    {
        
        $templates = Template::latest()->get();
        return responseSuccess('success', ['Data fetched successfully'], ['templates' => $templates]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:templates,slug',
            'theme_file' => 'required|file|mimes:zip',
        ]);

        $slug = $request->slug;
        $path = resource_path("views/themes/{$slug}");

        if (is_dir($path)) {
            return responseError('validation_error', ['Theme folder already exists. Please delete it first or choose a different slug.']);
        }

        $zip = new \ZipArchive;
        $file = $request->file('theme_file');
        
        if ($zip->open($file->getRealPath()) === TRUE) {
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }
            
            $zip->extractTo($path);
            $zip->close();
            
            $template = new Template();
            $template->name = $request->name;
            $template->slug = $request->slug;
            $template->is_active = true;
            $template->save();

            return responseSuccess('success', ['Theme uploaded and added successfully']);
        } else {
            return responseError('validation_error', ['Failed to open zip file']);
        }

        return responseSuccess('success', ['Action completed']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:templates,slug,' . $id,
        ]);

        $template = Template::findOrFail($id);
        $template->name = $request->name;
        $template->slug = $request->slug;
        $template->save();

        return responseSuccess('success', ['Theme updated successfully']);
    }

    public function activate($id)
    {
        $template = Template::findOrFail($id);
        $template->is_active = true;
        $template->save();

        return responseSuccess('success', ['Theme activated successfully']);
    }

    public function deactivate($id)
    {
        $template = Template::findOrFail($id);
        $template->is_active = false;
        $template->save();

        return responseSuccess('success', ['Theme deactivated successfully']);
    }
    
    public function delete($id)
    {
        $template = Template::findOrFail($id);
        // Check if any website is using this template?
        // For now, allow delete (constraints might fail if foreign keys set)
        
        try {
            $template->delete();
            return responseSuccess('success', ['Theme deleted successfully']);
        } catch (\Exception $e) {
            return responseError('validation_error', ['Cannot delete theme. It might be in use.']);
        }
        return responseSuccess('success', ['Action completed']);
    }
}
