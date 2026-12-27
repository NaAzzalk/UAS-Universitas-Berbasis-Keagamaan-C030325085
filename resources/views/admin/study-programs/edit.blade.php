@extends('layouts.admin')
@section('title', 'Ubah Program Studi')
@section('breadcrumb', 'Ubah Program Studi')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Ubah Program Studi</h1>
        <form method="POST" action="{{ route('admin.study-programs.update', $studyProgram) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.study-programs._form')</form>
    </div>
@endsection
