@extends('layouts.admin')

@section('title', 'Ubah Agenda')
@section('breadcrumb', 'Ubah Agenda')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="font-title text-2xl font-bold text-on-surface">Ubah Agenda</h1>
            <p class="mt-1 text-body-sm text-on-surface-secondary">{{ $agenda->judul }}</p>
        </div>

        <form method="POST" action="{{ route('admin.agendas.update', $agenda) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.agendas._form')
        </form>
    </div>
@endsection
