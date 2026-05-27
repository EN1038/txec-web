<?php

namespace App\Actions\Fortify;

use App\Models\Member;
use App\Models\Lead;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): Member
    {
        Validator::make($input, [
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(Member::class),
            ],
            'password' => $this->passwordRules(),
            'phone' => ['required', 'string', 'max:20'],
            'company_name' => ['required', 'string', 'max:255'],
            'industry' => ['required', 'string', 'max:255'],
            'org_size' => ['required', 'string', 'max:255'],
            'package' => ['required', 'string', 'max:255'],
            'interests' => ['nullable', 'array'],
        ])->validate();

        $nameParts = explode(' ', $input['contact_name'], 2);
        $firstname = $nameParts[0];
        $lastname = count($nameParts) > 1 ? $nameParts[1] : '';

        $packageMap = [
            'Starter (Free)' => 'Free',
            'Tier 1 · Essential' => 'Tier 1',
            'Tier 2 · Professional' => 'Tier 2',
            'Tier 3 · Advanced' => 'Tier 3',
            'Tier 4 · Premium' => 'Tier 4',
            'Enterprise · Unlimited' => 'Enterprise'
        ];
        $mappedPackage = $packageMap[$input['package']] ?? 'Free';

        // Create Member
        $member = Member::create([
            'name' => $input['contact_name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'firstname' => $firstname,
            'lastname' => $lastname,
            'phone' => $input['phone'],
            'org_name' => $input['company_name'],
            'position' => $input['position'] ?? null,
            'industry' => $input['industry'],
            'org_size' => $input['org_size'],
            'package' => $mappedPackage,
            'selected_interests' => $input['interests'] ?? [],
            'timeline' => $input['timeline'] ?? null,
            'heard_from' => $input['heard_from'] ?? null,
            'notes' => $input['message'] ?? null,
            'pdpa_consent' => isset($input['consent']) ? true : false,
            'pdpa_consented_at' => isset($input['consent']) ? now() : null,
            'status' => 'pending', // Can require admin approval or email verification
            'role' => 'member',
        ]);

        // Create Lead for sales team
        Lead::create([
            'type' => 'register',
            'name' => $input['contact_name'],
            'email' => $input['email'],
            'phone' => $input['phone'],
            'company' => $input['company_name'],
            'position' => $input['position'] ?? null,
            'industry' => $input['industry'],
            'package' => $input['package'],
            'interests' => $input['interests'] ?? [],
            'message' => $input['message'] ?? null,
        ]);

        return $member;
    }
}
