@extends('layouts.admin')

@section('content')
<div class="container">

    <h3 class="mb-3">Data Resep</h3>

    <a href="{{ route('resep.create') }}" class="btn btn-primary mb-3">
        + Tambah Resep
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light text-center">
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Kategori</th>
                <th>Nama Resep</th>
                <th>Waktu</th>
                <th>Kesulitan</th>
                <th>Video</th>
                <th>Gambar</th>
                <th width="220">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($resep as $r)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>

                {{-- ID USER --}}
                <td class="text-center">
                    {{ $r->user->name ?? $r->id_user }}
                </td>

                {{-- KATEGORI --}}
                <td>
                    {{ $r->kategori->nama_kategori ?? '-' }}
                </td>

                {{-- NAMA --}}
                <td>{{ $r->nama_resep }}</td>

                {{-- WAKTU --}}
                <td class="text-center">{{ $r->waktu_masak }}</td>

                {{-- KESULITAN --}}
                <td class="text-center">{{ $r->tingkat_kesulitan }}</td>

                {{-- VIDEO --}}
                <td class="text-center">
                    @if($r->video_url)
                        <a href="{{ $r->video_url }}" target="_blank" class="btn btn-sm btn-info">
                            Link
                        </a>
                    @else
                        -
                    @endif
                </td>

                {{-- GAMBAR --}}
                <td class="text-center">
                    @if($r->gambar)
                        <img src="{{ asset('storage/'.$r->gambar) }}"
                             width="70"
                             class="img-thumbnail">
                    @else
                        -
                    @endif
                </td>

                {{-- AKSI --}}
                <td class="text-center">
                    <a href="{{ route('resep.show', $r->id) }}"
                       class="btn btn-sm btn-secondary">Detail</a>

                    <a href="{{ route('resep.edit', $r->id) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('resep.destroy', $r->id) }}"
                          method="POST"
                          class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Hapus resep ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>

</div>
@endsection
