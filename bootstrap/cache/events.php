<?php return array (
  'Illuminate\\Foundation\\Support\\Providers\\EventServiceProvider' => 
  array (
    'App\\Events\\PharmacistLogined' => 
    array (
      0 => 'App\\Listeners\\PharmacistLoginListener@handle',
    ),
    'App\\Events\\PharmacistLogout' => 
    array (
      0 => 'App\\Listeners\\PharmacistLogoutListener@handle',
    ),
    'App\\Events\\PharmacistStatusChanged' => 
    array (
      0 => 'App\\Listeners\\PharmacistStatusChangedListener@handle',
    ),
    'Illuminate\\Auth\\Events\\Registered' => 
    array (
      0 => 'App\\Listeners\\WelcomeListener@handle',
    ),
  ),
);