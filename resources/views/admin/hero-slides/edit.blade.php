@extends('layouts.admin')
@section('title', 'Ubah Hero Slide')
@section('breadcrumb', 'Ubah Hero Slide')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Ubah Hero Slide</h1>
        <form method="POST" action="{{ route('admin.hero-slides.update', $heroSlide) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.hero-slides._form')</form>
    </div>
@endsection
