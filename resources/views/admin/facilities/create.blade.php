@extends('layouts.admin')
@section('title', 'Tambah Fasilitas')
@section('breadcrumb', 'Tambah Fasilitas')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Tambah Fasilitas</h1>
        <form method="POST" action="{{ route('admin.facilities.store') }}" enctype="multipart/form-data">@csrf @include('admin.facilities._form')</form>
    </div>
@endsection
