@extends('layouts.app')

@section('page-title', 'Peserta')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Daftar <span>Peserta</span></div>
        <p style="font-size:13px; color:var(--muted); margin-top:4px;">Kelola semua peserta yang terdaftar.</p>
    </div>
    <a href="{{ route('peserta.create') }}" class="btn btn-primary">+ Tambah Peserta</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th style="width:100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesertas as $p)
                <tr>
                    <td>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div style="width:32px;height:32px;background:linear-gradient(135deg,var(--amber),var(--rose));border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0;">
                                {{ strtoupper(substr($p->nama, 0, 1)) }}
                            </div>
                            <strong>{{ $p->nama }}</strong>
                        </div>
                    </td>
                    <td style="color:var(--muted);">{{ $p->email }}</td>
                    <td style="color:var(--muted);">{{ $p->no_hp }}</td>
                    <td>
                        <form action="{{ route('peserta.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">
        {{ $pesertas->links() }}
    </div>
</div>

@endsection