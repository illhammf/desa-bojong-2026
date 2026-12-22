<?php

namespace App\Filament\Pages\Auth;

use Filament\Actions\Action;
use Filament\Forms\Components\Component;
use Filament\Pages\Auth\Login as HalamanLogin;

class Login extends HalamanLogin
{
    protected static string $view = 'filament.admin.pages.auth.login';

    /** Login memakai layout polos agar panel putih-ungu tampil penuh, bukan di dalam kartu bawaan Filament. */
    protected static string $layout = 'filament.admin.components.layout.auth';

    /** Label diseragamkan dengan halaman masuk warga di /masuk. */
    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()->label('Email');
    }

    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()->label('Kata Sandi');
    }

    protected function getRememberFormComponent(): Component
    {
        return parent::getRememberFormComponent()->label('Ingat saya di perangkat ini');
    }

    protected function getAuthenticateFormAction(): Action
    {
        return parent::getAuthenticateFormAction()->label('Masuk ke Sistem');
    }
}
