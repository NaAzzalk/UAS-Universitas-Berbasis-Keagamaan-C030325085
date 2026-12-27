@extends('layouts.admin')
@section('title', 'Tambah Visi & Misi')
@section('breadcrumb', 'Tambah Visi & Misi')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Tambah Visi, Misi, atau Tujuan</h1>
        <form method="POST" action="{{ route('admin.vision-missions.store') }}">@csrf @include('admin.vision-missions._form')</form>
    </div>
@endsection
