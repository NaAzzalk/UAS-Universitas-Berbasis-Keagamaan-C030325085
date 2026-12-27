@extends('layouts.admin')
@section('title', 'Ubah Visi & Misi')
@section('breadcrumb', 'Ubah Visi & Misi')
@section('content')
    <div class="space-y-6">
        <h1 class="font-title text-2xl font-bold text-on-surface">Ubah Visi, Misi, atau Tujuan</h1>
        <form method="POST" action="{{ route('admin.vision-missions.update', $visionMission) }}">@csrf @method('PUT') @include('admin.vision-missions._form')</form>
    </div>
@endsection
