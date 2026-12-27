@extends('layouts.admin')
@section('title', 'Tambah Testimoni')
@section('breadcrumb', 'Tambah Testimoni')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Tambah Testimoni</h1>
        <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data">@csrf @include('admin.testimonials._form')</form>
    </div>
@endsection
