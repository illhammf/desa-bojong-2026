@php
    $pengguna = auth()->user();
    $peran = \App\Services\PenggunaService::LABEL[$pengguna?->roles->first()?->name] ?? 'Pengguna';
    $hariIni = now()->locale('id')->translatedFormat('l, d F Y');
    $ringkasJam = \App\Support\TampilanSitus::saatIni()->ringkasJam();
    $aksi = [];

    if (\App\Filament\Admin\Resources\PermohonanResource::canViewAny()) {
        $aksi[] = ['label' => 'Permohonan masuk', 'url' => \App\Filament\Admin\Resources\PermohonanResource::getUrl(), 'ikon' => 'heroicon-o-inbox-arrow-down', 'utama' => true];
    }

    if (\App\Filament\Admin\Resources\BeritaResource::canViewAny()) {
        $aksi[] = ['label' => 'Tulis berita', 'url' => \App\Filament\Admin\Resources\BeritaResource::getUrl(), 'ikon' => 'heroicon-o-newspaper', 'utama' => true];
    }

    if (\App\Filament\Admin\Pages\LaporanPage::canAccess()) {
        $aksi[] = ['label' => 'Lihat laporan', 'url' => \App\Filament\Admin\Pages\LaporanPage::getUrl(), 'ikon' => 'heroicon-o-chart-bar'];
    }

    if (\App\Filament\Admin\Pages\PengaturanSitusPage::canAccess()) {
        $aksi[] = ['label' => 'Pengaturan situs', 'url' => \App\Filament\Admin\Pages\PengaturanSitusPage::getUrl(), 'ikon' => 'heroicon-o-cog-6-tooth'];
    }

    if ($pengguna?->hasAnyRole(['admin', 'super_admin'])) {
        $aksi[] = ['label' => 'Kelola akun', 'url' => \App\Filament\Admin\Resources\UserResource::getUrl(), 'ikon' => 'heroicon-o-user-group'];
    }
@endphp

<x-filament-panels::page class="fi-dashboard-page">
    <section class="sambutan-dashboard" aria-labelledby="judul-sambutan">
        <div class="sambutan-dashboard-isi">
            <div class="sambutan-dashboard-teks">
                <p class="sambutan-dashboard-eyebrow">
                    <x-filament::icon icon="heroicon-m-sparkles" class="sambutan-dashboard-ikon" />
                    Ruang kerja {{ $peran }}
                </p>
                <h2 id="judul-sambutan">Selamat bertugas, {{ $pengguna?->name ?? 'Petugas Desa' }}.</h2>
                <p>Periksa permohonan, perbarui status, dan jaga informasi warga tetap tertata. Perubahan yang Anda simpan langsung tercatat pada riwayat layanan.</p>
                <div class="sambutan-dashboard-meta">
                    <span><x-filament::icon icon="heroicon-m-calendar-days" class="sambutan-dashboard-ikon" /> {{ $hariIni }}</span>
                    @if ($ringkasJam)
                        <span><x-filament::icon icon="heroicon-m-clock" class="sambutan-dashboard-ikon" /> {{ $ringkasJam }}</span>
                    @endif
                    <span><x-filament::icon icon="heroicon-m-shield-check" class="sambutan-dashboard-ikon" /> Sesi aman &middot; hanya untuk petugas berwenang</span>
                </div>
            </div>

            <div class="sambutan-dashboard-aksi">
                @foreach ($aksi as $item)
                    <a class="sambutan-tombol {{ ! empty($item['utama']) ? 'sambutan-tombol-utama' : '' }}" href="{{ $item['url'] }}">
                        <x-filament::icon :icon="$item['ikon']" class="sambutan-tombol-ikon" />
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <a class="sambutan-tombol" href="{{ url('/') }}" target="_blank" rel="noopener">
                    <x-filament::icon icon="heroicon-m-arrow-top-right-on-square" class="sambutan-tombol-ikon" />
                    Portal publik
                </a>
            </div>
        </div>
    </section>

    @if (method_exists($this, 'filtersForm'))
        {{ $this->filtersForm }}
    @endif

    <x-filament-widgets::widgets
        :columns="$this->getColumns()"
        :data="
            [
                ...(property_exists($this, 'filters') ? ['filters' => $this->filters] : []),
                ...$this->getWidgetData(),
            ]
        "
        :widgets="$this->getVisibleWidgets()"
    />
</x-filament-panels::page>
