@php
    $selectedTagIds = old('tags', isset($project) ? $project->tags->pluck('id')->all() : []);
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- Kolom Kiri: Data Utama --}}
    <div class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-5 md:p-6 flex flex-col gap-4">
        <div class="flex flex-col gap-1.5">
            <label for="title" class="font-body font-semibold text-[14px] text-light-on-surface">
                Judul Proyek <span class="text-light-error">*</span>
            </label>
            <input
                id="title"
                name="title"
                type="text"
                value="{{ old('title', $project->title ?? '') }}"
                required
                placeholder="Contoh: Sistem Monitoring Kualitas Air Sungai Barito"
                class="w-full min-h-[44px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white font-body text-[14px] focus:outline-none focus:ring-2 focus:ring-light-secondary"
            >
            @error('title')
                <p class="text-[13px] text-light-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label for="student_name" class="font-body font-semibold text-[14px] text-light-on-surface">
                    Nama Mahasiswa <span class="text-light-error">*</span>
                </label>
                <input
                    id="student_name"
                    name="student_name"
                    type="text"
                    value="{{ old('student_name', $project->student_name ?? '') }}"
                    required
                    placeholder="Contoh: Akhmad Rizal"
                    class="w-full min-h-[44px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white font-body text-[14px] focus:outline-none focus:ring-2 focus:ring-light-secondary"
                >
                @error('student_name')
                    <p class="text-[13px] text-light-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="slug" class="font-body font-semibold text-[14px] text-light-on-surface">
                    Slug URL <span class="font-normal text-light-on-surface-variant">(opsional, otomatis jika kosong)</span>
                </label>
                <input
                    id="slug"
                    name="slug"
                    type="text"
                    value="{{ old('slug', $project->slug ?? '') }}"
                    placeholder="sistem-monitoring-air"
                    class="w-full min-h-[44px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white font-label text-[13px] focus:outline-none focus:ring-2 focus:ring-light-secondary"
                >
                @error('slug')
                    <p class="text-[13px] text-light-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="project_url" class="font-body font-semibold text-[14px] text-light-on-surface">
                Tautan Demo / Repositori <span class="font-normal text-light-on-surface-variant">(opsional)</span>
            </label>
            <input
                id="project_url"
                name="project_url"
                type="url"
                value="{{ old('project_url', $project->project_url ?? '') }}"
                placeholder="https://github.com/username/nama-proyek"
                class="w-full min-h-[44px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white font-body text-[14px] focus:outline-none focus:ring-2 focus:ring-light-secondary"
            >
            @error('project_url')
                <p class="text-[13px] text-light-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="description" class="font-body font-semibold text-[14px] text-light-on-surface">
                Deskripsi Proyek <span class="text-light-error">*</span>
            </label>
            <textarea
                id="description"
                name="description"
                rows="6"
                required
                placeholder="Jelaskan latar belakang, fitur utama, dan teknologi yang digunakan..."
                class="w-full px-3.5 py-2.5 rounded-[6px] border border-light-outline-variant bg-white font-body text-[14px] leading-[22px] focus:outline-none focus:ring-2 focus:ring-light-secondary"
            >{{ old('description', $project->description ?? '') }}</textarea>
            @error('description')
                <p class="text-[13px] text-light-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Kolom Kanan: Thumbnail & Multi-Tag --}}
    <div class="lg:col-span-4 flex flex-col gap-6">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-5 flex flex-col gap-3">
            <h2 class="font-headline font-semibold text-[16px] text-light-primary">Thumbnail Proyek</h2>
            @if (!empty($project?->thumbnail))
                <img
                    src="{{ str_starts_with($project->thumbnail, 'http') ? $project->thumbnail : asset($project->thumbnail) }}"
                    alt="Thumbnail saat ini"
                    class="w-full h-36 object-cover rounded-[6px] border border-light-outline-variant"
                >
            @endif
            <div class="flex flex-col gap-1.5">
                <label for="thumbnail_file" class="font-body font-semibold text-[13px] text-light-on-surface">Unggah Gambar (JPG/PNG/WebP, maks 2MB)</label>
                <input
                    id="thumbnail_file"
                    name="thumbnail_file"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="text-[13px] text-light-on-surface-variant file:mr-3 file:py-2 file:px-3 file:rounded-[6px] file:border file:border-light-outline-variant file:bg-light-surface-container-low file:text-[13px] file:font-semibold file:text-light-primary"
                >
                @error('thumbnail_file')
                    <p class="text-[13px] text-light-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h2 class="font-headline font-semibold text-[16px] text-light-primary">
                    Hubungkan Tag <span class="text-light-error">*</span>
                </h2>
                <a href="{{ route('admin.tags.create') }}" class="text-[12px] font-semibold text-light-secondary hover:underline">+ Tag Baru</a>
            </div>
            <div class="grid grid-cols-2 gap-2 max-h-60 overflow-y-auto pr-1">
                @forelse ($tags as $tag)
                    <label class="flex items-center gap-2 p-2 rounded-[6px] border border-light-outline-variant hover:bg-light-surface-container-low cursor-pointer text-[13px]">
                        <input
                            type="checkbox"
                            name="tags[]"
                            value="{{ $tag->id }}"
                            @checked(in_array($tag->id, $selectedTagIds))
                            class="rounded border-light-outline-variant text-light-primary focus:ring-light-secondary"
                        >
                        <span class="truncate">{{ $tag->name }}</span>
                    </label>
                @empty
                    <p class="col-span-2 text-[13px] text-light-on-surface-variant">Belum ada tag. Buat tag terlebih dahulu.</p>
                @endforelse
            </div>
            @error('tags')
                <p class="text-[13px] text-light-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-[6px] bg-light-primary text-white font-body font-semibold text-[14px] hover:bg-light-secondary transition-colors duration-150">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                <span>{{ $submitLabel }}</span>
            </button>
            <a href="{{ route('admin.projects.index') }}" class="min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-[6px] border border-light-outline-variant bg-white text-light-primary font-body font-semibold text-[14px] hover:bg-light-surface-container-low">
                Batal
            </a>
        </div>
    </div>
</div>
