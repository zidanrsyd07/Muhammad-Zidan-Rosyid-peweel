@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center">
    <div class="card shadow w-75">
        <div class="card-body">
            <h3 class="mb-4 text-primary text-center">
                <i class="bi bi-people-fill"></i> {{ $title }}
            </h3>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="text-center mb-3">
                <a href="{{ url('/user/create') }}" class="btn btn-primary">+ Tambah User</a>
            </div>

            <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th style="width: 50px;">ID</th>
                        <th>Nama</th>
                        <th>NPM</th>
                        <th>Kelas</th>
                        <th style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data tetap -->
                    <tr>
                        <td>1</td>
                        <td>Muhammad Zidan Rosyid</td>
                        <td>2317051044</td>
                        <td>C</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-warning">Edit</a>
                            <a href="#" class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Muhammad Randi Putra Kurniawan</td>
                        <td>2317051009</td>
                        <td>C</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-warning">Edit</a>
                            <a href="#" class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>

                    <!-- Data dari DB -->
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->nama }}</td>
                        <td>{{ $user->nim }}</td>
                        <td>{{ $user->kelas->nama ?? '-' }}</td>
                        <td>
                            <a href="{{ url('/user/'.$user->id.'/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ url('/user/'.$user->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data user tambahan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
