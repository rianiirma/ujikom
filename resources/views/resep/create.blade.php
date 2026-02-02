@extends('layouts.admin')

@section('content')
    <div class="container">

        <h3 class="mb-3">Tambah Resep</h3>

        <form action="{{ route('resep.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-control">
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Resep</label>
                    <input type="text" name="nama_resep" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Bahan</label>
                <textarea name="bahan" class="form-control" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Langkah</label>
                <textarea name="langkah" class="form-control" rows="4"></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Waktu Masak</label>
                    <input type="text" name="waktu_masak" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Tingkat Kesulitan</label>
                    <select name="tingkat_kesulitan" class="form-control">
                        <option>Mudah</option>
                        <option>Sedang</option>
                        <option>Sulit</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Video URL</label>
                    <input type="text" name="video_url" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar</label>
                <input type="file" name="gambar" class="form-control">
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('resep.index') }}" class="btn btn-secondary">Kembali</a>

        </form>
    </div>
@endsection
