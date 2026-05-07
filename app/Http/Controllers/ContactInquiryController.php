<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Mail\ContactUsMail;
use Mail;

class ContactInquiryController extends Controller
{
    public function index()
    {
        $inquiries = ContactInquiry::latest()->paginate(15);

        return Inertia::render('Admin/ContactInquiries', [
            'inquiries' => $inquiries
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        ContactInquiry::create($validated);

        //send mail to the admin
        Mail::to(config('mail.from.address'))->send(new ContactUsMail($validated));

        return redirect()->back();
    }
}
