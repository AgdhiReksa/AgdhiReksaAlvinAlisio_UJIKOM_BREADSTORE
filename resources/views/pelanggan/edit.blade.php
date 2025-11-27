@extends('layouts.master')

@section('title', 'Edit Pelanggan')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header"><h3>Edit Pelanggan</h3></div>
                <div class="card-body">
                    <form action="{{ route('pelanggan.update', $pelanggan->PelangganID) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>ID Pelanggan</label>
                            <input type="text" class="form-control" value="{{ $pelanggan->PelangganID }}" readonly>
                        </div>
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="NamaPelanggan" class="form-control" value="{{ $pelanggan->NamaPelanggan }}" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <input type="text" name="Alamat" class="form-control" value="{{ $pelanggan->Alamat }}" required>
                        </div>
                        <div class="form-group">
                            <label>No Telepon</label>
                            <input type="text" name="NomorTelepon" class="form-control" value="{{ $pelanggan->NomorTelepon }}" required>
                        </div>
                        <button class="btn btn-primary">Update</button>
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
