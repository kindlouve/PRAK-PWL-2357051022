@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning text-white">
        Edit User
    </div>

    <div class="card-body">
        <form method="POST" action="/user/update/{{ $user->id }}">
            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ $user->nama }}">
            </div>

            <div class="mb-3">
                <label>NPM</label>
                <input type="text" name="npm" class="form-control" value="{{ $user->nim }}">
            </div>

            <div class="mb-3">
                <label>Kelas</label>
                <select name="kelas_id" class="form-control">
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" 
                            {{ $user->kelas_id == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-warning">Update</button>
            <a href="/users" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
