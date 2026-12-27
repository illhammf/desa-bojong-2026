@php
    $situs = \App\Models\PengaturanSitus::ambil();
    $namaInstansi = $situs->nama_instansi ?: 'Pemerintah Desa Bojong';
    $emailBantuan = $situs->email ?: 'pelayanan@desabojong-tangerang.desa.id';
    $logoAdmin = $situs->logoUrl() ?: asset('img/lambang-desa.svg');
@endphp

{{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}

<div class="fi-auth-shell">
    <header class="fi-auth-bilah">
        <a class="fi-auth-merek" href="{{ url('/') }}" aria-label="Portal Desa Bojong">
            <img src="{{ $logoAdmin }}" alt="" width="38" height="38">
            <span>
                <strong>Desa Bojong</strong>
                <small>Kecamatan Cikupa &middot; Kabupaten Tangerang</small>
            </span>
        </a>
        <a class="fi-auth-kembali" href="{{ url('/') }}" aria-label="Kembali ke portal desa">
            <x-filament::icon icon="heroicon-m-arrow-left" class="fi-auth-kembali-ikon" />
            <span class="fi-auth-kembali-panjang" aria-hidden="true">Kembali ke portal desa</span>
            <span class="fi-auth-kembali-pendek" aria-hidden="true">Kembali</span>
        </a>
    </header>

    <main class="fi-ibu-auth">
        <section class="fi-kartu-auth" aria-labelledby="fi-judul-auth">
            <aside class="fi-sisi-auth">
                <div class="fi-sisi-auth-pola" aria-hidden="true"></div>

                <h2>{{ $situs->nama_situs ?: 'Portal Desa Bojong' }}</h2>
                <p class="fi-sisi-auth-deskripsi">{{ $situs->tagline ?: 'Layanan Mandiri Warga Desa' }}</p>
            </aside>

            <div class="fi-sisi-auth-form">
                <h2 id="fi-judul-auth">Masuk Petugas</h2>
                <p class="fi-sub-judul">Gunakan akun petugas yang diberikan administrator desa.</p>

                <div class="fi-peringatan-auth" role="note">
                    <span class="fi-peringatan-auth-ikon" aria-hidden="true">
                        <x-filament::icon icon="heroicon-o-shield-check" />
                    </span>
                    <div>
                        <strong>Peringatan keamanan dan privasi</strong>
                        <p>Area ini dan seluruh aktivitas di dalamnya dipantau administrator demi keamanan layanan. Data pribadi Anda bersifat privat; jangan bagikan kata sandi kepada siapa pun.</p>
                    </div>
                </div>

                <x-filament-panels::form id="form" wire:submit="authenticate">
                    {{ $this->form }}

                    <x-filament-panels::form.actions
                        :actions="$this->getCachedFormActions()"
                        :full-width="$this->hasFullWidthFormActions()"
                    />
                </x-filament-panels::form>

                <p class="fi-catatan-auth">
                    Akun petugas dikelola administrator desa.
                    <a href="mailto:{{ $emailBantuan }}">Hubungi admin</a> bila mengalami kendala.
                </p>
            </div>
        </section>
    </main>

    <footer class="fi-auth-kaki">
        <p>&copy; {{ date('Y') }} {{ $namaInstansi }}. Portal pelayanan administrasi warga.</p>
        <p><a href="{{ url('/') }}">Beranda publik</a> <span aria-hidden="true">&middot;</span> <a href="{{ url('/profil') }}#bantuan">Pusat bantuan</a></p>
    </footer>

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, scopes: $this->getRenderHookScopes()) }}

    <x-filament-actions::modals />
</div>
