@php
    $userName = $user?->name ?? 'Pengguna';
    $userEmail = $user?->email ?? '';

    if ($user && ((method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) || ($user->relationLoaded('role') && $user->role?->name === 'Super Admin'))) {
        $roleLabel = 'Super Admin';
    } elseif ($user?->usertype === 'admin') {
        $roleLabel = 'Admin K3';
    } elseif ($user?->usertype === 'pgo') {
        $roleLabel = 'Karyawan';
    } elseif ($user?->usertype === 'user') {
        $roleLabel = 'Vendor';
    } else {
        $roleLabel = 'Pengguna';
    }

    $words = preg_split('/\s+/', trim($userName)) ?: [];
    $words = array_values(array_filter($words, fn ($word) => $word !== ''));
    $businessPrefixes = ['PT', 'PT.', 'CV', 'CV.', 'UD', 'UD.'];

    while (count($words) > 1 && in_array(strtoupper($words[0]), $businessPrefixes, true)) {
        array_shift($words);
    }

    $initials = collect($words)
        ->take(2)
        ->map(function ($word) {
            $cleaned = preg_replace('/^[^\p{L}\p{N}]+/u', '', $word);
            $source = $cleaned !== '' ? $cleaned : $word;

            return mb_strtoupper(mb_substr($source, 0, 1));
        })
        ->implode('');

    $initials = $initials !== '' ? $initials : 'U';
@endphp

<x-app-layout>
    <section class="pt-3 pb-10 px-2.5 sm:px-4 lg:px-5">
        <div class="w-full space-y-4">

            {{-- Banner Profil Deep Emerald (Selaras Tema Toolbar & Header) --}}
            <div class="relative rounded-2xl text-white shadow-[0_10px_28px_rgba(4,41,33,0.24)] border border-emerald-800/50 px-4 py-4 sm:px-6 sm:py-5 overflow-hidden">
                <div
                    class="pointer-events-none absolute inset-0 rounded-2xl -z-10"
                    style="background-color: #042921; background-image: linear-gradient(90deg, rgba(4, 41, 33, 0.98) 0%, rgba(5, 53, 42, 0.94) 42%, rgba(6, 78, 59, 0.84) 72%, rgba(6, 95, 70, 0.76) 100%), url('{{ asset('images/bg-login.jpg') }}'); background-size: cover; background-position: center 34%;"
                    aria-hidden="true"
                ></div>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white/15 backdrop-blur-sm border border-white/25 text-white text-base sm:text-lg font-bold flex items-center justify-center shadow-sm shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-base sm:text-lg font-bold tracking-tight text-white truncate">
                                    {{ $userName }}
                                </h1>
                                <span class="inline-flex items-center rounded-full bg-white/15 border border-white/20 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-100 shrink-0">
                                    {{ $roleLabel }}
                                </span>
                            </div>
                            <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-0.5 text-xs text-emerald-100/85">
                                @if ($userEmail !== '')
                                    <span class="truncate">{{ $userEmail }}</span>
                                @endif
                                @if ($user?->jabatan)
                                    <span class="hidden sm:inline text-white/30">&bull;</span>
                                    <span class="truncate">{{ $user->jabatan }}</span>
                                @elseif ($user?->isPgo())
                                    <span class="hidden sm:inline text-white/30">&bull;</span>
                                    <span class="text-amber-300 font-medium">Jabatan belum diisi</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <a
                        href="{{ $user->dashboardUrl() }}"
                        class="inline-flex items-center justify-center gap-2 w-full sm:w-auto rounded-xl bg-white hover:bg-emerald-50 text-emerald-900 text-xs sm:text-sm font-semibold px-4 py-2 shadow-sm hover:shadow transition shrink-0"
                    >
                        <svg class="w-4 h-4 text-emerald-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="19" y1="12" x2="5" y2="12" />
                            <polyline points="12 19 5 12 12 5" />
                        </svg>
                        <span>Kembali ke Dashboard</span>
                    </a>
                </div>
            </div>

            {{-- Global Alert Sukses / Validasi Bahasa Indonesia --}}
            @if (session('status') === 'profile-updated')
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    role="alert"
                    class="flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm"
                >
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                        <span class="font-medium">Informasi profil berhasil diperbarui.</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-800 text-lg leading-none" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if (session('status') === 'password-updated')
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    role="alert"
                    class="flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm"
                >
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                        <span class="font-medium">Kata sandi berhasil diperbarui. Gunakan kata sandi baru Anda pada sesi masuk berikutnya.</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-800 text-lg leading-none" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if ($errors->any() || $errors->updatePassword->any())
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    role="alert"
                    class="flex items-start justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm"
                >
                    <div class="flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        <div>
                            <p class="font-semibold">Gagal menyimpan perubahan. Periksa kembali isian berikut:</p>
                            <ul class="mt-1 list-disc list-inside space-y-0.5 text-xs sm:text-sm text-rose-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                                @foreach ($errors->updatePassword->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" @click="show = false" class="text-rose-500 hover:text-rose-700 text-lg leading-none" aria-label="Tutup">&times;</button>
                </div>
            @endif

            {{-- Grid 2 Kolom Desktop / 1 Kolom Mobile: Informasi Profil & Ubah Kata Sandi --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
                <div class="rounded-2xl bg-white border border-slate-200/80 shadow-sm p-5 sm:p-6">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="rounded-2xl bg-white border border-slate-200/80 shadow-sm p-5 sm:p-6">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Zona Berbahaya: Hapus Akun --}}
            <div class="rounded-2xl bg-white border border-rose-200/80 shadow-sm p-5 sm:p-6">
                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </section>
</x-app-layout>
