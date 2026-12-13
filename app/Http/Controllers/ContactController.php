<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactEnquiry;

class ContactController extends Controller
{
    /**
     * Display contact page.
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Store customer enquiry.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|email|max:255',

            'phone' => 'nullable|string|max:20',

            'subject' => 'nullable|string|max:255',

            'message' => 'required|string|max:5000',

        ]);

        ContactEnquiry::create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you! Your enquiry has been submitted successfully. We will get back to you soon.');
    }
}
