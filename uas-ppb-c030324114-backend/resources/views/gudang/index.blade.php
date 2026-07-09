@extends('layouts.app')
@section('title', 'Daftar Gudang')

@section('content')
    <div class="breadcrumb">
        <a href="/gudang">Halaman Utama</a> &raquo; Daftar Gudang
    </div>

    <div class="panel-header">Daftar Gudang</div>
    <div class="panel-body">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <a href="/gudang/create" class="btn btn-primary">+ Tambah Gudang</a>

        <table>
            <thead>
                <tr>
                    <th>Nama Gudang</th>
                    <th>Jenis Gudang</th>
                    <th>Luas (m²)</th>
                    <th>Volume (m³)</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($gudangs as $g)
                    <tr>
                        <td>{{ $g->nama_gudang }}</td>
                        <td>{{ $g->jenis_gudang }}</td>
                        <td>{{ number_format($g->luas, 2) }}</td>
                        <td>{{ number_format($g->volume, 2) }}</td>
                        <td>{{ $g->keterangan }}</td>
                        <td>
                            <a href="/gudang/{{ $g->id }}/edit" class="btn">Edit</a>
                            <form method="POST" action="/gudang/{{ $g->id }}" style="display:inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada data gudang.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{-- PAGINATION PINTAR: hanya beberapa angka + Previous/Next --}}
        <div style="margin-top: 20px;">
            {{ $gudangs->onEachSide(1)->links('pagination::bootstrap-4') }}
        </div>

        <div style="text-align: center; margin-top: 8px; font-size: 13px; color: #888;">
            Showing {{ $gudangs->firstItem() }} to {{ $gudangs->lastItem() }} of {{ $gudangs->total() }} results
        </div>
    </div>
@endsection