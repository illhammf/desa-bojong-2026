{{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}

<div>
    <div class="fi-ibu-auth">
        <section class="fi-kartu-auth" aria-labelledby="fi-judul-auth">
            <aside class="fi-sisi-auth">
                <p class="eyebrow">Portal petugas desa</p>
                <h2 id="fi-judul-auth">Ruang verifikasi layanan</h2>
                <p>Petugas Balai Desa Bojong memeriksa kelengkapan pengajuan warga, mencatat perkembangan status, dan menyiapkan surat resmi untuk pengambilan di kantor.</p>

                <dl class="fi-sisi-auth-fakta">
                    <div>
                        <dt>Jam layanan</dt>
                        <dd>08.00 - 15.00 WIB</dd>
                    </div>
                    <div>
                        <dt>Layanan</dt>
                        <dd>Bebas biaya</dd>
                    </div>
                </dl>

                <a class="fi-tautan-beranda" href="{{ url('/') }}">Portal Desa Bojong <span aria-hidden="true">→</span></a>
            </aside>

            <div class="fi-sisi-auth-form">
                <h2>Masuk ke akun petugas</h2>
                <p class="fi-sub-judul">Gunakan akun yang diberikan administrator desa untuk membuka layanan ini.</p>

                <x-filament-panels::form id="form" wire:submit="authenticate">
                    {{ $this->form }}

                    <x-filament-panels::form.actions
                        :actions="$this->getCachedFormActions()"
                        :full-width="$this->hasFullWidthFormActions()"
                    />
                </x-filament-panels::form>

                @if (filament()->hasRegistration())
                    <p class="fi-catatan-auth">
                        {{ __('filament-panels::pages/auth/login.actions.register.before') }}

                        {{ $this->registerAction }}
                    </p>
                @endif
            </div>
        </section>
    </div>

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, scopes: $this->getRenderHookScopes()) }}

    <x-filament-actions::modals />
</div>
