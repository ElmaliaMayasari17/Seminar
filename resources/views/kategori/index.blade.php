@extends('layouts.app')

@section('page-title', 'Kategori')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Daftar <span>Kategori</span></div>
        <p style="font-size:13px; color:var(--muted); margin-top:4px;">Kelola semua kategori seminar.</p>
    </div>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th style="width:100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategoris as $k)
                <tr>
                    <td>
                        <span style="display:inline-flex; align-items:center; gap:8px;">
                            <span style="width:8px;height:8px;background:var(--indigo);border-radius:50%;flex-shrink:0;"></span>
                            <strong>{{ $k->nama_kategori }}</strong>
                        </span>
                    </td>
                    <td style="color:var(--muted);">{{ $k->deskripsi }}</td>
                    <td>
                        <form action="{{ route('kategori.destroy', $k->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">
        {{ $kategoris->links() }}
    </div>
</div>

@endsection