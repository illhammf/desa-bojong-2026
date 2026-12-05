<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as HalamanLogin;

class Login extends HalamanLogin
{
    protected static string $view = 'filament.admin.pages.auth.login';

    /** Login memakai layout polos agar panel putih-ungu tampil penuh, bukan di dalam kartu bawaan Filament. */
    protected static string $layout = 'filament.admin.components.layout.auth';
}
