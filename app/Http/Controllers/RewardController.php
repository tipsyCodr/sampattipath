<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class RewardController extends Controller
{
    public function list()
    {
        $rewards = Reward::all()->map(function ($reward) {
            if ($reward->photo) {
                $reward->photo = asset('storage/' . $reward->photo);
            }
            return $reward;
        });

        return Inertia::render('Rewards', [
            'rewards' => $rewards,
        ]);
    }
    public function index()
    {
        $rewards = Reward::all()->map(function ($reward) {
            if ($reward->photo) {
                $reward->photo = asset('storage/' . $reward->photo);
            }
            return $reward;
        });

        return Inertia::render('Admin/Rewards/Index', [
            'rewards' => $rewards,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'link' => 'nullable|url',
            'text' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('rewards', 'public');
        }

        Reward::create($validated);

        return redirect()->route('admin.rewards')->with('success', 'Reward created successfully.');
    }

    public function update(Request $request, Reward $reward)
    {
        $validated = $request->validate([
            'link' => 'nullable|url',
            'text' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($reward->photo) {
                Storage::disk('public')->delete($reward->photo);
            }
            $validated['photo'] = $request->file('photo')->store('rewards', 'public');
        }

        $reward->update($validated);

        return redirect()->route('admin.rewards')->with('success', 'Reward updated successfully.');
    }

    public function destroy(Reward $reward)
    {
        if ($reward->photo) {
            Storage::disk('public')->delete($reward->photo);
        }

        $reward->delete();

        return redirect()->route('admin.rewards')->with('success', 'Reward deleted successfully.');
    }
}
