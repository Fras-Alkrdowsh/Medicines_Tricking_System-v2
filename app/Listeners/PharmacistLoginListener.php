<?php

namespace App\Listeners;

use App\Models\Pharmacist;
use App\Events\PharmacistLogined;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class PharmacistLoginListener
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
    public function handle(PharmacistLogined $event)
    {
        $pharmacist=$event->pharmacist;
        Pharmacist::where('id', $pharmacist)->update([
            'work' => 'enable',
        ]);
    }
}
