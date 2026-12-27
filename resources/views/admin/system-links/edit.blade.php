@extends('layouts.admin')
@section('title', 'Ubah Tautan Sistem')
@section('breadcrumb', 'Ubah Tautan Sistem')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Ubah Tautan Sistem</h1>
        <form method="POST" action="{{ route('admin.system-links.update', $systemLink) }}">@csrf @method('PUT') @include('admin.system-links._form')</form>
    </div>
@endsection
