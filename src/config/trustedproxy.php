<?php

return [
    // '*' hanya di Vercel (TLS berhenti di proxy Vercel). Kosong di lokal agar header X-Forwarded-* tidak dipercaya.
    'proxies' => env('TRUSTED_PROXIES'),
];
