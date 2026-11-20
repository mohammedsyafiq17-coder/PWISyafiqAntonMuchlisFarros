@extends('layouts.master')

@section('content')
    <div class="container">
        <h2>Daftar Mata Kuliah</h2>
        <hr class="mb-4">

        <a href="#" class="btn btn-primary mb-3">Tambah Data</a>

        <div class="card shadow-sm">
            <div class="card-header bg-light fw-bold text-secondary">
                Data Mata Kuliah
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Nama Mata Kuliah</th>
                            <th style="width: 15%;">Jumlah SKS / Stok</th>
                            <th style="width: 20%;">Harga</th>
                            <th style="width: 20%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($matakuliah as $index => $matkul)
                        <tr>
                            <td>{{ $matkul[0] }}</td>
                            <td>{{ $matkul[1]  }}</td>
                            <td>{{ $matkul[2]  }}</td>
                            <td>
                                <button type="button" class="btn btn-warning btn-sm text-white">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection