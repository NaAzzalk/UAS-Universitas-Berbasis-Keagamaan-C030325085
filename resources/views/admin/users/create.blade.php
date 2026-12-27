@extends('layouts.admin')
@section('title', 'Tambah Pengguna')
@section('breadcrumb', 'Tambah Pengguna')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Tambah Pengguna Baru</h1>
        <form method="POST" action="{{ route('admin.users.store') }}">@csrf @include('admin.users._form')</form>
    </div>
@endsection
