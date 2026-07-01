<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::authenticateUsing(function (Request $request) {
            $recaptchaToken = $request->input('g-recaptcha-response');
            
            // Bypass reCAPTCHA check if running in tests or if site_key is not configured
            if (config('services.recaptcha.secret_key')) {
                if (empty($recaptchaToken)) {
                    throw ValidationException::withMessages([
                        'g-recaptcha-response' => __('ไม่สามารถยืนยันตัวตนว่าไม่ใช่โปรแกรมอัตโนมัติได้'),
                    ]);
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
                    \Illuminate\Support\Facades\Log::warning('Login reCAPTCHA failed', ['response' => $body]);
                    
                    $debugInfo = "Success: " . (isset($body['success']) && $body['success'] ? 'Yes' : 'No');
                    if (isset($body['score'])) $debugInfo .= ", Score: " . $body['score'];
                    if (isset($body['error-codes'])) $debugInfo .= ", Errors: " . implode(', ', $body['error-codes']);
                    
                    throw ValidationException::withMessages([
                        'g-recaptcha-response' => __('การตรวจสอบความปลอดภัยล้มเหลว (' . $debugInfo . ') กรุณาลองใหม่'),
                    ]);
                }
            }

            $user = User::where('email', $request->email)->first();

            if ($user && Hash::check($request->password, $user->password)) {
                if (in_array($user->role, ['admin', 'superadmin'])) {
                    throw ValidationException::withMessages([
                        Fortify::username() => __('บัญชีผู้ดูแลระบบไม่สามารถเข้าสู่ระบบผ่านหน้านี้ได้'),
                    ]);
                }

                if ($user->status !== 'active') {
                    throw ValidationException::withMessages([
                        Fortify::username() => __('บัญชีผู้ใช้งานนี้ถูกระงับการใช้งาน หรือยังไม่เปิดใช้งาน'),
                    ]);
                }
                return $user;
            }
        });

        Fortify::createUsersUsing(CreateNewUser::class);

        Fortify::registerView(function () {
            return view('txec.register');
        });

        Fortify::loginView(function () {
            return view('auth.login');
        });

        Fortify::requestPasswordResetLinkView(function () {
            return view('auth.forgot-password');
        });

        Fortify::resetPasswordView(function ($request) {
            return view('auth.reset-password', ['request' => $request]);
        });

        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('passkeys', function (Request $request) {
            $credentialId = $request->input('credential.id');

            return Limit::perMinute(10)->by(
                ($credentialId ?: $request->session()->getId()).'|'.$request->ip()
            );
        });
    }
}
