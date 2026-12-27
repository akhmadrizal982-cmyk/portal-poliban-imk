@extends('layouts.admin')

@section('title', 'Manajemen Tag')
@section('page_title', 'Manajemen Tag Portofolio')

@section('content')
    <div x-data="{ deleteModal: false, deleteUrl: '', deleteName: '', projectCount: 0 }" class="flex flex-col gap-6">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-4 md:p-5 flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.tags.index') }}" class="flex flex-wrap items-center gap-2 flex-1 min-w-[240px]">
                <label for="tag-q" class="sr-only">Cari tag</label>
                <input
                    id="tag-q"
                    name="q"
                    type="search"
                    value="{{ $query }}"
                    placeholder="Cari nama tag..."
                    class="w-full sm:max-w-xs min-h-[40px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white text-[14px] focus:outline-none focus:ring-2 focus:ring-light-secondary"
                >
                <button type="submit" class="min-h-[40px] px-4 py-2 rounded-[6px] border border-light-outline-variant bg-light-surface-container-low font-semibold text-[13px] text-light-primary hover:bg-light-surface-container">
                    Cari
                </button>
                @if ($query !== '')
                    <a href="{{ route('admin.tags.index') }}" class="text-[13px] font-semibold text-light-secondary hover:underline px-2">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.tags.create') }}" class="min-h-[40px] inline-flex items-center gap-1.5 px-4 py-2 rounded-[6px] bg-light-primary text-white font-semibold text-[13px] hover:bg-light-secondary">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Tag</span>
            </a>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-[14px]">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-[12px] text-light-on-surface-variant uppercase">
                        <tr>
                            <th class="px-5 py-3">Nama Tag</th>
                            <th class="px-5 py-3">Slug</th>
                            <th class="px-5 py-3">Jumlah Proyek</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($tags as $tag)
                            <tr class="hover:bg-light-surface-container-low/50">
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label font-medium text-[12px]">
                                        {{ $tag->name }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 font-label text-[13px] text-light-on-surface-variant">{{ $tag->slug }}</td>
                                <td class="px-5 py-3.5 tabular-nums font-semibold text-light-primary">{{ $tag->student_projects_count }} proyek</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-3">
                                        <a href="{{ route('admin.tags.edit', $tag) }}" class="font-semibold text-light-secondary hover:text-light-primary">Edit</a>
                                        <button
                                            type="button"
                                            @click="deleteModal = true; deleteUrl = '{{ route('admin.tags.destroy', $tag) }}'; deleteName = @js($tag->name); projectCount = {{ $tag->student_projects_count }}"
                                            class="font-semibold text-light-error hover:underline"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-light-on-surface-variant">
                                    Belum ada tag yang tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($tags->hasPages())
                <div class="p-4 border-t border-light-outline-variant">
                    {{ $tags->links() }}
                </div>
            @endif
        </div>

        {{-- Modal Konfirmasi Hapus Tag (Alpine.js) --}}
        <div
            x-show="deleteModal"
            x-cloak
            x-transition.opacity.duration.150ms
            class="fixed inset-0 z-50 bg-light-primary/50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-tag-title"
        >
            <div @click.outside="deleteModal = false" class="bg-white border border-light-outline-variant rounded-[8px] max-w-md w-full p-6 flex flex-col gap-4">
                <h2 id="delete-tag-title" class="font-headline font-bold text-[18px] text-light-primary">Konfirmasi Hapus Tag</h2>
                <p class="font-body text-[14px] text-light-on-surface-variant">
                    Apakah Anda yakin ingin menghapus tag <strong class="text-light-primary" x-text="deleteName"></strong>?
                </p>
                <p x-show="projectCount > 0" class="p-3 rounded-[6px] bg-warning-soft text-on-warning-soft text-[13px]">
                    Tag ini sedang terhubung ke <strong x-text="projectCount"></strong> proyek. Menghapus tag akan melepas relasinya dari proyek-proyek tersebut.
                </p>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="deleteModal = false" class="px-4 py-2 rounded-[6px] border border-light-outline-variant bg-white font-semibold text-[13px] text-light-primary">
                        Batal
                    </button>
                    <form :action="deleteUrl" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 rounded-[6px] bg-light-error text-white font-semibold text-[13px] hover:opacity-90">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
