@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0" style="border-radius: 16px;">
        <div class="card-header text-white text-center" style="background: linear-gradient(135deg, #007bff, #0056d6); border-top-left-radius: 16px; border-top-right-radius: 16px;">
            <h3>Edit Mata Kuliah</h3>
        </div>
        <div class="card-body" style="background-color: #f8fbff;">
            <form action="{{ route('matakuliah.update', $mk->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_mk" class="form-label fw-semibold">Nama Mata Kuliah</label>
                    <input type="text" id="nama_mk" name="nama_mk" class="form-control" value="{{ $mk->nama_mk }}" required>
                </div>

                <div class="mb-3">
                    <label for="sks" class="form-label fw-semibold">SKS</label>
                    <input type="number" id="sks" name="sks" class="form-control" value="{{ $mk->sks }}" required min="1" max="6">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('matakuliah.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary px-4">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
