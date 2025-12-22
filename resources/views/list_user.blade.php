@extends('layouts.app')

@section('title', 'List User')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <span>Daftar User</span>
        <a href="/user/create" class="btn btn-light btn-sm">+ Tambah User</a>
    </div>

    <div class="card-body">
        <x-user-table :users="$users" />
    </div>
</div>
@endsection

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
