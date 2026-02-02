@extends('layouts.admin')

@section('content')
<div class="container">

<h3 class="mb-3">{{ $resep->nama_resep }}</h3>

<div class="card">
    <div class="card-body">

        <p><strong>Kategori:</strong> {{ $resep->kategori->nama_kategori ?? '-' }}</p>
        <p><strong>Deskripsi:</strong><br>{{ $resep->deskripsi }}</p>
        <p><strong>Bahan:</strong><br>{{ $resep->bahan }}</p>
        <p><strong>Langkah:</strong><br>{{ $resep->langkah }}</p>
        <p><strong>Waktu Masak:</strong> {{ $resep->waktu_masak }}</p>
        <p><strong>Kesulitan:</strong> {{ $resep->tingkat_kesulitan }}</p>

        @if($resep->video_url)
            <p><strong>Video:</strong>
                <a href="{{ $resep->video_url }}" target="_blank">
                    Lihat Video
                </a>
            </p>
        @endif

        @if($resep->gambar)
            <img src="{{ asset('storage/'.$resep->gambar) }}"
                 width="300"
                 class="img-thumbnail mt-2">
        @endif

    </div>
</div>

<a href="{{ route('resep.index') }}" class="btn btn-secondary mt-3">Kembali</a>

</div>
@endsection
