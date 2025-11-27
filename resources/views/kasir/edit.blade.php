@extends('layouts.master')

@section('title', 'Edit Kasir')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header"><h3>Edit Kasir</h3></div>
                <div class="card-body">
                    <form action="{{ route('kasir.update', $kasir->KasirID) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>ID Kasir</label>
                            <input type="text" class="form-control" value="{{ $kasir->KasirID }}" readonly>
                        </div>
                        <div class="form-group">
                            <label>Nama Kasir</label>
                            <input type="text" name="NamaKasir" class="form-control" value="{{ $kasir->NamaKasir }}" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="Password" class="form-control" value="{{ $kasir->Password }}" required>
                        </div>
                        <button class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
