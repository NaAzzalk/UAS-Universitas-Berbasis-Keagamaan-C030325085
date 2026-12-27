@extends('layouts.admin')
@section('title', 'Tambah Program Studi')
@section('breadcrumb', 'Tambah Program Studi')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Tambah Program Studi</h1>
        <form method="POST" action="{{ route('admin.study-programs.store') }}" enctype="multipart/form-data">@csrf @include('admin.study-programs._form')</form>
    </div>
@endsection
