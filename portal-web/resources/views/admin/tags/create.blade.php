@extends('layouts.admin')

@section('title', 'Tambah Tag')
@section('page_title', 'Tambah Tag Baru')

@section('content')
    <div>
        <a href="{{ route('admin.tags.index') }}" class="inline-flex items-center gap-1 font-semibold text-[14px] text-light-secondary hover:text-light-primary">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Tag</span>
        </a>
    </div>

    <form method="POST" action="{{ route('admin.tags.store') }}" class="max-w-lg bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-6 flex flex-col gap-4">
        @csrf

        <div class="flex flex-col gap-1.5">
            <label for="name" class="font-body font-semibold text-[14px] text-light-on-surface">
                Nama Tag <span class="text-light-error">*</span>
            </label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
                placeholder="Contoh: Cloud Computing"
                class="w-full min-h-[44px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white font-body text-[14px] focus:outline-none focus:ring-2 focus:ring-light-secondary"
            >
            @error('name')
                <p class="text-[13px] text-light-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="slug" class="font-body font-semibold text-[14px] text-light-on-surface">
                Slug <span class="font-normal text-light-on-surface-variant">(opsional, otomatis jika kosong)</span>
            </label>
            <input
                id="slug"
                name="slug"
                type="text"
                value="{{ old('slug') }}"
                placeholder="cloud-computing"
                class="w-full min-h-[44px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white font-label text-[13px] focus:outline-none focus:ring-2 focus:ring-light-secondary"
            >
            @error('slug')
                <p class="text-[13px] text-light-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-[6px] bg-light-primary text-white font-semibold text-[14px] hover:bg-light-secondary">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                <span>Simpan Tag</span>
            </button>
            <a href="{{ route('admin.tags.index') }}" class="min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-[6px] border border-light-outline-variant bg-white font-semibold text-[14px] text-light-primary">
                Batal
            </a>
        </div>
    </form>
@endsection
