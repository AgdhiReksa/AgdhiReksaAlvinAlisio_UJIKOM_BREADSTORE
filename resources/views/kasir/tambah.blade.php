@extends('layouts.master')

@section('title', 'Tambah Kasir')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header"><h3>Tambah Kasir</h3></div>
                <div class="card-body">
                    <form action="{{ route('kasir.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>ID Kasir</label>
                            <input type="text" name="KasirID" class="form-control" value="{{ $KasirID }}" readonly>
                        </div>
                        <div class="form-group">
                            <label>Nama Kasir</label>
                            <input type="text" name="NamaKasir" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="Password" class="form-control" required>
                        </div>
                        <button class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
