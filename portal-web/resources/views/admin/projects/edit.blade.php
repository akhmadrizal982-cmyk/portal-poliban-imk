@extends('layouts.admin')

@section('title', 'Edit Proyek')
@section('page_title', 'Edit Proyek Mahasiswa')

@section('content')
    <div>
        <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-1 font-semibold text-[14px] text-light-secondary hover:text-light-primary">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Proyek</span>
        </a>
    </div>

    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.projects._form', ['submitLabel' => 'Simpan Perubahan', 'project' => $project])
    </form>
@endsection
