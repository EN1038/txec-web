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
        $contactForm = \App\Models\Form::with('customFields')->where('name', 'Contact Us')->first();
        return view('txec.about', compact('contactForm'));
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
        $registerForm = \App\Models\Form::with('customFields')->where('name', 'Registration')->first();
        $packages = \App\Models\Package::where('is_active', true)->orderBy('tier_level', 'asc')->get();
        return view('txec.register', compact('registerForm', 'packages'));
    }

    public function blog()
    {
        // Featured activity: admin-selected via is_featured flag
        $featured = \App\Models\Article::with(['author', 'tags'])
            ->whereIn('content_type', ['activity', 'blog'])
            ->where('status', 'published')
            ->where('is_featured', true)
            ->first();

        // Fallback: if no featured activity set, pick the earliest upcoming event
        if (!$featured) {
            $featured = \App\Models\Article::with(['author', 'tags'])
                ->whereIn('content_type', ['activity', 'blog'])
                ->where('status', 'published')
                ->whereNotNull('event_date')
                ->whereDate('event_date', '>=', now()->toDateString())
                ->orderBy('event_date', 'asc')
                ->first();
        }

        // Other upcoming activities (event_date >= today, excluding featured)
        $upcomingQuery = \App\Models\Article::with(['author', 'tags'])
            ->whereIn('content_type', ['activity', 'blog'])
            ->where('status', 'published')
            ->whereNotNull('event_date')
            ->whereDate('event_date', '>=', now()->toDateString());

        if ($featured) {
            $upcomingQuery->where('id', '!=', $featured->id);
        }

        $upcoming = $upcomingQuery->orderBy('event_date', 'asc')->get();

        // Past events: event_date < today or null, ordered by date descending
        $pastQuery = \App\Models\Article::with(['author', 'tags'])
            ->whereIn('content_type', ['activity', 'blog'])
            ->where('status', 'published')
            ->where(function($q) {
                $q->whereNull('event_date')
                  ->orWhereDate('event_date', '<', now()->toDateString());
            });

        // Exclude featured activity from past events to prevent duplication
        if ($featured) {
            $pastQuery->where('id', '!=', $featured->id);
        }

        $past = $pastQuery->orderByRaw('ISNULL(event_date), event_date DESC')
            ->orderBy('published_at', 'desc')
            ->get();

        // Get tags of type 'activity' or 'content' for filter
        $eventTypes = \App\Models\Category::where('type', 'activity')->orderBy('name_th')->get();

        return view('txec.blog', compact('featured', 'upcoming', 'past', 'eventTypes'));
    }

    public function blogDetail($slugOrId)
    {
        $post = \App\Models\Article::with(['author', 'cmsAuthor'])->whereIn('content_type', ['activity', 'blog'])->where('status', 'published')
            ->where(function($q) use ($slugOrId) {
                if (is_numeric($slugOrId)) {
                    $q->where('id', $slugOrId)->orWhere('slug', $slugOrId)->orWhere('slug_en', $slugOrId);
                } else {
                    $q->where('slug', $slugOrId)->orWhere('slug_en', $slugOrId);
                }
            })->firstOrFail();

        if ($post->access_level === 'exclusive' && !auth()->check()) {
            return redirect()->route('txec.register', ['redirect' => route('txec.blog.detail', $post->frontend_slug)])->with('error', 'กรุณาสมัครสมาชิกเพื่ออ่านเนื้อหา Exclusive นี้');
        }

        $post->increment('view_count');

        $relatedPosts = \App\Models\Article::with('author')->where('status', 'published')->where('content_type', $post->content_type)->where('id', '!=', $post->id)->inRandomOrder()->take(5)->get();
        
        $commentForm = null;
        if ($post->allow_comments && $post->comment_form_id) {
            $commentForm = \App\Models\Form::with('customFields')->find($post->comment_form_id);
        }

        return view('txec.blog-detail', compact('post', 'relatedPosts', 'commentForm'));
    }

    public function downloadResource(Request $request)
    {
        $url = $request->query('url');
        if (!$url || trim($url) === '' || trim($url) === '/storage/') {
            abort(404, 'Invalid URL parameter.');
        }
        
        $path = preg_replace('#^/?storage/#', '', $url);
        $fullPath = storage_path('app/public/' . ltrim($path, '/'));
        
        if (!file_exists($fullPath) || !is_file($fullPath)) {
            abort(404, 'File not found on server.');
        }

        // Prevent path traversal
        if (!str_starts_with(realpath($fullPath), realpath(storage_path('app/public')))) {
            abort(403, 'Unauthorized file access.');
        }
        
        $name = $request->query('name');
        if ($name) {
            $extension = pathinfo($fullPath, PATHINFO_EXTENSION);
            $nameExtension = pathinfo($name, PATHINFO_EXTENSION);
            
            // if name doesn't have an extension, append original extension
            if (!$nameExtension && $extension) {
                $name .= '.' . $extension;
            }
            return response()->download($fullPath, $name);
        }
        
        return response()->download($fullPath);
    }

    public function articles(Request $request)
    {
        $search = $request->input('search');

        $query = \App\Models\Article::with(['author', 'category', 'tags'])
            ->where('status', 'published')
            ->where('content_type', 'article');
            
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category); // Note: might need to be category_id if fixing backend filter later
        }

        // Only show featured if no search is active and we are on page 1 of public
        $featured = null;

        $sort = $request->input('sort', 'newest');
        $orderByCol = 'published_at';
        $orderByDir = 'desc';

        if ($sort === 'oldest') {
            $orderByDir = 'asc';
        } elseif ($sort === 'popular') {
            $orderByCol = 'view_count';
            $orderByDir = 'desc';
        }

        $exclusive = (clone $query)->where('access_level', 'exclusive');
        $exclusive = $exclusive->orderBy($orderByCol, $orderByDir)->paginate(6, ['*'], 'exclusive_page');

        $public = (clone $query); // Include both public and exclusive in 'All Articles' tab
        $public = $public->orderBy($orderByCol, $orderByDir)->paginate(6, ['*'], 'public_page');

        $newsQuery = \App\Models\Article::with(['category', 'tags'])
            ->where('status', 'published')
            ->where('content_type', 'news');
            
        if ($search) {
            $newsQuery->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }
            
        $newsItems = $newsQuery->orderBy($orderByCol, $orderByDir)->paginate(6, ['*'], 'news_page');

        $publicCategories = \App\Models\Category::where('type', 'article')
            ->whereIn('id', function($query) {
                $query->select('category_id')
                      ->from('articles')
                      ->whereNull('deleted_at')
                      ->where('status', 'published')
                      ->where('content_type', 'article'); // Get categories for both public and exclusive
            })->get();

        $exclusiveCategories = \App\Models\Category::where('type', 'article')
            ->whereIn('id', function($query) {
                $query->select('category_id')
                      ->from('articles')
                      ->whereNull('deleted_at')
                      ->where('status', 'published')
                      ->where('content_type', 'article')
                      ->where('access_level', 'exclusive');
            })->get();

        $newsCategories = \App\Models\Category::where('type', 'news')
            ->whereIn('id', function($query) {
                $query->select('category_id')
                      ->from('articles')
                      ->whereNull('deleted_at')
                      ->where('status', 'published')
                      ->where('content_type', 'news');
            })->get();

        return view('txec.articles', compact('featured', 'exclusive', 'public', 'newsItems', 'publicCategories', 'exclusiveCategories', 'newsCategories'));
    }

    public function articleDetail($slugOrId)
    {
        $article = \App\Models\Article::with('author')->where('status', 'published')
            ->where(function($q) use ($slugOrId) {
                if (is_numeric($slugOrId)) {
                    $q->where('id', $slugOrId)->orWhere('slug', $slugOrId)->orWhere('slug_en', $slugOrId);
                } else {
                    $q->where('slug', $slugOrId)->orWhere('slug_en', $slugOrId);
                }
            })->firstOrFail();

        if ($article->access_level === 'exclusive' && !auth()->check()) {
            return redirect()->route('txec.register', ['redirect' => route('txec.article.detail', $article->frontend_slug)])->with('error', 'กรุณาสมัครสมาชิกเพื่ออ่านเนื้อหา Exclusive นี้');
        }

        $article->increment('view_count');

        $relatedArticles = \App\Models\Article::with('author')->where('status', 'published')->where('content_type', $article->content_type)->where('id', '!=', $article->id)->inRandomOrder()->take(3)->get();

        $commentForm = null;
        if ($article->allow_comments && $article->comment_form_id) {
            $commentForm = \App\Models\Form::with('customFields')->find($article->comment_form_id);
        }

        return view('txec.article-detail', compact('article', 'relatedArticles', 'commentForm'));
    }

    public function news(Request $request)
    {
        $newsItems = \App\Models\Article::with('author', 'category')
            ->where('status', 'published')
            ->where('content_type', 'news')
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('txec.news', compact('newsItems'));
    }

    public function newsDetail($slugOrId)
    {
        $news = \App\Models\Article::with('author', 'category')
            ->where('status', 'published')
            ->where('content_type', 'news')
            ->where(function($q) use ($slugOrId) {
                if (is_numeric($slugOrId)) {
                    $q->where('id', $slugOrId)->orWhere('slug', $slugOrId)->orWhere('slug_en', $slugOrId);
                } else {
                    $q->where('slug', $slugOrId)->orWhere('slug_en', $slugOrId);
                }
            })->firstOrFail();

        if ($news->access_level === 'exclusive' && !auth()->check()) {
            return redirect()->route('txec.register', ['redirect' => route('txec.news.detail', $news->frontend_slug)])->with('error', 'กรุณาสมัครสมาชิกเพื่ออ่านเนื้อหา Exclusive นี้');
        }

        $news->increment('view_count');

        $relatedNews = \App\Models\Article::with('author', 'category')
            ->where('status', 'published')
            ->where('content_type', $news->content_type)
            ->where('id', '!=', $news->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        $commentForm = null;
        if ($news->allow_comments && $news->comment_form_id) {
            $commentForm = \App\Models\Form::with('customFields')->find($news->comment_form_id);
        }

        return view('txec.news-detail', compact('news', 'relatedNews', 'commentForm'));
    }

    public function submitRegister(Request $request)
    {
        $registerForm = \App\Models\Form::with('customFields')->where('name', 'Registration')->first();

        // Verify reCAPTCHA
        if (!empty(config('services.recaptcha.secret_key'))) {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            if (!$recaptchaResponse) {
                \Illuminate\Support\Facades\Log::warning('reCAPTCHA Validation Failed: Token is empty');
                return response()->json([
                    'success' => false,
                    'message' => 'ไม่สามารถทำรายการได้ เนื่องจากตรวจพบความเคลื่อนไหวที่ผิดปกติ'
                ], 422);
            }

            $response = \Illuminate\Support\Facades\Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $recaptchaResponse,
                'remoteip' => $request->ip()
            ]);

            $recaptchaData = $response->json();
            \Illuminate\Support\Facades\Log::info('reCAPTCHA Verification', ['response' => $recaptchaData]);

            if (!$recaptchaData['success'] || (isset($recaptchaData['score']) && $recaptchaData['score'] < 0.3)) {
                return response()->json([
                    'success' => false,
                    'message' => 'ไม่สามารถทำรายการได้ เนื่องจากตรวจพบความเคลื่อนไหวที่ผิดปกติ'
                ], 422);
            }
        }

        // 1. Validate fixed fields
        $freeEmailDomains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'live.com', 'icloud.com', 'mail.com', 'aol.com', 'protonmail.com'];
        $rules = [
            'email'        => [
                'required', 
                'email', 
                'max:255', 
                'unique:users,email',
                function ($attribute, $value, $fail) use ($freeEmailDomains) {
                    $domain = substr(strrchr($value, "@"), 1);
                    if (in_array(strtolower($domain), $freeEmailDomains)) {
                        $fail('กรุณาใช้อีเมลขององค์กร (ไม่อนุญาตให้อีเมลฟรี เช่น @gmail.com)');
                    }
                },
            ],
            'password'     => ['required', 'confirmed', Password::min(8)],
            'selected_pkg' => 'required|string|max:100',
            'consent'      => 'accepted',
            'custom_fields'=> 'required|array',
        ];

        $messages = [
            'email.unique'          => 'อีเมลนี้ถูกใช้งานแล้ว กรุณาใช้อีเมลอื่น',
            'email.required'        => 'กรุณากรอกอีเมล',
            'email.email'           => 'รูปแบบอีเมลไม่ถูกต้อง',
            'password.required'     => 'กรุณากรอกรหัสผ่าน',
            'password.confirmed'    => 'รหัสผ่านและการยืนยันรหัสผ่านไม่ตรงกัน',
            'password.min'          => 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร',
            'selected_pkg.required' => 'กรุณาเลือกแพ็คเกจ',
            'consent.accepted'      => 'กรุณายินยอมนโยบายความเป็นส่วนตัว PDPA',
        ];

        // 2. Add dynamic validation rules
        if ($registerForm && $registerForm->customFields->isNotEmpty()) {
            foreach ($registerForm->customFields as $field) {
                if ($field->type === 'html_script') continue;
                $fieldKey = 'custom_fields.' . $field->name;
                $fieldRules = [];
                if ($field->is_required) $fieldRules[] = 'required';
                else $fieldRules[] = 'nullable';

                if (in_array($field->type, ['checkbox', 'checkbox_multiple'], true)) {
                    $fieldRules[] = 'array';
                } elseif ($field->type === 'email') {
                    $fieldRules[] = 'email';
                } else {
                    $fieldRules[] = 'string';
                    $fieldRules[] = 'max:5000';
                }
                $rules[$fieldKey] = implode('|', $fieldRules);
                
                if ($field->is_required) {
                    $messages[$fieldKey . '.required'] = 'กรุณากรอก ' . $field->label;
                }
            }
        }

        $validated = $request->validate($rules, $messages);
        
        $cf = $validated['custom_fields'] ?? [];

        // 3. Map standard keys back to Member model columns
        $firstname = $cf['firstname'] ?? '';
        $lastname = $cf['lastname'] ?? '';
        $name = trim($firstname . ' ' . $lastname);

        $packageMap = [
            'Starter'      => 'Free',
            'Essential'    => 'Tier 1',
            'Professional' => 'Tier 2',
            'Advanced'     => 'Tier 3',
            'Premium'      => 'Tier 4',
            'Unlimited'    => 'Enterprise',
        ];
        $mappedPackage = $packageMap[$validated['selected_pkg']] ?? 'Free';

        $memberData = [
            'name'               => $name,
            'firstname'          => $firstname,
            'lastname'           => $lastname,
            'birthdate'          => $cf['birthdate'] ?? null,
            'gender'             => $cf['gender'] ?? null,
            'email'              => $validated['email'],
            'password'           => Hash::make($validated['password']),
            'phone'              => $cf['phone'] ?? null,
            'org_name'           => $cf['org_name'] ?? '',
            'position'           => $cf['position'] ?? null,
            'industry'           => $cf['industry'] ?? null,
            'org_size'           => $cf['org_size'] ?? null,
            'package'            => $mappedPackage,
            'selected_interests' => $cf['interest'] ?? [],
            'timeline'           => $cf['timeline'] ?? null,
            'heard_from'         => $cf['heard_from'] ?? null,
            'notes'              => $cf['notes'] ?? null,
            'pdpa_consent'       => true,
            'pdpa_consented_at'  => now(),
            'status'             => 'active',
            'role'               => 'member',
            'custom_fields'      => $cf,
        ];

        $otp = sprintf("%06d", mt_rand(1, 999999));
        $ref = strtoupper(\Illuminate\Support\Str::random(6));
        session([
            'registration_data' => $memberData,
            'registration_otp' => $otp,
            'registration_ref' => $ref,
            'registration_otp_time' => now()
        ]);

        try {
            \Illuminate\Support\Facades\Mail::raw("รหัส OTP สำหรับการยืนยันอีเมลของคุณคือ: $otp\nRef: $ref\n\nรหัสนี้จะหมดอายุใน 5 นาที", function ($message) use ($validated) {
                $message->to($validated['email'])
                        ->subject('TXEC Registration OTP');
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการส่งอีเมล OTP กรุณาลองใหม่อีกครั้ง (' . $e->getMessage() . ')'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'require_otp' => true,
            'message' => 'ส่งรหัส OTP ไปยังอีเมลของคุณแล้ว กรุณากรอกเพื่อยืนยัน',
            'ref' => $ref
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|string|size:6']);

        $sessionOtp = session('registration_otp');
        $sessionData = session('registration_data');
        $otpTime = session('registration_otp_time');

        if (!$sessionOtp || !$sessionData || !$otpTime) {
            return response()->json(['success' => false, 'message' => 'เซสชั่นหมดอายุ กรุณาลงทะเบียนใหม่'], 400);
        }

        if (now()->diffInMinutes($otpTime) > 5) {
            return response()->json(['success' => false, 'message' => 'รหัส OTP หมดอายุแล้ว กรุณาขอรหัสใหม่'], 400);
        }

        if ($request->otp !== $sessionOtp) {
            return response()->json(['success' => false, 'message' => 'รหัส OTP ไม่ถูกต้อง'], 400);
        }

        // Create Member
        $sessionData['email_verified_at'] = now();
        $member = \App\Models\Member::create($sessionData);

        try {
            $this->sendRegistrationSuccessMail($sessionData);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Registration success mail failed: ' . $e->getMessage());
        }

        // --- Send to Google Sheets and HubSpot ---
        try {
            $interests = $sessionData['selected_interests'] ?? [];
            
            // 1. Google Sheets Data
            $sheetsData = [
                'package'       => $sessionData['package'] ?? '',
                'org_name'      => $sessionData['org_name'] ?? '',
                'industry'      => $sessionData['industry'] ?? '',
                'org_size'      => $sessionData['org_size'] ?? '',
                'contact_name'  => trim(($sessionData['firstname'] ?? '') . ' ' . ($sessionData['lastname'] ?? '')),
                'position'      => $sessionData['position'] ?? '',
                'email'         => $sessionData['email'] ?? '',
                'phone'         => $sessionData['phone'] ?? '',
                'interest'      => is_array($interests) ? implode(', ', $interests) : '',
                'timeline'      => $sessionData['timeline'] ?? '',
                'heard_from'    => $sessionData['heard_from'] ?? '',
                'notes'         => $sessionData['notes'] ?? '',
                'pdpa_consent'  => 'yes'
            ];

            // Filter out extra custom fields to append to HubSpot message and Sheets
            $handledFields = ['firstname', 'lastname', 'phone', 'org_name', 'position', 'industry', 'org_size', 'interest', 'timeline', 'heard_from', 'notes'];
            $extraFieldsText = "";
            foreach (($sessionData['custom_fields'] ?? []) as $key => $value) {
                if (!in_array($key, $handledFields)) {
                    $valStr = is_array($value) ? implode(', ', $value) : (string)$value;
                    $extraFieldsText .= ucfirst($key) . ': ' . $valStr . "\n";
                    $sheetsData[$key] = $valStr; // Add dynamically to Google Sheets
                }
            }

            // 2. HubSpot Data
            $messageBody = 'แพ็คเกจที่เลือก: ' . ($sessionData['package'] ?? '-') . "\n" .
                           'บริการที่สนใจ: ' . (is_array($interests) ? implode(', ', $interests) : '-') . "\n" .
                           'ขนาดองค์กร: ' . ($sessionData['org_size'] ?? '-') . "\n" .
                           'ระยะเวลา: ' . ($sessionData['timeline'] ?? '-') . "\n" .
                           'รู้จักจาก: ' . ($sessionData['heard_from'] ?? '-') . "\n" .
                           'หมายเหตุ: ' . ($sessionData['notes'] ?? '-');

            if (!empty($extraFieldsText)) {
                $messageBody .= "\n-- ข้อมูลเพิ่มเติม (Custom Fields) --\n" . $extraFieldsText;
            }

            $hsPayload = [
                'fields' => [
                    ['name' => 'email',     'value' => $sessionData['email'] ?? ''],
                    ['name' => 'firstname', 'value' => $sessionData['firstname'] ?? ''],
                    ['name' => 'lastname',  'value' => $sessionData['lastname'] ?? '-'],
                    ['name' => 'phone',     'value' => $sessionData['phone'] ?? ''],
                    ['name' => 'company',   'value' => $sessionData['org_name'] ?? ''],
                    ['name' => 'jobtitle',  'value' => $sessionData['position'] ?? ''],
                    ['name' => 'industry',  'value' => $sessionData['industry'] ?? ''],
                    ['name' => 'message',   'value' => $messageBody]
                ],
                'context' => [
                    'pageUri'  => url()->previous(),
                    'pageName' => 'TXEC Registration Form'
                ]
            ];

            $sheetsUrl = 'https://script.google.com/macros/s/AKfycbwtlNwXPC5jdnVcbtyAeiHv5xZZy2EbRvweirNQUk9jXonFHuXQRbLYJdSllRZ8fciw3w/exec';
            $hsUrl = 'https://api.hsforms.com/submissions/v3/integration/submit/243396439/3681501f-2bf0-45af-a976-b36edf3a8d18';

            // Send asynchronously to avoid slowing down user experience
            \Illuminate\Support\Facades\Http::pool(fn (\Illuminate\Http\Client\Pool $pool) => [
                $pool->post($sheetsUrl, $sheetsData),
                $pool->post($hsUrl, $hsPayload),
            ]);
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('External API Submission Failed: ' . $e->getMessage());
        }
        // -----------------------------------------

        // Log the user in
        \Illuminate\Support\Facades\Auth::login($member);

        session()->forget(['registration_data', 'registration_otp', 'registration_otp_time']);
        session()->flash('status', 'ลงทะเบียนสำเร็จ และเข้าสู่ระบบเรียบร้อยแล้ว');

        $redirectUrl = session()->pull('url.intended', route('profile.show', ['locale' => app()->getLocale() ?? 'th']));

        return response()->json([
            'success' => true,
            'message' => 'ลงทะเบียนสำเร็จ และเข้าสู่ระบบเรียบร้อยแล้ว',
            'redirect' => $redirectUrl,
        ]);
    }

    private function sendRegistrationSuccessMail(array $sessionData): void
    {
        $apiKey = config('services.taximail.api_key');
        $secretKey = config('services.taximail.secret_key');
        if (!$apiKey || !$secretKey) {
            throw new \RuntimeException('Taximail API credentials are not configured');
        }

        $login = \Illuminate\Support\Facades\Http::asForm()->post('https://api.taximail.com/v2/user/login', [
            'api_key' => $apiKey,
            'secret_key' => $secretKey,
        ]);
        $sessionId = $login->json('data.session_id');
        if (!$sessionId) {
            throw new \RuntimeException('Taximail login failed: ' . $login->body());
        }

        $fromEmail = config('mail.from.address');
        $fromName = config('mail.from.name') ?: 'TXEC';
        $toName = trim((string) ($sessionData['name'] ?? ''));
        if ($toName === '') {
            $toName = trim(($sessionData['firstname'] ?? '') . ' ' . ($sessionData['lastname'] ?? ''));
        }
        if ($toName === '') {
            $toName = $sessionData['email'];
        }

        $response = \Illuminate\Support\Facades\Http::asForm()->post('https://api.taximail.com/v2/transactional', [
            'session_id' => $sessionId,
            'message_id' => 'txec_' . uniqid(),
            'transactional_group_name' => config('services.taximail.group', 'Welcome'),
            'subject' => 'ลงทะเบียน TXEC สำเร็จ',
            'to_name' => $toName,
            'to_email' => $sessionData['email'],
            'from_name' => $fromName,
            'from_email' => $fromEmail,
            'reply_name' => $fromName,
            'reply_email' => $fromEmail,
            'template_key' => '180246ac875a9e731a',
            'content_html' => '',
            'content_plain' => '',
            'report_type' => 'Full',
        ]);

        $status = $response->json('status');
        if (!$response->successful() || $status === 'error') {
            throw new \RuntimeException('Taximail send failed: ' . $response->body());
        }
    }

    public function resendOtp()
    {
        $sessionData = session('registration_data');

        if (!$sessionData) {
            return response()->json(['success' => false, 'message' => 'ไม่พบข้อมูลการลงทะเบียน กรุณาลงทะเบียนใหม่'], 400);
        }

        $otp = sprintf("%06d", mt_rand(1, 999999));
        $ref = strtoupper(\Illuminate\Support\Str::random(6));
        session([
            'registration_otp' => $otp,
            'registration_ref' => $ref,
            'registration_otp_time' => now()
        ]);

        try {
            \Illuminate\Support\Facades\Mail::raw("รหัส OTP ใหม่สำหรับการยืนยันอีเมลของคุณคือ: $otp\nRef: $ref\n\nรหัสนี้จะหมดอายุใน 5 นาที", function ($message) use ($sessionData) {
                $message->to($sessionData['email'])
                        ->subject('TXEC Registration OTP (Resend)');
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการส่งอีเมล OTP กรุณาลองใหม่อีกครั้ง'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'ส่งรหัส OTP ใหม่ไปยังอีเมลของคุณแล้ว',
            'ref' => $ref
        ]);
    }

    public function sendResetOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        $recaptchaToken = $request->input('g-recaptcha-response');
        if (config('services.recaptcha.secret_key')) {
            if (empty($recaptchaToken)) {
                return response()->json(['success' => false, 'message' => 'ไม่สามารถยืนยันตัวตนว่าไม่ใช่โปรแกรมอัตโนมัติได้'], 400);
            }
            $cacheKey = 'recaptcha_verify_' . md5($recaptchaToken);
            $body = \Illuminate\Support\Facades\Cache::remember($cacheKey, now()->addMinutes(5), function () use ($recaptchaToken, $request) {
                $response = \Illuminate\Support\Facades\Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $recaptchaToken,
                    'remoteip' => $request->ip()
                ]);
                return $response->json();
            });
            if (!isset($body['success']) || !$body['success'] || (isset($body['score']) && $body['score'] < 0.3)) {
                \Illuminate\Support\Facades\Log::warning('Reset OTP reCAPTCHA failed', ['response' => $body]);
                return response()->json(['success' => false, 'message' => 'การตรวจสอบความปลอดภัยล้มเหลว กรุณาลองใหม่ (การเคลื่อนไหวผิดปกติ)'], 400);
            }
        }
        
        $member = \App\Models\Member::where('email', $request->email)->first();
        if (!$member) {
            return response()->json(['success' => false, 'message' => 'ไม่พบอีเมลนี้ในระบบ'], 400);
        }

        $otp = sprintf("%06d", mt_rand(1, 999999));
        $ref = strtoupper(\Illuminate\Support\Str::random(6));
        session([
            'reset_email' => $request->email,
            'reset_otp' => $otp,
            'reset_ref' => $ref,
            'reset_otp_time' => now()
        ]);

        try {
            \Illuminate\Support\Facades\Mail::raw("รหัส OTP สำหรับการรีเซ็ตรหัสผ่านของคุณคือ: $otp\nRef: $ref\n\nรหัสนี้จะหมดอายุใน 5 นาที", function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('TXEC Password Reset OTP');
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการส่งอีเมล OTP กรุณาลองใหม่อีกครั้ง'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'ส่งรหัส OTP ไปยังอีเมลของคุณแล้ว',
            'ref' => $ref
        ]);
    }

    public function resetPasswordWithOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $sessionEmail = session('reset_email');
        $sessionOtp = session('reset_otp');
        $otpTime = session('reset_otp_time');

        if (!$sessionOtp || !$sessionEmail || !$otpTime || $sessionEmail !== $request->email) {
            return response()->json(['success' => false, 'message' => 'เซสชั่นหมดอายุหรือไม่ถูกต้อง กรุณาขอ OTP ใหม่'], 400);
        }

        if (now()->diffInMinutes($otpTime) > 5) {
            return response()->json(['success' => false, 'message' => 'รหัส OTP หมดอายุแล้ว กรุณาขอรหัสใหม่'], 400);
        }

        if ($request->otp !== $sessionOtp) {
            return response()->json(['success' => false, 'message' => 'รหัส OTP ไม่ถูกต้อง'], 400);
        }

        $member = \App\Models\Member::where('email', $request->email)->first();
        if ($member) {
            $member->password = \Illuminate\Support\Facades\Hash::make($request->password);
            $member->save();
        }

        session()->forget(['reset_email', 'reset_otp', 'reset_otp_time']);

        return response()->json([
            'success' => true,
            'message' => 'รีเซ็ตรหัสผ่านเรียบร้อยแล้ว กรุณาเข้าสู่ระบบด้วยรหัสผ่านใหม่'
        ]);
    }

    public function submitContact(Request $request)
    {
        $contactForm = \App\Models\Form::with('customFields')
            ->where('name', 'Contact Us')
            ->first();

        if (!$contactForm || $contactForm->customFields->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'ฟอร์มติดต่อยังไม่พร้อมให้ใช้งาน',
            ], 422);
        }

        // Verify reCAPTCHA
        if (!empty(config('services.recaptcha.secret_key'))) {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            if (!$recaptchaResponse) {
                return response()->json([
                    'success' => false,
                    'message' => 'ไม่สามารถทำรายการได้ เนื่องจากตรวจพบความเคลื่อนไหวที่ผิดปกติ'
                ], 422);
            }

            $response = \Illuminate\Support\Facades\Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $recaptchaResponse,
                'remoteip' => $request->ip()
            ]);

            $recaptchaData = $response->json();

            if (!$recaptchaData['success'] || $recaptchaData['score'] < 0.5) {
                return response()->json([
                    'success' => false,
                    'message' => 'ไม่สามารถทำรายการได้ เนื่องจากตรวจพบความเคลื่อนไหวที่ผิดปกติ'
                ], 422);
            }
        }

        $rules = ['custom_fields' => 'required|array'];

        foreach ($contactForm->customFields as $field) {
            if ($field->type === 'html_script') {
                continue;
            }

            $fieldKey = 'custom_fields.' . $field->name;
            $fieldRules = [];

            if ($field->is_required) {
                $fieldRules[] = 'required';
            } else {
                $fieldRules[] = 'nullable';
            }

            if (in_array($field->type, ['checkbox'], true)) {
                $fieldRules[] = 'array';
            } elseif ($field->type === 'email') {
                $fieldRules[] = 'string';
                $fieldRules[] = 'email';
                $fieldRules[] = 'max:255';
            } else {
                $fieldRules[] = 'string';
                $fieldRules[] = 'max:5000';
            }

            $rules[$fieldKey] = implode('|', $fieldRules);
        }

        $validated = $request->validate($rules);

        \App\Models\FormSubmission::create([
            'form_id' => $contactForm->id,
            'page_id' => null,
            'user_id' => auth()->id(),
            'custom_fields' => $validated['custom_fields'] ?? [],
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'ส่งข้อมูลเรียบร้อยแล้ว',
        ]);
    }

    public function submitComment(Request $request, $type, $id)
    {
        if (!auth()->check()) {
            return back()->with('error', 'กรุณาเข้าสู่ระบบเพื่อแสดงความคิดเห็น');
        }

        if ($type === 'article') {
            $model = \App\Models\Article::findOrFail($id);
        } elseif ($type === 'blog') {
            $model = \App\Models\Article::findOrFail($id);
        } else {
            abort(404);
        }

        if (!$model->allow_comments) {
            return back()->with('error', 'คอมเมนต์สำหรับโพสต์นี้ถูกปิดใช้งาน');
        }

        $customFields = $request->input('custom_fields', []);

        $model->comments()->create([
            'user_id' => auth()->id(),
            'custom_fields' => $customFields,
        ]);

        return back()->with('success', 'แสดงความคิดเห็นเรียบร้อยแล้ว');
    }

    // ---------------------------------------------------------
    // CMS Dynamic Pages
    // ---------------------------------------------------------
    public function showPage($slug)
    {
        $page = \App\Models\Page::where('slug', $slug)
                    ->where('is_active', true)
                    ->firstOrFail();

        $form = null;
        if ($page->form_id) {
            $form = \App\Models\Form::with('customFields')->find($page->form_id);
        }

        $htmlContent = null;
        if ($page->html_file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($page->html_file_path)) {
            $htmlContent = \Illuminate\Support\Facades\Storage::disk('public')->get($page->html_file_path);
        }

        return view('txec.page', compact('page', 'form', 'htmlContent'));
    }

    public function submitPageForm(Request $request, $slug)
    {
        $page = \App\Models\Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        $validated = $request->validate([
            'form_id' => 'required|exists:forms,id',
            'custom_fields' => 'nullable|array',
        ]);

        \App\Models\FormSubmission::create([
            'form_id' => $validated['form_id'],
            'page_id' => $page->id,
            'user_id' => auth()->id(),
            'custom_fields' => $validated['custom_fields'] ?? [],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'ส่งข้อมูลเรียบร้อยแล้ว');
    }
}
