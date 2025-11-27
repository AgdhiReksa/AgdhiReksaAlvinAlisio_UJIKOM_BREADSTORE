@extends('layouts.master')

@section('title', 'Data Kasir')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Kasir</h3>
                    <a href="{{ route('kasir.create') }}" class="btn btn-primary btn-sm float-right"><i class="fas fa-plus"></i>Tambah Kasir</a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID Kasir</th>
                                <th>Nama Kasir</th>
                                <th>Password</th>
                                <th style="width: 150px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kasirs as $kasir)
                                <tr>
                                    <td>{{ $kasir->KasirID }}</td>
                                    <td>{{ $kasir->NamaKasir }}</td>
                                    <td>{{ $kasir->Password }}</td>
                                    <td>
                                        <a href="{{ route('kasir.edit', $kasir->KasirID) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i>Edit</a>
                                        <form action="{{ route('kasir.destroy', $kasir->KasirID) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fas fa-trash"></i>Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada data Kasir</td>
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
