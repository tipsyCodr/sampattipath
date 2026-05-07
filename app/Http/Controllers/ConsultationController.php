<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Consultation;
use Inertia\Inertia;

class ConsultationController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Consultations', [
            'consultations' => Consultation::latest()->paginate(10)
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'planType' => 'required|string',
            'personal.name' => 'required|string',
            'personal.mobile' => 'required|string',
            'personal.email' => 'nullable|email',
        ]);

        Consultation::create([
            'name' => $request->input('personal.name'),
            'mobile' => $request->input('personal.mobile'),
            'email' => $request->input('personal.email'),
            'plan_type' => $request->input('planType'),
            'data' => $request->all(),
        ]);

        return back()->with('success', 'Thank you! We have received your request.');
    }
}
