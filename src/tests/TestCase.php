<?php

namespace Tests;

use App\Models\PengaturanSitus;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Pengaturan situs disimpan sebagai memo statis per proses. Reset agar
        // perubahan pada satu tes tidak terbawa ke tes berikutnya.
        PengaturanSitus::lupakan();
    }
}
