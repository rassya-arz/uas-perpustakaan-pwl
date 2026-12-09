@extends('adminlte::page')

@section('title', 'Data Buku')

@section('content_header')
    <h1>Data Buku Perpustakaan</h1>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <a href="{{ route('buku.create') }}" class="btn btn-primary btn-sm">
                + Tambah Buku
            </a>
        </div>
        <div class="card-body">
            <table id="tabel-buku" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Tahun Terbit</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($buku as $item)
                        <tr>
                            <td>{{ $item->kd_buku }}</td>
                            <td>{{ $item->judul_buku }}</td>
                            <td>{{ $item->tahun_terbit }}</td>
                            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td>
                                <a href="{{ route('buku.edit', $item->kd_buku) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                <form action="{{ route('buku.destroy', $item->kd_buku) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop

@section('js')
    <script>
        $(document).ready(function () {
            $('#tabel-buku').DataTable();
        });
    </script>
@stop