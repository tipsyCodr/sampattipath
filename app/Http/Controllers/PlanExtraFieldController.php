<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\FormTemplateExtraField;
use Illuminate\Http\Request;

class PlanExtraFieldController extends Controller
{
    public function store(Request $request, Plan $plan)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'is_required' => 'boolean',
            'options' => 'nullable|array',
            'order' => 'integer',
        ]);

        $plan->extraFields()->create([
            'label' => $request->label,
            'name' => $request->name,
            'type' => $request->type,
            'is_required' => $request->is_required ?? false,
            'options' => $request->options,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->back()->with('success', 'Extra field added successfully');
    }

    public function update(Request $request, FormTemplateExtraField $extraField)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'is_required' => 'boolean',
            'options' => 'nullable|array',
            'order' => 'integer',
        ]);

        $extraField->update([
            'label' => $request->label,
            'name' => $request->name,
            'type' => $request->type,
            'is_required' => $request->is_required,
            'options' => $request->options,
            'order' => $request->order,
        ]);

        return redirect()->back()->with('success', 'Extra field updated successfully');
    }

    public function destroy(FormTemplateExtraField $extraField)
    {
        $extraField->delete();
        return redirect()->back()->with('success', 'Extra field deleted successfully');
    }
}
