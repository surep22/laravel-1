<pre>
YOUTUBE = {{ $materi->youtube_id }}
PDF     = {{ $materi->file_pdf }}
</pre>

<x-app-layout>
    {{-- HEADER --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $materi->judul }}
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Kategori: {{ $materi->kategori->nama }}
        </p>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- KONTEN --}}
            <div class="bg-white rounded-xl shadow p-6 prose max-w-none">
                {!! $materi->konten !!}
            </div>

            {{-- VIDEO YOUTUBE --}}
           @php
    $youtubeId = null;

    if (!empty($materi->youtube_id)) {
        if (str_contains($materi->youtube_id, 'youtube.com')) {
            parse_str(parse_url($materi->youtube_id, PHP_URL_QUERY), $q);
            $youtubeId = $q['v'] ?? null;
        } elseif (str_contains($materi->youtube_id, 'youtu.be')) {
            $youtubeId = basename($materi->youtube_id);
        } else {
            $youtubeId = $materi->youtube_id;
        }
    }
@endphp
@if ($youtubeId)
<div class="bg-white rounded-xl shadow p-6">
    <h3 class="text-lg font-semibold mb-4">🎥 Video Pembelajaran</h3>

    <div class="relative w-full overflow-hidden rounded-lg" style="padding-top: 56.25%;">
        <iframe
            class="absolute top-0 left-0 w-full h-full"
            src="https://www.youtube.com/embed/{{ $youtubeId }}"
            frameborder="0"
            allowfullscreen>
        </iframe>
    </div>
</div>
@endif



            {{-- FILE PDF --}}
            @if ($materi->file_pdf)
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">📄 File Materi</h3>

                    <a
                        href="{{ asset('storage/' . $materi->file_pdf) }}"
                        target="_blank"
                        class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg transition">
                        Download Materi PDF
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
