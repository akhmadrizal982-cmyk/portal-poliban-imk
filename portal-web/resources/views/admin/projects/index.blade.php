@extends('layouts.admin')

@section('title', 'Daftar Proyek')
@section('page_title', 'Manajemen Portofolio Proyek')

@section('content')
    <div x-data="{ deleteModal: false, deleteUrl: '', deleteName: '' }" class="flex flex-col gap-6">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-4 md:p-5 flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.projects.index') }}" class="flex flex-wrap items-center gap-2 flex-1 min-w-[240px]">
                <label for="admin-q" class="sr-only">Cari proyek</label>
                <input
                    id="admin-q"
                    name="q"
                    type="search"
                    value="{{ $query }}"
                    placeholder="Cari judul atau nama mahasiswa..."
                    class="w-full sm:max-w-xs min-h-[40px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white text-[14px] focus:outline-none focus:ring-2 focus:ring-light-secondary"
                >
                <button type="submit" class="min-h-[40px] px-4 py-2 rounded-[6px] border border-light-outline-variant bg-light-surface-container-low font-semibold text-[13px] text-light-primary hover:bg-light-surface-container">
                    Cari
                </button>
                @if ($query !== '')
                    <a href="{{ route('admin.projects.index') }}" class="text-[13px] font-semibold text-light-secondary hover:underline px-2">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.projects.create') }}" class="min-h-[40px] inline-flex items-center gap-1.5 px-4 py-2 rounded-[6px] bg-light-primary text-white font-semibold text-[13px] hover:bg-light-secondary">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Proyek</span>
            </a>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-[14px]">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-[12px] text-light-on-surface-variant uppercase">
                        <tr>
                            <th class="px-5 py-3">Proyek</th>
                            <th class="px-5 py-3">Mahasiswa</th>
                            <th class="px-5 py-3">Tag</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($projects as $project)
                            <tr class="hover:bg-light-surface-container-low/50">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @php
                                            $thumb = $project->thumbnail
                                                ? (str_starts_with($project->thumbnail, 'http') ? $project->thumbnail : asset($project->thumbnail))
                                                : asset('images/fasilitas-lab.jpg');
                                        @endphp
                                        <img src="{{ $thumb }}" alt="" class="w-12 h-9 object-cover rounded-[4px] border border-light-outline-variant shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-light-primary">{{ $project->title }}</p>
                                            <p class="font-label text-[11px] text-light-on-surface-variant truncate">{{ $project->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-light-on-surface-variant whitespace-nowrap">{{ $project->student_name }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($project->tags as $tag)
                                            <span class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-[11px]">{{ $tag->name }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-3">
                                        <a href="{{ route('portfolio.show', $project->slug) }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-light-on-surface-variant hover:text-light-primary">Lihat</a>
                                        <a href="{{ route('admin.projects.edit', $project) }}" class="font-semibold text-light-secondary hover:text-light-primary">Edit</a>
                                        <button
                                            type="button"
                                            @click="deleteModal = true; deleteUrl = '{{ route('admin.projects.destroy', $project) }}'; deleteName = @js($project->title)"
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
                                    Belum ada proyek mahasiswa yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($projects->hasPages())
                <div class="p-4 border-t border-light-outline-variant">
                    {{ $projects->links() }}
                </div>
            @endif
        </div>

        {{-- Modal Konfirmasi Hapus Proyek (Alpine.js) --}}
        <div
            x-show="deleteModal"
            x-cloak
            x-transition.opacity.duration.150ms
            class="fixed inset-0 z-50 bg-light-primary/50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-project-title"
        >
            <div @click.outside="deleteModal = false" class="bg-white border border-light-outline-variant rounded-[8px] max-w-md w-full p-6 flex flex-col gap-4">
                <h2 id="delete-project-title" class="font-headline font-bold text-[18px] text-light-primary">Konfirmasi Hapus Proyek</h2>
                <p class="font-body text-[14px] text-light-on-surface-variant">
                    Apakah Anda yakin ingin menghapus proyek <strong class="text-light-primary" x-text="deleteName"></strong>? Tindakan ini tidak dapat dibatalkan.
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
