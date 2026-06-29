<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Logout;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use App\Models\LoginHistory;

class LogSuccessfulLogout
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
    public function handle(Logout $event): void
    {
        $historyId = session('login_history_id');

        if ($historyId) {
            $history = LoginHistory::find($historyId);
            if ($history) {
                $history->update(['logout_at' => now()]);
            }
            session()->forget('login_history_id');
        }
    }
}
