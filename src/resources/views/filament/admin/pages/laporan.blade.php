<x-filament-panels::page>
    @php
        $r = $this->ringkasan();
    @endphp

    <p class="laporan-periode">
        Periode: <strong>{{ $this->keteranganPeriode() }}</strong>
        <span class="laporan-periode-catatan">Atur rentang tanggal pada filter tabel di bawah.</span>
    </p>

    <div class="laporan-ringkasan">
        <x-filament::section class="laporan-kartu">
            <span class="laporan-kartu-label">Total Permohonan</span>
            <strong class="laporan-kartu-nilai">{{ $r['total'] }}</strong>
        </x-filament::section>

        @foreach ($r['statuses'] as $s)
            <x-filament::section class="laporan-kartu">
                <span class="laporan-kartu-label">{{ $s['label'] }}</span>
                <strong class="laporan-kartu-nilai">{{ $s['jumlah'] }}</strong>
            </x-filament::section>
        @endforeach
    </div>

    <x-filament::section
        heading="Rekapitulasi per Jenis Layanan"
        description="Jumlah permohonan per layanan dan status, sesuai filter."
    >
        @if (count($r['baris']) === 0)
            <p class="laporan-kosong">Tidak ada data untuk filter ini.</p>
        @else
            <div class="tabel-gulir">
                <table class="tabel-laporan">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Jenis Layanan</th>
                            @foreach ($r['statuses'] as $s)
                                <th class="tabel-laporan-angka">{{ $s['label'] }}</th>
                            @endforeach
                            <th class="tabel-laporan-angka">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($r['baris'] as $b)
                            <tr>
                                <td>{{ $b['kode'] }}</td>
                                <td>{{ $b['nama'] }}</td>
                                @foreach ($b['per'] as $n)
                                    <td class="tabel-laporan-angka">{{ $n }}</td>
                                @endforeach
                                <td class="tabel-laporan-angka tabel-laporan-total">{{ $b['total'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2">Total</td>
                            @foreach ($r['statuses'] as $s)
                                <td class="tabel-laporan-angka">{{ $s['jumlah'] }}</td>
                            @endforeach
                            <td class="tabel-laporan-angka">{{ $r['total'] }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </x-filament::section>

    {{ $this->table }}
</x-filament-panels::page>
