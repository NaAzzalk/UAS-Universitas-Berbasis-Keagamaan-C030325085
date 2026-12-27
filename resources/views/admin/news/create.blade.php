@extends('layouts.admin')

@section('title', 'Tulis Berita')
@section('breadcrumb', 'Tulis Berita')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="font-title text-2xl font-bold text-on-surface">Tulis Berita Baru</h1>
            <p class="mt-1 text-body-sm text-on-surface-secondary">Tambahkan kabar atau liputan kegiatan terbaru UIA.</p>
        </div>

        <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.news._form')
        </form>
    </div>
@endsection
