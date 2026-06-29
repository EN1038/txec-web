<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::orderBy('id', 'desc')->paginate(15);
        return view('admin.members.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.members.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:admin,member',
            'status' => 'nullable|string|in:active,suspended,pending,cancelled',
        ]);

        Member::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status ?? 'active',
        ]);

        return redirect()->route('custom.admin.members.index')->with('success', 'เพิ่มสมาชิกสำเร็จ');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $member->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|string|in:admin,member',
            'status' => 'required|string|in:active,suspended,pending,cancelled',
        ]);

        $member->name = $request->name;
        $member->email = $request->email;
        $member->role = $request->role;
        $member->status = $request->status;

        if ($request->filled('password')) {
            $member->password = Hash::make($request->password);
        }

        $member->save();

        return redirect()->route('custom.admin.members.index')->with('success', 'อัปเดตข้อมูลสมาชิกสำเร็จ');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        // Check if user is trying to delete themselves
        if (auth()->id() === $member->id) {
            return redirect()->route('custom.admin.members.index')->with('error', 'ไม่สามารถลบบัญชีที่กำลังใช้งานอยู่ได้');
        }

        $member->delete();

        return redirect()->route('custom.admin.members.index')->with('success', 'ลบสมาชิกสำเร็จ');
    }

    /**
     * Display a listing of login history.
     */
    public function history()
    {
        $histories = LoginHistory::with('user')->orderBy('login_at', 'desc')->paginate(20);
        return view('admin.members.history', compact('histories'));
    }
}
