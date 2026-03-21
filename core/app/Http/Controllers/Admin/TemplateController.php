<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Template;

class TemplateController extends Controller
{
    public function index()
    {
        $pageTitle = 'Manage Themes';
        $templates = Template::latest()->get();
        return view('admin.templates.index', compact('pageTitle', 'templates'));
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
            $notify[] = ['error', 'Theme folder already exists. Please delete it first or choose a different slug.'];
            return back()->withNotify($notify);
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

            $notify[] = ['success', 'Theme uploaded and added successfully'];
        } else {
            $notify[] = ['error', 'Failed to open zip file'];
        }

        return back()->withNotify($notify);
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

        $notify[] = ['success', 'Theme updated successfully'];
        return back()->withNotify($notify);
    }

    public function activate($id)
    {
        $template = Template::findOrFail($id);
        $template->is_active = true;
        $template->save();

        $notify[] = ['success', 'Theme activated successfully'];
        return back()->withNotify($notify);
    }

    public function deactivate($id)
    {
        $template = Template::findOrFail($id);
        $template->is_active = false;
        $template->save();

        $notify[] = ['success', 'Theme deactivated successfully'];
        return back()->withNotify($notify);
    }
    
    public function delete($id)
    {
        $template = Template::findOrFail($id);
        // Check if any website is using this template?
        // For now, allow delete (constraints might fail if foreign keys set)
        
        try {
            $template->delete();
            $notify[] = ['success', 'Theme deleted successfully'];
        } catch (\Exception $e) {
            $notify[] = ['error', 'Cannot delete theme. It might be in use.'];
        }
        return back()->withNotify($notify);
    }
}
