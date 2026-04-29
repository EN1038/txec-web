<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TxecController extends Controller
{
    public function index()
    {
        return view('txec.index');
    }

    public function about()
    {
        return view('txec.about');
    }

    public function services()
    {
        return view('txec.services');
    }

    public function packages()
    {
        return view('txec.packages');
    }

    public function register()
    {
        return view('txec.register');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'message' => 'nullable|string',
        ]);

        \App\Models\Lead::create([
            'type' => 'contact',
            'name' => $validated['firstname'] . ' ' . $validated['lastname'],
            'email' => $validated['email'],
            'phone' => $request->phone,
            'company' => $request->company,
            'message' => $request->message,
        ]);

        return response()->json(['success' => true]);
    }

    public function submitRegister(Request $request)
    {
        $validated = $request->validate([
            'contact_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'company_name' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'package' => 'required|string|max:255',
            'interests' => 'nullable|array',
            'message' => 'nullable|string',
        ]);

        \App\Models\Lead::create([
            'type' => 'register',
            'name' => $validated['contact_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'company' => $validated['company_name'],
            'position' => $validated['position'],
            'industry' => $validated['industry'],
            'package' => $validated['package'],
            'interests' => $request->interests,
            'message' => $request->message,
        ]);

        return response()->json(['success' => true]);
    }
}
