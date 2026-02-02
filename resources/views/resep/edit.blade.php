@extends('layouts.admin')

@section('content')
<div class="container">

<h3 class="mb-3">Edit Resep</h3>

<form action="{{ route('reseps.update', $resep->id) }}"
      method="POST"
      enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kategori</label>
        <select name="id_kategori" class="form-control">
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}"
                    {{ $resep->id_kategori == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Resep</label>
        <input type="text"
               name="nama_resep"
               class="form-control"
               value="{{ $resep->nama_resep }}">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control">{{ $resep->deskripsi }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Bahan</label>
    <textarea name="bahan" class="form-control">{{ $resep->bahan }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Langkah</label>
    <textarea name="langkah" class="form-control">{{ $resep->langkah }}</textarea>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Waktu Masak</label>
        <input type="text"
               name="waktu_masak"
               class="form-control"
               value="{{ $resep->waktu_masak }}">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Tingkat Kesulitan</label>
        <select name="tingkat_kesulitan" class="form-control">
            <option {{ $resep->tingkat_kesulitan=='Mudah'?'selected':'' }}>Mudah</option>
            <option {{ $resep->tingkat_kesulitan=='Sedang'?'selected':'' }}>Sedang</option>
            <option {{ $resep->tingkat_kesulitan=='Sulit'?'selected':'' }}>Sulit</option>
        </select>
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Video URL</label>
        <input type="text"
               name="video_url"
               class="form-control"
               value="{{ $resep->video_url }}">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Gambar</label>
    <input type="file" name="gambar" class="form-control">
    @if($resep->gambar)
        <img src="{{ asset('storage/'.$resep->gambar) }}"
             width="120"
             class="img-thumbnail mt-2">
    @endif
</div>

<button class="btn btn-primary">Update</button>
<a href="{{ route('resep.index') }}" class="btn btn-secondary">Kembali</a>

</form>
</div>
@endsection
