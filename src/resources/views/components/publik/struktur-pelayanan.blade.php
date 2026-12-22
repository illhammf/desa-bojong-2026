@props(['struktur' => [], 'dalam' => false])

@php
    $bagan = \App\Support\BaganStruktur::susun(is_array($struktur) ? $struktur : []);
    $jumlahDusun = count($bagan['dusun']);
@endphp

<section class="bagian bagian-struktur" id="struktur" aria-labelledby="judul-struktur">
    @if (! $dalam)
        <div class="wadah">
    @endif
        <div class="kepala-bagian">
            <div class="judul-bagian akan-muncul">
                <p class="eyebrow">Pemerintahan desa</p>
                <h2 id="judul-struktur">Satu struktur, satu arah pelayanan</h2>
                <p>Setiap pejabat dan unit memiliki peran yang saling melengkapi, dari kebijakan desa sampai pendampingan di loket pelayanan.</p>
            </div>
            <a class="tautan-panah" href="{{ route('profil') }}#struktur">Kenali profil desa <x-publik.ikon nama="panah-kanan" :ukuran="15" /></a>
        </div>

        <p class="bagan-petunjuk-gulir" id="bagan-petunjuk-gulir" data-bagan-petunjuk>
            <span class="bagan-petunjuk-ikon" aria-hidden="true">
                <x-publik.ikon nama="panah-kiri" :ukuran="13" />
                <x-publik.ikon nama="panah-kanan" :ukuran="13" />
            </span>
            <span>Geser bagan ke kiri dan kanan untuk melihat seluruh hierarki.</span>
        </p>

        <div
            class="bagan-gulir"
            data-bagan-gulir
            role="region"
            aria-label="Bagan struktur organisasi Pemerintah Desa Bojong"
            aria-describedby="bagan-petunjuk-gulir"
            tabindex="0"
        >
            <div class="bagan-kanvas">
                <div class="bagan-struktur" role="group" aria-label="Susunan organisasi tata kerja Pemerintah Desa Bojong">
                    <div class="bagan-puncak">
                <x-publik.struktur-unit
                    :item="$bagan['puncak']"
                    :indeks="$bagan['puncak']['indeks']"
                    puncak
                    jenis="puncak"
                    class="akan-muncul"
                />
            </div>

            <div class="bagan-cabang">
                <div class="bagan-sayap bagan-sayap-kiri" role="group" aria-label="Kepala Seksi">
                    <p class="bagan-label">Kepala Seksi</p>
                    <div class="bagan-kasi">
                        <div class="bagan-sel bagan-sel-pelayanan">
                            <x-publik.struktur-unit
                                :item="$bagan['kasi_pelayanan']"
                                :indeks="$bagan['kasi_pelayanan']['indeks']"
                                jenis="kasi"
                                class="akan-muncul"
                            />
                        </div>
                        <div class="bagan-sel bagan-sel-staff bagan-staff">
                            <x-publik.struktur-unit
                                :item="$bagan['staff_pelayanan']"
                                :indeks="$bagan['staff_pelayanan']['indeks']"
                                jenis="staff"
                                class="akan-muncul"
                            />
                        </div>
                        <div class="bagan-sel bagan-sel-kesejahteraan">
                            <x-publik.struktur-unit
                                :item="$bagan['kasi_kesejahteraan']"
                                :indeks="$bagan['kasi_kesejahteraan']['indeks']"
                                jenis="kasi"
                                class="akan-muncul"
                            />
                        </div>
                        <div class="bagan-sel bagan-sel-pemerintahan">
                            <x-publik.struktur-unit
                                :item="$bagan['kasi_pemerintahan']"
                                :indeks="$bagan['kasi_pemerintahan']['indeks']"
                                jenis="kasi"
                                class="akan-muncul"
                            />
                        </div>
                    </div>
                </div>

                <div class="bagan-sayap bagan-sayap-kanan" role="group" aria-label="Sekretariat Desa">
                    <p class="bagan-label">Sekretariat Desa</p>
                    <div class="bagan-sekretaris">
                        <div class="bagan-sel-sekretaris">
                            <x-publik.struktur-unit
                                :item="$bagan['sekretaris']"
                                :indeks="$bagan['sekretaris']['indeks']"
                                jenis="sekretaris"
                                class="akan-muncul"
                            />
                        </div>
                        <div class="bagan-kaur">
                            @foreach ($bagan['kaur'] as $item)
                                <div class="bagan-sel">
                                    <x-publik.struktur-unit
                                        :item="$item"
                                        :indeks="$item['indeks']"
                                        jenis="kaur"
                                        class="akan-muncul"
                                    />
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            @if ($jumlahDusun > 0)
                <div class="bagan-dusun" role="group" aria-label="Kepala Dusun">
                    <p class="bagan-label">Kepala Dusun</p>
                    <div
                        class="bagan-dusun-isi"
                        data-jumlah-dusun="{{ $jumlahDusun }}"
                        style="--lebar-dusun: calc({{ $jumlahDusun }} * 160px + {{ max(0, $jumlahDusun - 1) }} * var(--celah-bagan)); --tepi-dusun: calc((100% - {{ max(0, $jumlahDusun - 1) }} * var(--celah-bagan)) / {{ 2 * $jumlahDusun }});"
                    >
                        @foreach ($bagan['dusun'] as $item)
                            <div class="bagan-sel">
                                <x-publik.struktur-unit
                                    :item="$item"
                                    :indeks="$item['indeks']"
                                    jenis="kadus"
                                    class="akan-muncul"
                                />
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($bagan['lainnya'] !== [])
                <div class="bagan-lainnya" role="group" aria-label="Unit dan pejabat lainnya">
                    <p class="bagan-label">Unit dan pejabat lainnya</p>
                    <div class="bagan-lainnya-isi">
                        @foreach ($bagan['lainnya'] as $item)
                            <div class="bagan-sel {{ $item['legacy_wakil'] ? 'bagan-wakil' : '' }}">
                                <x-publik.struktur-unit
                                    :item="$item"
                                    :indeks="$item['indeks']"
                                    :wakil="$item['legacy_wakil']"
                                    jenis="lain"
                                    class="akan-muncul"
                                />
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
                </div>
            </div>
        </div>

        <p class="struktur-catatan">
            <x-publik.ikon nama="informasi" :ukuran="14" />
            <span>Arahkan kursor ke kartu atau fokuskan tombol <strong>Detail profil</strong> untuk melihat ringkasan. Pada perangkat sentuh, ketuk tombol yang sama. Nama dan foto pejabat yang belum tersedia dibiarkan kosong sampai dilengkapi administrator melalui Pengaturan Situs.</span>
        </p>
    @if (! $dalam)
        </div>
    @endif
</section>
