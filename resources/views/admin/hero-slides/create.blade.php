@extends('layouts.admin')
@section('title', 'Tambah Hero Slide')
@section('breadcrumb', 'Tambah Hero Slide')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Tambah Hero Slide</h1>
        <form method="POST" action="{{ route('admin.hero-slides.store') }}" enctype="multipart/form-data">@csrf @include('admin.hero-slides._form')</form>
    </div>
@endsection
