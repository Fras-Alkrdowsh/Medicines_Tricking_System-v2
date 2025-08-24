<?php

namespace App\Listeners;

use App\Models\Pharmacist;
use App\Events\PharmacistLogout;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class PharmacistLogoutListener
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
    public function handle(PharmacistLogout $event): void
    {
        $pharmacist=$event->pharmacist;
        Pharmacist::where('id', $pharmacist)->update([
            'work' => 'disable',
        ]);
    }
}
