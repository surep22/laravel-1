@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3>{{ $kategori->nama }}</h3>

        <div class="row">
            @foreach ($materis as $materi)
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5>{{ $materi->judul }}</h5>

                            <a href="{{ route('materi.show', $materi->id) }}" class="btn btn-primary btn-sm">
                                Lihat Materi
                            </a>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
