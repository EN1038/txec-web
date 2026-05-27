<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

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

    public function blog()
    {
        $featured = \App\Models\BlogPost::with('author')->where('status', 'published')->orderBy('published_at', 'desc')->first();

        $exclusive = \App\Models\BlogPost::with('author')->where('status', 'published')->where('access_level', 'exclusive');
        if ($featured) $exclusive->where('id', '!=', $featured->id);
        $exclusive = $exclusive->orderBy('published_at', 'desc')->take(6)->get();

        $public = \App\Models\BlogPost::with('author')->where('status', 'published')->where('access_level', 'public');
        if ($featured) $public->where('id', '!=', $featured->id);
        $public = $public->orderBy('published_at', 'desc')->paginate(12);

        return view('txec.blog', compact('featured', 'exclusive', 'public'));
    }

    public function blogDetail($id)
    {
        $post = \App\Models\BlogPost::with('author')->where('status', 'published')->findOrFail($id);
        $relatedPosts = \App\Models\BlogPost::with('author')->where('status', 'published')->where('id', '!=', $id)->inRandomOrder()->take(3)->get();
        return view('txec.blog-detail', compact('post', 'relatedPosts'));
    }

    public function articles(Request $request)
    {
        $query = \App\Models\Article::with('author')->where('status', 'published');
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $featured = (clone $query)->orderBy('published_at', 'desc')->first();

        $exclusive = (clone $query)->where('access_level', 'exclusive');
        if ($featured) $exclusive->where('id', '!=', $featured->id);
        $exclusive = $exclusive->orderBy('published_at', 'desc')->take(6)->get();

        $public = (clone $query)->where('access_level', 'public');
        if ($featured) $public->where('id', '!=', $featured->id);
        $public = $public->orderBy('published_at', 'desc')->paginate(12);

        return view('txec.articles', compact('featured', 'exclusive', 'public'));
    }

    public function articleDetail($id)
    {
        $article = \App\Models\Article::with('author')->where('status', 'published')->findOrFail($id);

        // Exclusivity check is handled by middleware on the route
        $relatedArticles = \App\Models\Article::with('author')->where('status', 'published')->where('id', '!=', $id)->inRandomOrder()->take(3)->get();

        return view('txec.article-detail', compact('article', 'relatedArticles'));
    }

    public function submitRegister(Request $request)
    {
        $validated = $request->validate([
            'org_name'     => 'required|string|max:255',
            'industry'     => 'required|string|max:100',
            'org_size'     => 'required|string|max:50',
            'firstname'    => 'required|string|max:255',
            'lastname'     => 'required|string|max:255',
            'birthdate'    => 'nullable|date',
            'gender'       => 'nullable|string|max:20',
            'position'     => 'nullable|string|max:100',
            'email'        => 'required|email|max:255|unique:users,email',
            'phone'        => 'nullable|string|max:20',
            'password'     => ['required', 'confirmed', Password::min(8)],
            'package'      => 'required|string|max:100',
            'consent'      => 'accepted',
        ], [
            'email.unique'          => 'อีเมลนี้ถูกใช้งานแล้ว กรุณาใช้อีเมลอื่น',
            'email.required'        => 'กรุณากรอกอีเมล',
            'email.email'           => 'รูปแบบอีเมลไม่ถูกต้อง',
            'password.confirmed'    => 'รหัสผ่านและการยืนยันรหัสผ่านไม่ตรงกัน',
            'password.min'          => 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร',
            'org_name.required'     => 'กรุณากรอกชื่อองค์กร',
            'firstname.required'    => 'กรุณากรอกชื่อ',
            'lastname.required'     => 'กรุณากรอกนามสกุล',
            'industry.required'     => 'กรุณาเลือกอุตสาหกรรม',
            'org_size.required'     => 'กรุณาเลือกขนาดองค์กร',
            'package.required'      => 'กรุณาเลือกแพ็คเกจ',
            'consent.accepted'      => 'กรุณายินยอมนโยบายความเป็นส่วนตัว PDPA',
        ]);

        $interests = $request->input('interest', []);
        $interests = is_array($interests) ? $interests : [];

        \App\Models\Member::create([
            'name'               => $validated['firstname'] . ' ' . $validated['lastname'],
            'firstname'          => $validated['firstname'],
            'lastname'           => $validated['lastname'],
            'birthdate'          => $validated['birthdate'] ?? null,
            'gender'             => $validated['gender'] ?? null,
            'email'              => $validated['email'],
            'password'           => Hash::make($validated['password']),
            'phone'              => $validated['phone'] ?? null,
            'org_name'           => $validated['org_name'],
            'position'           => $validated['position'] ?? null,
            'industry'           => $validated['industry'],
            'org_size'           => $validated['org_size'],
            'package'            => $validated['package'],
            'selected_interests' => $interests,
            'timeline'           => $request->input('timeline'),
            'heard_from'         => $request->input('heard_from'),
            'notes'              => $request->input('notes'),
            'pdpa_consent'       => true,
            'pdpa_consented_at'  => now(),
            'status'             => 'pending',
            'role'               => 'member',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'ลงทะเบียนสำเร็จ ทีมงานจะติดต่อกลับภายใน 1 วันทำการ',
        ]);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname'  => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'phone'     => 'nullable|string|max:20',
            'company'   => 'nullable|string|max:255',
            'message'   => 'nullable|string',
        ]);

        \App\Models\Lead::create([
            'type'    => 'contact',
            'name'    => $validated['firstname'] . ' ' . $validated['lastname'],
            'email'   => $validated['email'],
            'phone'   => $request->phone,
            'company' => $request->company,
            'message' => $request->message,
        ]);

        return response()->json(['success' => true]);
    }
}
