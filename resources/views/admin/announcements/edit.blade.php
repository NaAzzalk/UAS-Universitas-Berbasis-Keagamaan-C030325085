@extends('layouts.admin')

@section('title', 'Ubah Pengumuman')
@section('breadcrumb', 'Ubah Pengumuman')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="font-title text-2xl font-bold text-on-surface">Ubah Pengumuman</h1>
            <p class="mt-1 text-body-sm text-on-surface-secondary">{{ $announcement->judul }}</p>
        </div>

        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.announcements._form')
        </form>
    </div>
@endsection
