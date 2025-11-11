<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OrganizationController extends Controller
{

    public function showForm()
    {
        return view('organization-register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'official_email' => 'required|email',
            'contact_person' => 'required|string|max:255',
            'contact_person_email' => 'required|email',
            'country' => 'required|string',
            'scope' => 'required|string',
            'login_email' => 'required|email|unique:organizations,login_email',
            'password' => 'required|confirmed|min:6',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $organization = Organization::create($validated);

       
        Mail::raw(
            "Bonjour {$organization->organization_name}, votre inscription au FSM 2026 est confirmée !",
            function ($message) use ($organization) {
                $message->to($organization->official_email)
                    ->subject('Confirmation d’inscription – FSM 2026');
            }
        );

        return redirect('/')->with('success', 'Inscription réussie ! Un mail de confirmation vous a été envoyé.');
    }
}
