@extends('layouts.admin')

@section('title', 'Tambah Agenda')
@section('breadcrumb', 'Tambah Agenda')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="font-title text-2xl font-bold text-on-surface">Tambah Agenda Baru</h1>
            <p class="mt-1 text-body-sm text-on-surface-secondary">Lengkapi rincian kajian atau jadwal kegiatan portal UIA.</p>
        </div>

        <form method="POST" action="{{ route('admin.agendas.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.agendas._form')
        </form>
    </div>
@endsection
