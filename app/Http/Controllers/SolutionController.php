<?php

namespace App\Http\Controllers;

use App\Models\Solution;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SolutionController extends Controller
{
    public function index()
    {
        $solutions = Solution::withCount('plans')->get();
        return inertia('Admin/Solutions', [
            'solutions' => $solutions,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:solutions,name',
        ]);

        Solution::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->back()->with('success', 'Solution created successfully');
    }

    public function update(Request $request, Solution $solution)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:solutions,name,' . $solution->id,
        ]);

        $solution->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->back()->with('success', 'Solution updated successfully');
    }

    public function destroy(Solution $solution)
    {
        $solution->delete();
        return redirect()->back()->with('success', 'Solution deleted successfully');
    }
}
