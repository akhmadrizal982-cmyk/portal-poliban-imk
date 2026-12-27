@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Admin')

@section('content')
    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-6">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-5 flex flex-col gap-1">
            <span class="font-label text-[12px] text-light-secondary uppercase">Total Proyek Mahasiswa</span>
            <p class="font-display font-bold text-[32px] text-light-primary tabular-nums">{{ $totalProjects }}</p>
            <a href="{{ route('admin.projects.index') }}" class="text-[13px] font-semibold text-light-secondary hover:underline mt-1">Kelola proyek &rarr;</a>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-5 flex flex-col gap-1">
            <span class="font-label text-[12px] text-light-secondary uppercase">Total Tag Teknologi</span>
            <p class="font-display font-bold text-[32px] text-light-primary tabular-nums">{{ $totalTags }}</p>
            <a href="{{ route('admin.tags.index') }}" class="text-[13px] font-semibold text-light-secondary hover:underline mt-1">Kelola tag &rarr;</a>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-5 flex flex-col gap-1">
            <span class="font-label text-[12px] text-light-secondary uppercase">Total Relasi Proyek–Tag</span>
            <p class="font-display font-bold text-[32px] text-light-primary tabular-nums">{{ $totalRelations }}</p>
            <span class="text-[13px] text-light-on-surface-variant mt-1">Terhubung di tabel project_tag</span>
        </div>
    </div>

    {{-- Aksi Cepat & Daftar 5 Proyek Terbaru --}}
    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] overflow-hidden">
        <div class="p-5 border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-headline font-semibold text-[18px] text-light-primary">Proyek Terbaru</h2>
                <p class="font-body text-[13px] text-light-on-surface-variant">5 portofolio mahasiswa terbaru di database.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.tags.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-[6px] border border-light-outline-variant bg-white text-light-primary font-semibold text-[13px] hover:bg-light-surface-container-low">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                    <span>Tambah Tag</span>
                </a>
                <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-[6px] bg-light-primary text-white font-semibold text-[13px] hover:bg-light-secondary">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                    <span>Tambah Proyek</span>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[14px]">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-[12px] text-light-on-surface-variant uppercase">
                    <tr>
                        <th class="px-5 py-3">Judul Proyek</th>
                        <th class="px-5 py-3">Mahasiswa</th>
                        <th class="px-5 py-3">Tag</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($recentProjects as $project)
                        <tr class="hover:bg-light-surface-container-low/50">
                            <td class="px-5 py-3.5 font-semibold text-light-primary">{{ $project->title }}</td>
                            <td class="px-5 py-3.5 text-light-on-surface-variant whitespace-nowrap">{{ $project->student_name }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($project->tags as $tag)
                                        <span class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-[11px]">{{ $tag->name }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.projects.edit', $project) }}" class="font-semibold text-light-secondary hover:text-light-primary">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-light-on-surface-variant">Belum ada proyek mahasiswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
