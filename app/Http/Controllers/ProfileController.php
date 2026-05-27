<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\LoginHistory;

class ProfileController extends Controller
{
    public function show()
    {
        $member = Auth::user();
        $loginHistories = LoginHistory::where('user_id', $member->id)
            ->orderBy('login_at', 'desc')
            ->limit(10)
            ->get();

        return view('member.profile', compact('member', 'loginHistories'));
    }

    public function update(Request $request)
    {
        $member = Auth::user();

        $validated = $request->validate([
            'firstname'  => 'required|string|max:100',
            'lastname'   => 'required|string|max:100',
            'phone'      => 'nullable|string|max:20',
            'org_name'   => 'nullable|string|max:255',
            'position'   => 'nullable|string|max:100',
            'industry'   => 'nullable|string|max:100',
            'org_size'   => 'nullable|string|max:50',
        ]);

        $member->update(array_merge($validated, [
            'name' => $validated['firstname'] . ' ' . $validated['lastname'],
        ]));

        return back()->with('success', 'บันทึกข้อมูลเรียบร้อยแล้ว');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password'          => ['required', 'current_password'],
            'password'                  => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('password_success', 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว');
    }
}
