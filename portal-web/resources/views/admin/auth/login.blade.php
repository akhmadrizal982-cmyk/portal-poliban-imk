@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
    <section class="py-12 md:py-20 bg-light-surface">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 flex justify-center">
            <div class="w-full max-w-md bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-6 md:p-8 flex flex-col gap-6">
                <div class="flex flex-col gap-2">
                    <div class="w-10 h-10 rounded-[8px] bg-light-primary text-light-on-primary flex items-center justify-center border border-gold">
                        <span class="material-symbols-outlined text-[20px] text-gold" aria-hidden="true">admin_panel_settings</span>
                    </div>
                    <h1 class="font-headline font-bold text-[24px] leading-[32px] text-light-primary">
                        Masuk Pengelola Portal
                    </h1>
                    <p class="font-body text-[14px] leading-[22px] text-light-on-surface-variant">
                        Masuk menggunakan akun admin untuk mengelola portofolio proyek mahasiswa dan tag POLIBAN.
                    </p>
                </div>

                @if (session('status'))
                    <div class="p-3.5 rounded-[6px] bg-success-soft border border-success/30 text-on-success-soft font-body text-[14px]">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-3.5 rounded-[6px] bg-light-error-container text-light-on-error-container font-body text-[14px]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="flex flex-col gap-4">
                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label for="admin-email" class="font-body font-semibold text-[14px] text-light-on-surface">Email Admin</label>
                        <input
                            id="admin-email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="admin@poliban.ac.id"
                            class="w-full min-h-[44px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white font-body text-[14px] text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-secondary focus:border-light-secondary"
                        >
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="admin-password" class="font-body font-semibold text-[14px] text-light-on-surface">Kata Sandi</label>
                        <input
                            id="admin-password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="w-full min-h-[44px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white font-body text-[14px] text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-secondary focus:border-light-secondary"
                        >
                    </div>

                    <label class="inline-flex items-center gap-2 text-[14px] text-light-on-surface-variant cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-light-secondary">
                        <span>Ingat sesi saya</span>
                    </label>

                    <button
                        type="submit"
                        class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-[6px] bg-light-primary text-light-on-primary font-body font-semibold text-[14px] hover:bg-light-secondary transition-colors duration-150"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                        <span>Masuk</span>
                    </button>
                </form>

                <div class="pt-4 border-t border-light-outline-variant">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-body font-semibold text-[14px] text-light-secondary hover:text-light-primary">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
