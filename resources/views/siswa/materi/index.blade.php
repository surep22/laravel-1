@foreach ($materis as $materi)
    <h3>{{ $materi->judul }}</h3>

    {{-- PDF --}}
    @if ($materi->file_pdf)
        <a href="{{ asset('storage/' . $materi->file_pdf) }}"
           target="_blank"
           class="text-blue-600 underline">
            📄 Lihat PDF
        </a>
    @else
        <p>PDF tidak tersedia</p>
    @endif

    {{-- YouTube --}}
    @if ($materi->youtube_url)
        <iframe
            width="560"
            height="315"
            src="https://www.youtube.com/embed/{{ $materi->youtube_url }}"
            frameborder="0"
            allowfullscreen>
        </iframe>
    @endif
@endforeach
