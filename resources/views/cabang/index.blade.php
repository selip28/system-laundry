@extends('layouts.app')

@section('content')

<h3 class="mb-4">Dashboard Cabang</h3>

<!-- CARD STATISTIK -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card card-stat p-3 shadow-sm">
            <h6>Total Cabang</h6>
            <h3>{{ $cabangs->count() }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-stat p-3 shadow-sm">
            <h6>Total Transaksi</h6>
            <h3>0</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-stat p-3 shadow-sm">
            <h6>Pendapatan</h6>
            <h3>Rp 0</h3>
        </div>
    </div>
</div>

<!-- HEADER -->
<div class="d-flex justify-content-between mb-3">
    <h4>Data Cabang</h4>
    <a href="{{ route('cabang.create') }}" class="btn btn-primary">+ Tambah</a>
</div>

<!-- TABLE -->
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No Telp</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($cabangs as $c)
                <tr>
                    <td>{{ $c->nama_cabang }}</td>
                    <td>{{ $c->alamat }}</td>
                    <td>{{ $c->no_telp }}</td>
                    <td>
                        <a href="{{ route('cabang.edit', $c->id_cabang) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('cabang.destroy', $c->id_cabang) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection