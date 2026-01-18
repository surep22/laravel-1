@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($kategoris as $kategori)
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-bold">{{ $kategori->nama }}</h2>
                <p class="text-gray-500">{{ $kategori->deskripsi }}</p>

                <a href="{{ route('materi.index', $kategori->id) }}"
                   class="inline-block mt-3 px-4 py-2 bg-indigo-600 text-white rounded">
                    Lihat Materi
                </a>
            </div>
        @endforeach
    </div>
@endsection
