<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ContactController extends Controller
{
    /**
     * Display all contact messages with caching and pagination
     */
    public function index()
    {
        // Use a cache version so we can invalidate all paginated pages after stores
        $version = Cache::get('contacts_cache_version', 0);
        $page = request('page', 1);
        $cacheKey = "contacts_paginated_v{$version}_page_{$page}";

        // Cache contacts per page for 1 hour (3600 seconds)
        $contacts = Cache::remember($cacheKey, 3600, function () {
            return Contact::orderBy('created_at', 'desc')->paginate(10);
        });

        // Get statistics (cache for 1 hour)
        $totalContacts = Cache::remember('total_contacts', 3600, function () {
            return Contact::count();
        });

        $uniqueEmails = Cache::remember('unique_emails', 3600, function () {
            return Contact::distinct('email')->count('email');
        });

        $recentContacts = Cache::remember('recent_contacts', 3600, function () {
            return Contact::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();
        });

        return view('Admin.admincontact', compact('contacts', 'totalContacts', 'uniqueEmails', 'recentContacts'));
    }

    /**
     * Store contact message in database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10|max:5000'
        ]);

        Contact::create($validated);

        // Invalidate contact caches so admin page shows latest data immediately
        if (Cache::has('contacts_cache_version')) {
            Cache::increment('contacts_cache_version');
        } else {
            Cache::put('contacts_cache_version', 1);
        }

        Cache::forget('total_contacts');
        Cache::forget('unique_emails');
        Cache::forget('recent_contacts');

        return back()->with('success', 'Your message has been sent successfully! We will get back to you soon.');
    }
}
