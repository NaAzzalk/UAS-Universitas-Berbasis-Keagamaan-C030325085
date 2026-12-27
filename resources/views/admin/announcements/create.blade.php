@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')
@section('breadcrumb', 'Tambah Pengumuman')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="font-title text-2xl font-bold text-on-surface">Tambah Pengumuman Baru</h1>
            <p class="mt-1 text-body-sm text-on-surface-secondary">Tambahkan informasi atau surat edaran resmi kampus.</p>
        </div>

        <form method="POST" action="{{ route('admin.announcements.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.announcements._form')
        </form>
    </div>
@endsection
