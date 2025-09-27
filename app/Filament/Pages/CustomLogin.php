<?php

namespace App\Filament\Pages;

use Filament\Pages\Auth\Login as BaseLogin;

class CustomLogin extends BaseLogin
{
    /**
     * Return the path to your custom logo.
     */
    protected function getLogo(): ?string
    {
        return asset('images/5-min-logo.png'); // <-- your logo path
    }
}
