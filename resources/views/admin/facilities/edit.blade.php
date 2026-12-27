@extends('layouts.admin')
@section('title', 'Ubah Fasilitas')
@section('breadcrumb', 'Ubah Fasilitas')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Ubah Fasilitas</h1>
        <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.facilities._form')</form>
    </div>
@endsection
