<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use App\Models\LoginHistory;
use Illuminate\Support\Facades\Request;

class LogSuccessfulLogin
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        $user = $event->user;

        if ($user) {
            $history = LoginHistory::create([
                'user_id' => $user->id,
                'ip_address' => Request::ip(),
                'user_agent' => Request::header('User-Agent'),
                'login_at' => now(),
            ]);

            // Save the history ID in session so we can update logout_at later
            session(['login_history_id' => $history->id]);
        }
    }
}
