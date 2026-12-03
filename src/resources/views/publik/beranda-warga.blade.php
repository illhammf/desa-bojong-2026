{{-- SEMENTARA: diganti beranda warga lengkap (Figma hal 18) pada irisan berikutnya. --}}
<x-publik.kerangka judul="Beranda">
    <section class="kartu kartu-isi sambutan">
        <p class="label-kecil">Beranda Warga</p>
        <h1>Selamat Datang, {{ $warga->name }}</h1>
        <p>Anda telah masuk. Pengajuan dan pemantauan permohonan layanan akan tersedia di halaman ini.</p>
        <form method="POST" action="{{ route('keluar') }}">
            @csrf
            <button type="submit" class="btn btn-sekunder">Keluar</button>
        </form>
    </section>
</x-publik.kerangka>
