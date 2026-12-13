<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;

class ContactEnquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactEnquiry::latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $enquiries = $query->paginate(10)->withQueryString();

        $totalEnquiries = ContactEnquiry::count();
        $pendingEnquiries = ContactEnquiry::where('status', 'pending')->count();
        $readEnquiries = ContactEnquiry::where('status', 'read')->count();
        $resolvedEnquiries = ContactEnquiry::where('status', 'resolved')->count();

        return view('admin.enquiries.index', compact(
            'enquiries',
            'totalEnquiries',
            'pendingEnquiries',
            'readEnquiries',
            'resolvedEnquiries'
        ));
    }

    public function show(ContactEnquiry $enquiry)
    {
        if ($enquiry->status === 'pending') {
            $enquiry->update(['status' => 'read']);
        }

        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function updateStatus(Request $request, ContactEnquiry $enquiry)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,read,resolved',
        ]);

        $enquiry->update($validated);

        return back()->with('success', 'Enquiry status updated successfully!');
    }

    public function destroy(ContactEnquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()
            ->route('admin.enquiries.index')
            ->with('success', 'Enquiry deleted successfully!');
    }
}

