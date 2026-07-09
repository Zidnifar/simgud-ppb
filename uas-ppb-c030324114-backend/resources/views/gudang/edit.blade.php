@extends('layouts.app')
@section('title', 'Edit Data')

@section('content')
    <div class="breadcrumb">
        <a href="/gudang">Halaman Utama</a> &raquo;
        <a href="/gudang">Daftar Gudang</a> &raquo; Edit Data
    </div>

    <div class="panel-header">Edit Daftar Gudang</div>
    <div class="panel-body">
        @if ($errors->any())
            <div class="alert-danger" style="background:#f2dede;color:#a94442;padding:10px;margin-bottom:15px;border:1px solid #ebccd1;">
                <ul style="margin:0;padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/gudang/{{ $gudang->id }}">
            @csrf
            @method('PUT')

            <div class="form-row">
                <label>Gudang</label>
                <input type="text" name="nama_gudang" value="{{ old('nama_gudang', $gudang->nama_gudang) }}" required>
            </div>

            <div class="form-row">
                <label>Jenis Gudang</label>
                <select name="jenis_gudang" required>
                    <option value="Gudang Utama" @selected($gudang->jenis_gudang == 'Gudang Utama')>Gudang Utama</option>
                    <option value="Gudang Cadangan" @selected($gudang->jenis_gudang == 'Gudang Cadangan')>Gudang Cadangan</option>
                    <option value="Gudang Transit" @selected($gudang->jenis_gudang == 'Gudang Transit')>Gudang Transit</option>
                </select>
            </div>

            <div class="form-row">
                <label>Luas (m&sup2;)</label>
                <input type="number" step="0.01" name="luas" value="{{ old('luas', $gudang->luas) }}" required>
            </div>

            <div class="form-row">
                <label>Volume (m&sup3;)</label>
                <input type="number" step="0.01" name="volume" value="{{ old('volume', $gudang->volume) }}" required>
            </div>

            <div class="form-row">
                <label>Keterangan</label>
                <textarea name="keterangan" rows="4">{{ old('keterangan', $gudang->keterangan) }}</textarea>
            </div>

            <div style="display:flex; gap:10px; margin-top:15px;">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="/gudang" class="btn">Kembali</a>
            </div>
        </form>
    </div>
@endsection