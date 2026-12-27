@extends('layouts.admin')
@section('title', 'Tambah Tautan Sistem')
@section('breadcrumb', 'Tambah Tautan Sistem')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Tambah Tautan Sistem</h1>
        <form method="POST" action="{{ route('admin.system-links.store') }}">@csrf @include('admin.system-links._form')</form>
    </div>
@endsection
