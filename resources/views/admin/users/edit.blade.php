@extends('layouts.admin')
@section('title', 'Ubah Pengguna')
@section('breadcrumb', 'Ubah Pengguna')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Ubah Pengguna</h1>
        <form method="POST" action="{{ route('admin.users.update', $user) }}">@csrf @method('PUT') @include('admin.users._form')</form>
    </div>
@endsection
