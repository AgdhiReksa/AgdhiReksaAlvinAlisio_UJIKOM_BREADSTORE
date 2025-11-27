@extends('layouts.master')

@section('title', 'Data Pelanggan')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pelanggan</h3>
                    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary btn-sm float-right"><i class="fas fa-plus"></i>Tambah Pelanggan</a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID Pelanggan</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>No Telepon</th>
                                <th style="width: 150px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pelanggans as $pelanggan)
                                <tr>
                                    <td>{{ $pelanggan->PelangganID }}</td>
                                    <td>{{ $pelanggan->NamaPelanggan }}</td>
                                    <td>{{ $pelanggan->Alamat }}</td>
                                    <td>{{ $pelanggan->NomorTelepon }}</td>
                                    <td>
                                        <a href="{{ route('pelanggan.edit', $pelanggan->PelangganID) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i>Edit</a>
                                        <form action="{{ route('pelanggan.destroy', $pelanggan->PelangganID) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fas fa-trash"></i>Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada data pelanggan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
