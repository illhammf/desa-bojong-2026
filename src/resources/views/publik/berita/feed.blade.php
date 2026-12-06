<?php echo '<?xml version="1.0" encoding="UTF-8"?>'."\n"; ?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>Berita {{ $namaSitus }}</title>
        <link>{{ route('berita.index') }}</link>
        <description>Kabar, pengumuman, dan panduan pelayanan dari {{ $namaSitus }}.</description>
        <language>id-ID</language>
        <lastBuildDate>{{ now()->toRssString() }}</lastBuildDate>
        <atom:link href="{{ route('berita.feed') }}" rel="self" type="application/rss+xml" />
        @foreach ($berita as $item)
            <item>
                <title>{{ $item->judul }}</title>
                <link>{{ route('berita.tampil', $item->slug) }}</link>
                <guid isPermaLink="true">{{ route('berita.tampil', $item->slug) }}</guid>
                <pubDate>{{ $item->tanggal_terbit?->toRssString() }}</pubDate>
                <description>{{ $item->ringkasanTampil(220) }}</description>
                <category>{{ $item->kategoriTampil() }}</category>
            </item>
        @endforeach
    </channel>
</rss>
