<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    /**
     * Display the account profile page.
     */
    public function profile()
    {
        $user = Auth::user();
        
        if (!$user) {
            // Create a dummy user object for testing if not authenticated
            $user = new \App\Models\User([
                'name' => 'Guest',
                'email' => 'guest@example.com'
            ]);
            $company = new Company();
        } else {
            $company = $user->company ?? new Company();
        }
        
        return view('account.profile', compact('user', 'company'));
    }

    /**
     * Update the user profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only(['name', 'email']));

        return redirect()->route('account.profile')->with('success', 'Profil mis à jour avec succès!');
    }

    /**
     * Update the company information.
     */
    public function updateCompany(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|string|email|max:255',
            'company_phone' => 'nullable|string|max:20',
            'company_address' => 'nullable|string|max:500',
            'company_city' => 'nullable|string|max:100',
            'company_country' => 'nullable|string|max:100',
            'company_postal_code' => 'nullable|string|max:20',
            'company_tax_number' => 'nullable|string|max:50',
            'company_registration_number' => 'nullable|string|max:50',
        ]);

        $companyData = [
            'name' => $request->company_name,
            'email' => $request->company_email,
            'phone' => $request->company_phone,
            'address' => $request->company_address,
            'city' => $request->company_city,
            'country' => $request->company_country,
            'postal_code' => $request->company_postal_code,
            'tax_number' => $request->company_tax_number,
            'registration_number' => $request->company_registration_number,
        ];

        if ($user->company) {
            $user->company->update($companyData);
        } else {
            $companyData['user_id'] = $user->id;
            Company::create($companyData);
        }

        return redirect()->route('account.profile')->with('success', 'Informations de l\'entreprise mises à jour avec succès!');
    }
}
