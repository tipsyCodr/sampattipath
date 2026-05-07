<?php

namespace App\Http\Controllers;

use App\Models\FormField;
use App\Models\FormTemplate;
use Illuminate\Http\Request;

class FormFieldController extends Controller
{
    public function store(Request $request, FormTemplate $formTemplate)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255|unique:form_fields,name',
            'type' => 'required|string', // text, number, select, etc.
            'is_required' => 'boolean',
            'options' => 'nullable|array',
            'order' => 'integer',
        ]);

        $formTemplate->fields()->create([
            'label' => $request->label,
            'name' => $request->name,
            'type' => $request->type,
            'is_required' => $request->is_required ?? false,
            'options' => $request->options,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->back()->with('success', 'Form field added successfully');
    }

    public function update(Request $request, FormField $formField)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255|unique:form_fields,name,' . $formField->id,
            'type' => 'required|string',
            'is_required' => 'boolean',
            'options' => 'nullable|array',
            'order' => 'integer',
        ]);

        $formField->update([
                'label' => $request->label,
                'name' => $request->name,
                'type' => $request->type,
                'is_required' => $request->is_required,
                'options' => $request->options,
                'order' => $request->order,
        ]);

        return redirect()->back()->with('success', 'Form field updated successfully');
    }

    public function destroy(FormField $formField)
    {
        $formField->delete();
        return redirect()->back()->with('success', 'Form field deleted successfully');
    }

    public function reorder(Request $request, FormTemplate $formTemplate)
    {
        $request->validate([
            'fields' => 'required|array',
            'fields.*.id' => 'required|integer|exists:form_fields,id',
            'fields.*.order' => 'required|integer',
        ]);

        foreach ($request->fields as $fieldData) {
            $formTemplate->fields()->where('id', $fieldData['id'])->update(['order' => $fieldData['order']]);
        }

        return redirect()->back()->with('success', 'Form fields reordered successfully');
    }
}
