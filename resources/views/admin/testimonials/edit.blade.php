@extends('layouts.admin')
@section('title', 'Ubah Testimoni')
@section('breadcrumb', 'Ubah Testimoni')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Ubah Testimoni</h1>
        <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.testimonials._form')</form>
    </div>
@endsection
