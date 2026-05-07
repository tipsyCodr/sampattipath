<?php

namespace App\Http\Controllers;

use App\Models\Solution;
use App\Models\Plan;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display the dynamic plans/form page for a given solution (protection, health, etc.)
     */
    public function show(string $solutionSlug)
    {
        $solution = Solution::where('slug', $solutionSlug)->firstOrFail();
        
        // Load plans with their form templates, template fields, and plan-specific extra fields
        $plans = Plan::where('solution_id', $solution->id)
            ->with(['formTemplate.fields' => function($query) {
                $query->orderBy('order');
            }, 'extraFields' => function($query) {
                $query->orderBy('order');
            }])
            ->get();

        return inertia('Products/Plans', [
            'solution' => $solution,
            'plans' => $plans,
        ]);
    }
}
