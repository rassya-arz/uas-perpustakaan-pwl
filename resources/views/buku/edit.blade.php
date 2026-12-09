@extends('adminlte::page')

@section('title', 'Edit Buku')

@section('content_header')
    <h1>Edit Data Buku</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('buku.update', $buku->kd_buku) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="kd_buku">Kode Buku</label>
                    <input type="text" name="kd_buku" id="kd_buku" class="form-control" value="{{ $buku->kd_buku }}" readonly>
                </div>

                <div class="form-group">
                    <label for="judul_buku">Judul Buku</label>
                    <input type="text" name="judul_buku" id="judul_buku" class="form-control" value="{{ old('judul_buku', $buku->judul_buku) }}" required>
                </div>

                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required>
                </div>

                <div class="form-group">
                    <label for="kd_kategori">Kategori</label>
                    <select name="kd_kategori" id="kd_kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategori as $kat)
                            <option value="{{ $kat->kd_kategori }}" {{ old('kd_kategori', $buku->kd_kategori) == $kat->kd_kategori ? 'selected' : '' }}>
                                {{ $kat->kd_kategori }} - {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@stop