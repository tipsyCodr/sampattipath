<?php

namespace App\Http\Controllers;

use App\Models\FormTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FormTemplateController extends Controller
{
    public function index()
    {
        $templates = FormTemplate::withCount('fields')->get();
        return inertia('Admin/FormTemplates', [
            'templates' => $templates,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:form_templates,name',
            'description' => 'nullable|string',
        ]);

        FormTemplate::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description ?? '',
        ]);

        return redirect()->back()->with('success', 'Form template created successfully');
    }

    public function update(Request $request, FormTemplate $formTemplate)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:form_templates,name,' . $formTemplate->id,
            'description' => 'nullable|string',
        ]);

        $formTemplate->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Form template updated successfully');
    }

    public function destroy(FormTemplate $formTemplate)
    {
        $formTemplate->delete();
        return redirect()->back()->with('success', 'Form template deleted successfully');
    }

    public function fields(FormTemplate $formTemplate)
    {
        return inertia('Admin/FormFields', [
            'template' => $formTemplate->load('fields'),
        ]);
    }
}
