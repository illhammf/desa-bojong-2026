@php
    $adaKelompok = $layanan->persyaratan->contains(fn ($syarat): bool => filled($syarat->kelompok));
    $kelompokSebelumnya = null;
    $pilihanDokumen = $pilihanDokumen ?? [];
@endphp

@foreach ($layanan->persyaratan as $syarat)
    @php
        $idSyarat = $syarat->id;
        $isIsian = $syarat->tipe_persyaratan === $tipeIsian;
        $nilaiSekarang = old('isian.' . $idSyarat, $nilaiIsian[$idSyarat] ?? '');
        $dokumenSekarang = $dokumenTersimpan[$idSyarat] ?? null;
        $wajibDiisi = $syarat->wajib && ! ($perbaikan && ! $isIsian && $dokumenSekarang);

        $dokumenPilihan = $isIsian ? collect() : ($dokumenWargaTersedia[$idSyarat] ?? collect());
        $nilaiPilihan = $isIsian ? null : old('dokumen_warga.' . $idSyarat, $pilihanDokumen[$idSyarat] ?? null);

        // Cadangan bila controller tidak mengirim pilihan otomatis.
        if (! $isIsian && $nilaiPilihan === null && ! $dokumenSekarang && $dokumenPilihan->isNotEmpty()) {
            $nilaiPilihan = $dokumenPilihan->first()->id;
        }

        $nilaiPilihan = $nilaiPilihan === null ? null : (string) $nilaiPilihan;
        $pakaiTersimpan = ! $isIsian && filled($nilaiPilihan);
        $wajibUnggah = ! $isIsian && $syarat->wajib && ! $dokumenSekarang && ! $pakaiTersimpan;
        $kelompokSekarang = $adaKelompok ? ($syarat->kelompok ?: 'Persyaratan Lainnya') : null;
        $jenisDokumen = $syarat->jenis_dokumen_warga;
    @endphp

    @if ($kelompokSekarang && $kelompokSekarang !== $kelompokSebelumnya)
        <div class="kelompok-bidang">
            <span class="kelompok-bidang-garis" aria-hidden="true"></span>
            <h3>{{ $kelompokSekarang }}</h3>
            <span class="kelompok-bidang-garis" aria-hidden="true"></span>
        </div>
        @php $kelompokSebelumnya = $kelompokSekarang; @endphp
    @endif

    <div class="bidang-dinamis" data-form-field>
        <div class="label-baris">
            <label for="syarat-{{ $idSyarat }}">
                {{ $syarat->nama_persyaratan }}
                @if ($syarat->wajib)
                    <span class="wajib">*</span><span class="sr-only">wajib</span>
                @else
                    <span class="opsional">Opsional</span>
                @endif
            </label>
            @if ($isIsian)
                <span class="tipe-bidang">{{ match ($syarat->tipe_input) { 'angka' => 'Angka', 'tanggal' => 'Tanggal', 'pilihan' => 'Pilih satu', 'area_teks' => 'Jawaban panjang', default => 'Jawaban singkat' } }}</span>
            @else
                <span class="tipe-bidang">{{ $jenisDokumen ? 'Otomatis dari Berkas Saya' : 'Dokumen digital' }}</span>
            @endif
        </div>

        @if ($isIsian)
            @if ($syarat->tipe_input === 'area_teks')
                <textarea id="syarat-{{ $idSyarat }}" name="isian[{{ $idSyarat }}]" class="kendali" rows="4" maxlength="2000" @if ($wajibDiisi) required @endif aria-describedby="bantu-{{ $idSyarat }}" @if ($errors->has('isian.' . $idSyarat)) aria-invalid="true" @endif>{{ $nilaiSekarang }}</textarea>
            @elseif ($syarat->tipe_input === 'pilihan')
                <select id="syarat-{{ $idSyarat }}" name="isian[{{ $idSyarat }}]" class="kendali" @if ($wajibDiisi) required @endif aria-describedby="bantu-{{ $idSyarat }}" @if ($errors->has('isian.' . $idSyarat)) aria-invalid="true" @endif>
                    <option value="">Pilih {{ mb_strtolower($syarat->nama_persyaratan) }}</option>
                    @foreach ($syarat->opsi ?? [] as $opsi)
                        <option value="{{ $opsi }}" @selected((string) $nilaiSekarang === (string) $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
            @else
                <input id="syarat-{{ $idSyarat }}" name="isian[{{ $idSyarat }}]" type="{{ match ($syarat->tipe_input) { 'angka' => 'number', 'tanggal' => 'date', default => 'text' } }}" class="kendali" value="{{ $nilaiSekarang }}" @if ($syarat->tipe_input === 'angka') step="any" @else maxlength="255" @endif @if ($wajibDiisi) required @endif aria-describedby="bantu-{{ $idSyarat }}" @if ($errors->has('isian.' . $idSyarat)) aria-invalid="true" @endif>
            @endif
        @else
            @if ($dokumenSekarang)
                <div class="berkas-tersimpan">
                    <span class="berkas-ikon">{{ str($dokumenSekarang->tipe_file)->contains('pdf') ? 'PDF' : 'IMG' }}</span>
                    <div>
                        <strong>{{ $dokumenSekarang->nama_file }}</strong>
                        <small>{{ number_format($dokumenSekarang->ukuran_file / 1024, 0, ',', '.') }} KB · {{ $dokumenSekarang->status_verifikasi->getLabel() }}</small>
                    </div>
                    <a href="{{ route('dokumen.tampil', $dokumenSekarang) }}" target="_blank" rel="noopener">Lihat berkas</a>
                </div>
                @if ($perbaikan)
                    <p class="petunjuk">Pilih dokumen tersimpan atau unggah berkas baru hanya jika ingin mengganti dokumen ini.</p>
                @endif
            @endif

            @if (! $dokumenSekarang && $dokumenPilihan->isEmpty() && $jenisDokumen && $syarat->wajib)
                <div class="info-identitas-kosong" role="note">
                    <x-publik.ikon nama="informasi" :ukuran="17" />
                    <p>
                        Belum ada {{ $jenisDokumen?->label() ?? 'dokumen pendukung' }} yang tersedia untuk bagian ini di
                        <a href="{{ route('berkas.index', $jenisDokumen ? ['jenis' => $jenisDokumen->value] : []) }}">Berkas Saya</a>.
                        Unggah berkas secara manual di bawah, atau simpan dulu di Berkas Saya agar otomatis dipakai pada pengajuan berikutnya.
                    </p>
                </div>
            @endif

            @if ($dokumenPilihan->isNotEmpty())
                <div class="pilih-berkas-tersimpan">
                    <label for="dok-warga-{{ $idSyarat }}">Gunakan dokumen dari Berkas Saya</label>
                    <select
                        id="dok-warga-{{ $idSyarat }}"
                        name="dokumen_warga[{{ $idSyarat }}]"
                        class="kendali"
                        data-pilih-dokumen
                        data-file-target="syarat-{{ $idSyarat }}"
                        data-wajib="{{ $syarat->wajib ? '1' : '0' }}"
                        data-ada-tersimpan="{{ $dokumenSekarang ? '1' : '0' }}"
                        aria-describedby="bantu-{{ $idSyarat }}"
                    >
                        <option value="" @selected($nilaiPilihan === '')>{{ $dokumenSekarang ? 'Tetap gunakan dokumen yang sudah dikirim' : 'Unggah berkas baru' }}</option>
                        @foreach ($dokumenPilihan as $pilihan)
                            <option value="{{ $pilihan->id }}" @selected($nilaiPilihan === (string) $pilihan->id)>
                                {{ $pilihan->label ?: $pilihan->jenis()->label() }} — {{ $pilihan->nama_file }}@if ($pilihan->nomor_dokumen) · {{ $pilihan->nomor_dokumen }}@endif
                            </option>
                        @endforeach
                    </select>
                    <p class="petunjuk">
                        {{ $pakaiTersimpan ? 'Dokumen ini dipilih otomatis dari' : 'Dokumen dari' }}
                        <a href="{{ route('berkas.index') }}">Berkas Saya</a> agar tidak perlu unggah ulang. Pilih “Unggah berkas baru” bila ingin mengganti.
                    </p>
                </div>
            @endif

            <div class="unggah-kotak" data-unggah-kotak>
                <input id="syarat-{{ $idSyarat }}" name="berkas[{{ $idSyarat }}]" type="file" class="input-file" accept=".pdf,.jpg,.jpeg,.png" @if ($wajibUnggah) required @endif aria-describedby="bantu-{{ $idSyarat }}" @if ($errors->has('berkas.' . $idSyarat)) aria-invalid="true" @endif data-file-input data-maks-kb="{{ \App\Support\BatasBerkas::MAKS_KB }}">
                <label for="syarat-{{ $idSyarat }}" class="unggah-pilih">
                    <x-publik.ikon nama="unggah" :ukuran="18" />
                    <span>
                        <strong>{{ $dokumenSekarang || $pakaiTersimpan ? 'Unggah berkas pengganti' : 'Pilih berkas dari perangkat' }}</strong>
                        <small>PDF, JPG, JPEG, atau PNG · Maksimal {{ \App\Support\BatasBerkas::label() }}</small>
                    </span>
                </label>
                <p class="file-terpilih" data-file-terpilih aria-live="polite">Belum ada berkas baru dipilih</p>
            </div>
        @endif

        <p class="petunjuk" id="bantu-{{ $idSyarat }}">{{ $syarat->keterangan ?: ($isIsian ? 'Isi sesuai data yang benar.' : 'Pastikan dokumen dapat dibaca dengan jelas.') }}</p>
        @error('isian.' . $idSyarat)<p class="galat" role="alert">{{ $message }}</p>@enderror
        @error('berkas.' . $idSyarat)<p class="galat" role="alert">{{ $message }}</p>@enderror
        @error('dokumen_warga.' . $idSyarat)<p class="galat" role="alert">{{ $message }}</p>@enderror
    </div>
@endforeach
