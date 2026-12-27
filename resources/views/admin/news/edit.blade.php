@extends('layouts.admin')

@section('title', 'Ubah Berita')
@section('breadcrumb', 'Ubah Berita')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="font-title text-2xl font-bold text-on-surface">Ubah Berita</h1>
            <p class="mt-1 text-body-sm text-on-surface-secondary">{{ $news->judul }}</p>
        </div>

        <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.news._form')
        </form>
    </div>
@endsection
