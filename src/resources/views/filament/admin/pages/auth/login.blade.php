@php
    $situs = \App\Models\PengaturanSitus::ambil();
    $tampilanSitus = \App\Support\TampilanSitus::saatIni();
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
        <a class="fi-auth-kembali" href="{{ url('/') }}">
            <x-filament::icon icon="heroicon-m-arrow-left" class="fi-auth-kembali-ikon" />
            Kembali ke portal desa
        </a>
    </header>

    <main class="fi-ibu-auth">
        <section class="fi-kartu-auth" aria-labelledby="fi-judul-auth">
            <aside class="fi-sisi-auth">
                <div class="fi-sisi-auth-pola" aria-hidden="true"></div>

                <p class="fi-sisi-auth-eyebrow">Ruang kerja petugas</p>
                <h2 id="fi-judul-auth">Pelayanan tertata,<br>warga terlayani.</h2>
                <p class="fi-sisi-auth-deskripsi">Verifikasi permohonan, catat perkembangan status, dan siapkan surat resmi dalam satu ruang kerja yang tenang dan terarah.</p>

                <dl class="fi-sisi-auth-fakta">
                    <div>
                        <dt>Jam layanan</dt>
                        <dd>{{ $tampilanSitus->ringkasJam() ?: 'Jam layanan belum diisi' }}</dd>
                    </div>
                    <div>
                        <dt>Kanal bantuan</dt>
                        <dd>{{ $emailBantuan }}</dd>
                    </div>
                    <div>
                        <dt>Akses</dt>
                        <dd>Petugas, Admin, Super Admin</dd>
                    </div>
                </dl>

                <div class="fi-sisi-auth-kutip">
                    <x-filament::icon icon="heroicon-o-shield-check" class="fi-sisi-auth-kutip-ikon" />
                    <p>Data warga hanya dapat diakses oleh akun petugas yang berwenang. Jangan membagikan kata sandi kepada siapa pun.</p>
                </div>

                <a class="fi-tautan-beranda" href="{{ url('/') }}">
                    Lihat portal masyarakat
                    <x-filament::icon icon="heroicon-m-arrow-right" class="fi-tautan-ikon" />
                </a>
            </aside>

            <div class="fi-sisi-auth-form">
                <span class="fi-auth-lencana">
                    <x-filament::icon icon="heroicon-m-lock-closed" class="fi-auth-lencana-ikon" />
                    Akses terbatas
                </span>
                <h2>Masuk ke akun petugas</h2>
                <p class="fi-sub-judul">Gunakan akun yang diberikan administrator desa untuk membuka layanan ini.</p>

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
