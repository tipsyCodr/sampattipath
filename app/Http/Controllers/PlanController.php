<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Solution;
use App\Models\FormTemplate;
use App\Models\FormTemplateExtraField;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $query = Plan::with('solution', 'formTemplate')->withCount('extraFields');

        if ($request->has('solution_id')) {
            $query->where('solution_id', $request->solution_id);
        }

        $plans = $query->get();
        $solutions = Solution::all();
        $formTemplates = FormTemplate::all();

        return inertia('Admin/Plans', [
            'plans' => $plans,
            'solutions' => $solutions,
            'formTemplates' => $formTemplates,
            'currentSolutionId' => $request->solution_id,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'solution_id' => 'required|exists:solutions,id',
            'form_template_id' => 'required|exists:form_templates,id',
            'name' => 'required|string|max:255',
            'key_points' => 'nullable|string',
        ]);

        Plan::create([
            'solution_id' => $request->solution_id,
            'form_template_id' => $request->form_template_id,
            'name' => $request->name,
            'key_points' => $request->key_points,
        ]);

        return redirect()->back()->with('success', 'Plan created successfully');
    }

    public function update(Request $request, Plan $plan)
    {
        $request->validate([
            'solution_id' => 'required|exists:solutions,id',
            'form_template_id' => 'required|exists:form_templates,id',
            'name' => 'required|string|max:255',
            'key_points' => 'nullable|string',
        ]);

        $plan->update([
            'solution_id' => $request->solution_id,
            'form_template_id' => $request->form_template_id,
            'name' => $request->name,
            'key_points' => $request->key_points,
        ]);

        return redirect()->back()->with('success', 'Plan updated successfully');
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return redirect()->back()->with('success', 'Plan deleted successfully');
    }

    public function extraFields(Plan $plan)
    {
        return inertia('Admin/PlanExtraFields', [
            'plan' => $plan->load('extraFields'),
        ]);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:plans,id'
        ]);

        Plan::whereIn('id', $request->ids)->delete();

        return redirect()->back()->with('success', 'Selected plans deleted successfully');
    }

    public function bulkUpdateTemplate(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:plans,id',
            'form_template_id' => 'required|exists:form_templates,id'
        ]);

        Plan::whereIn('id', $request->ids)->update([
            'form_template_id' => $request->form_template_id
        ]);

        return redirect()->back()->with('success', 'Form template updated for selected plans');
    }

    public function bulkAddExtraFields(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:plans,id',
            'fields' => 'required|array',
            'fields.*.label' => 'required|string',
            'fields.*.name' => 'required|string',
            'fields.*.type' => 'required|string',
            'fields.*.is_required' => 'boolean',
            'fields.*.options' => 'nullable|array',
            'fields.*.order' => 'integer'
        ]);

        foreach ($request->ids as $planId) {
            foreach ($request->fields as $field) {
                FormTemplateExtraField::create([
                    'plan_id' => $planId,
                    'label' => $field['label'],
                    'name' => $field['name'],
                    'type' => $field['type'],
                    'is_required' => $field['is_required'] ?? false,
                    'options' => $field['options'] ?? null,
                    'order' => $field['order'] ?? 0,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Extra fields added to selected plans');
    }

    public function bulkDeleteExtraFields(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:plans,id'
        ]);

        FormTemplateExtraField::whereIn('plan_id', $request->ids)->delete();

        return redirect()->back()->with('success', 'Extra fields deleted for selected plans');
    }

    public function getCommonExtraFields(Request $request)
    {
        $request->validate(['ids' => 'required|array']);
        
        // Find field names that exist in ALL selected plans
        $fieldNames = FormTemplateExtraField::whereIn('plan_id', $request->ids)
            ->select('name')
            ->groupBy('name')
            ->havingRaw('count(distinct plan_id) = ?', [count($request->ids)])
            ->pluck('name');

        // Get details of these fields (just from the first one for the modal)
        $commonFields = FormTemplateExtraField::whereIn('plan_id', $request->ids)
            ->whereIn('name', $fieldNames)
            ->get()
            ->groupBy('name')
            ->map(function($group) {
                return $group->first(); // Take sample data for UI
            })->values();

        return response()->json(['fields' => $commonFields]);
    }

    public function bulkUpdateExtraField(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:plans,id',
            'original_name' => 'required|string',
            'label' => 'required|string',
            'type' => 'required|string',
            'is_required' => 'boolean',
            'options' => 'nullable|array',
        ]);

        FormTemplateExtraField::whereIn('plan_id', $request->ids)
            ->where('name', $request->original_name)
            ->update([
                'label' => $request->label,
                'type' => $request->type,
                'is_required' => $request->is_required,
                'options' => $request->options ? json_encode($request->options) : null,
            ]);

        return redirect()->back()->with('success', 'Common field updated across selected plans');
    }

    public function bulkRemoveExtraField(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:plans,id',
            'field_name' => 'required|string',
        ]);

        FormTemplateExtraField::whereIn('plan_id', $request->ids)
            ->where('name', $request->field_name)
            ->delete();

        return redirect()->back()->with('success', 'Shared field removed from all selected plans');
    }
}
