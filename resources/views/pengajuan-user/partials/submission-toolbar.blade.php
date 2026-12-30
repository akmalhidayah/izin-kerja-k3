@php
    $isPgo = $isPgo ?? false;
    $pickerItems = $pickerItems ?? [];
    $totalSteps = count($steps ?? []);
    $completedSteps = collect($steps ?? [])->where('status', 'done')->count();
    $createdAtFormatted = $notification?->created_at
        ? \Carbon\Carbon::parse($notification->created_at)->format('d-m-Y H:i')
        : '-';
    $selectedPickerItem = collect($pickerItems)->firstWhere('id', (int) $selectedId);
@endphp

<div class="relative z-20 rounded-2xl text-white shadow-[0_10px_28px_rgba(4,41,33,0.24)] border border-emerald-800/50 px-3.5 py-2.5 sm:px-5 sm:py-3">
    {{-- Latar Dekorasi Foto Pabrik + Gradien Deep Emerald (Terpisah agar Popover Tidak Terpotong) --}}
    <div
        class="pointer-events-none absolute inset-0 rounded-2xl overflow-hidden -z-10"
        style="background-color: #042921; background-image: linear-gradient(90deg, rgba(4, 41, 33, 0.98) 0%, rgba(5, 53, 42, 0.94) 42%, rgba(6, 78, 59, 0.84) 72%, rgba(6, 95, 70, 0.76) 100%), url('{{ asset('images/bg-login.jpg') }}'); background-size: cover; background-position: center 34%;"
        aria-hidden="true"
    ></div>

    {{-- Baris Atas: Aksi Utama (Searchable Picker + Buat Pengajuan Baru) --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-2.5 border-b border-white/15">
        {{-- Kiri: Ultra-Clean Searchable Pengajuan Picker --}}
        <div
            x-data="{
                open: false,
                query: '',
                tab: 'semua',
                activeIndex: 0,
                items: @js($pickerItems),
                selectedId: @js($selectedId ? (int) $selectedId : null),
                get hasAnyRevisi() {
                    return this.items.some(i => i.state === 'revisi');
                },
                get filteredItems() {
                    const q = this.query.trim().toLowerCase();
                    return this.items.filter(item => {
                        if (this.tab !== 'semua' && item.state !== this.tab) return false;
                        if (!q) return true;
                        return (item.number || '').toLowerCase().includes(q)
                            || (item.description || '').toLowerCase().includes(q)
                            || (item.full_date || '').toLowerCase().includes(q);
                    });
                },
                toggle() {
                    this.open = !this.open;
                    if (this.open) {
                        this.activeIndex = 0;
                        this.$nextTick(() => this.$refs.searchInput?.focus());
                    }
                },
                close() {
                    this.open = false;
                },
                setTab(nextTab) {
                    this.tab = nextTab;
                    this.activeIndex = 0;
                },
                moveDown() {
                    const len = this.filteredItems.length;
                    if (len === 0) return;
                    this.activeIndex = (this.activeIndex + 1) % len;
                },
                moveUp() {
                    const len = this.filteredItems.length;
                    if (len === 0) return;
                    this.activeIndex = (this.activeIndex - 1 + len) % len;
                },
                selectActive() {
                    const target = this.filteredItems[this.activeIndex];
                    if (target && target.url) {
                        window.location.href = target.url;
                    }
                }
            }"
            @keydown.escape.window="close()"
            @keydown.arrow-down.prevent="if (open) moveDown()"
            @keydown.arrow-up.prevent="if (open) moveUp()"
            @keydown.enter.prevent="if (open) selectActive()"
            class="flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-2.5 w-full sm:w-auto"
        >
            <span class="text-[10px] font-semibold uppercase tracking-wider text-emerald-200/90 whitespace-nowrap">
                Pengajuan Aktif
            </span>

            <div class="relative w-full sm:w-auto">
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    {{-- Trigger Button (1 Baris Ringkas & Bersih) --}}
                    <button
                        type="button"
                        @click.stop="toggle()"
                        :aria-expanded="open.toString()"
                        aria-haspopup="listbox"
                        class="inline-flex items-center justify-between gap-2 flex-1 min-w-0 sm:flex-none sm:w-[320px] rounded-xl bg-white hover:bg-slate-50 text-slate-800 text-xs sm:text-sm px-3.5 py-2 border border-white/20 shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-300 transition"
                    >
                        @if ($selectedPickerItem)
                            <span class="truncate text-left">
                                <span class="font-semibold text-slate-900">{{ $selectedPickerItem['number'] }}</span>
                                <span class="mx-1.5 text-slate-300">&middot;</span>
                                <span class="text-slate-500 font-normal">{{ $selectedPickerItem['full_date'] }}</span>
                            </span>
                        @else
                            <span class="truncate text-left text-slate-500 font-normal">Belum ada pengajuan</span>
                        @endif

                        <svg
                            class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0"
                            :class="{ 'rotate-180': open }"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.75"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M6 9l6 6 6-6" />
                        </svg>
                    </button>

                    {{-- Mobile Only: Tombol Ikon "+" Buat Pengajuan Baru sejajar Picker --}}
                    <button
                        type="button"
                        @click="activeModal = 'modal-op_spk'"
                        aria-label="Buat Pengajuan Baru"
                        title="Buat Pengajuan Baru"
                        class="sm:hidden inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white hover:bg-emerald-50 text-emerald-700 border border-white/20 shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-300 transition shrink-0"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                    </button>
                </div>

                {{-- Desktop Floating Popover (sm+) --}}
                <div
                    x-show="open"
                    x-cloak
                    @click.outside="if (window.innerWidth >= 640) close()"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 scale-[0.98] -translate-y-1"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-[0.98] -translate-y-1"
                    class="hidden sm:block absolute left-0 mt-2 w-[390px] rounded-2xl bg-white border border-slate-200/90 shadow-[0_16px_48px_rgba(15,23,42,0.14)] overflow-hidden z-40 text-slate-800"
                >
                    {{-- Kolom Pencarian Minimalis --}}
                    <div class="p-3 pb-2">
                        <div class="relative">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8" />
                                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                            </svg>
                            <input
                                x-ref="searchInput"
                                x-model="query"
                                @input="activeIndex = 0"
                                type="text"
                                placeholder="Cari nomor atau pekerjaan..."
                                class="w-full rounded-xl bg-slate-50/80 border border-slate-200/80 pl-9 pr-8 py-2 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-emerald-400 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition"
                            >
                            <button
                                type="button"
                                x-show="query.length > 0"
                                @click="query = ''; activeIndex = 0; $refs.searchInput?.focus()"
                                aria-label="Hapus pencarian"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-200/70 flex items-center justify-center text-xs transition"
                            >
                                &times;
                            </button>
                        </div>
                    </div>

                    {{-- Tab Filter Garis Bawah Minimalis --}}
                    <div class="px-3 border-b border-slate-100 flex items-center gap-5 text-xs">
                        <button
                            type="button"
                            @click="setTab('semua')"
                            class="py-2 border-b-2 transition"
                            :class="tab === 'semua' ? 'border-emerald-600 text-emerald-700 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-700 font-medium'"
                        >
                            Semua
                        </button>
                        <button
                            type="button"
                            @click="setTab('proses')"
                            class="py-2 border-b-2 transition"
                            :class="tab === 'proses' ? 'border-emerald-600 text-emerald-700 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-700 font-medium'"
                        >
                            Proses
                        </button>
                        <button
                            type="button"
                            @click="setTab('revisi')"
                            class="py-2 border-b-2 transition inline-flex items-center gap-1.5"
                            :class="tab === 'revisi' ? 'border-emerald-600 text-emerald-700 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-700 font-medium'"
                        >
                            <span>Revisi</span>
                            <span x-show="hasAnyRevisi" class="w-1.5 h-1.5 rounded-full bg-rose-500" aria-hidden="true"></span>
                        </button>
                        <button
                            type="button"
                            @click="setTab('selesai')"
                            class="py-2 border-b-2 transition"
                            :class="tab === 'selesai' ? 'border-emerald-600 text-emerald-700 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-700 font-medium'"
                        >
                            Selesai
                        </button>
                    </div>

                    {{-- Daftar Item Lapang --}}
                    <div class="p-2 max-h-80 overflow-y-auto space-y-0.5" role="listbox">
                        <template x-for="(item, idx) in filteredItems" :key="item.id">
                            <a
                                :href="item.url"
                                @mouseenter="activeIndex = idx"
                                role="option"
                                :aria-selected="(Number(item.id) === Number(selectedId)).toString()"
                                class="flex items-start justify-between gap-3 rounded-xl px-3 py-2.5 transition"
                                :class="Number(item.id) === Number(selectedId) ? 'bg-emerald-50/80' : (idx === activeIndex ? 'bg-slate-50' : 'hover:bg-slate-50')"
                            >
                                <div class="min-w-0">
                                    <p class="text-[13px] font-semibold text-slate-900 truncate" x-text="item.number"></p>
                                    <p class="text-xs text-slate-500 truncate mt-0.5" x-text="item.description || 'Tanpa deskripsi pekerjaan'"></p>
                                </div>

                                <div class="text-right shrink-0">
                                    <template x-if="item.state === 'selesai'">
                                        <span class="inline-flex items-center justify-end gap-1 text-[11px] font-medium text-emerald-600">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                            <span>Selesai</span>
                                        </span>
                                    </template>
                                    <template x-if="item.state === 'revisi'">
                                        <span class="inline-flex items-center justify-end gap-1.5 text-[11px] font-medium text-rose-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500" aria-hidden="true"></span>
                                            <span>Revisi</span>
                                        </span>
                                    </template>
                                    <template x-if="item.state === 'proses'">
                                        <span class="inline-flex items-center justify-end gap-1.5 text-[11px] font-medium text-slate-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500" aria-hidden="true"></span>
                                            <span x-text="item.done_count + '/' + item.total_steps"></span>
                                        </span>
                                    </template>
                                    <p class="text-[11px] text-slate-400 mt-0.5" x-text="item.short_date"></p>
                                </div>
                            </a>
                        </template>

                        <div x-show="filteredItems.length === 0" class="py-8 text-center text-xs text-slate-400">
                            Tidak ada pengajuan yang cocok.
                        </div>
                    </div>
                </div>

                {{-- Mobile Bottom Sheet (< sm) via Teleport agar Bebas Stacking Context --}}
                <template x-teleport="body">
                    <div x-show="open" x-cloak class="sm:hidden">
                        <div
                            x-show="open"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            @click.stop="close()"
                            class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-[2px]"
                            aria-hidden="true"
                        ></div>

                        <div
                            x-show="open"
                            @click.stop
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="translate-y-full"
                            x-transition:enter-end="translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="translate-y-0"
                            x-transition:leave-end="translate-y-full"
                            class="fixed inset-x-0 bottom-0 z-50 rounded-t-3xl bg-white shadow-2xl max-h-[82vh] flex flex-col text-slate-800"
                        >
                            <div class="w-10 h-1 rounded-full bg-slate-200 mx-auto mt-2.5" aria-hidden="true"></div>

                            <div class="flex items-center justify-between px-4 pt-3 pb-2">
                                <h3 class="text-sm font-semibold text-slate-900">Pilih Pengajuan</h3>
                                <button
                                    type="button"
                                    @click="close()"
                                    aria-label="Tutup daftar pengajuan"
                                    class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center text-lg leading-none"
                                >
                                    &times;
                                </button>
                            </div>

                            {{-- Input Cari Mobile --}}
                            <div class="px-4 pb-2">
                                <div class="relative">
                                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="11" cy="11" r="8" />
                                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                    </svg>
                                    <input
                                        x-model="query"
                                        @input="activeIndex = 0"
                                        type="text"
                                        placeholder="Cari nomor atau pekerjaan..."
                                        class="w-full rounded-xl bg-slate-50/80 border border-slate-200/80 pl-9 pr-8 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-emerald-400 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition"
                                    >
                                    <button
                                        type="button"
                                        x-show="query.length > 0"
                                        @click="query = ''; activeIndex = 0"
                                        aria-label="Hapus pencarian"
                                        class="absolute right-2.5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-200/70 flex items-center justify-center text-sm"
                                    >
                                        &times;
                                    </button>
                                </div>
                            </div>

                            {{-- Tab Garis Bawah Mobile --}}
                            <div class="px-4 border-b border-slate-100 flex items-center gap-5 text-xs">
                                <button
                                    type="button"
                                    @click="setTab('semua')"
                                    class="py-2.5 border-b-2 transition"
                                    :class="tab === 'semua' ? 'border-emerald-600 text-emerald-700 font-semibold' : 'border-transparent text-slate-500 font-medium'"
                                >
                                    Semua
                                </button>
                                <button
                                    type="button"
                                    @click="setTab('proses')"
                                    class="py-2.5 border-b-2 transition"
                                    :class="tab === 'proses' ? 'border-emerald-600 text-emerald-700 font-semibold' : 'border-transparent text-slate-500 font-medium'"
                                >
                                    Proses
                                </button>
                                <button
                                    type="button"
                                    @click="setTab('revisi')"
                                    class="py-2.5 border-b-2 transition inline-flex items-center gap-1.5"
                                    :class="tab === 'revisi' ? 'border-emerald-600 text-emerald-700 font-semibold' : 'border-transparent text-slate-500 font-medium'"
                                >
                                    <span>Revisi</span>
                                    <span x-show="hasAnyRevisi" class="w-1.5 h-1.5 rounded-full bg-rose-500" aria-hidden="true"></span>
                                </button>
                                <button
                                    type="button"
                                    @click="setTab('selesai')"
                                    class="py-2.5 border-b-2 transition"
                                    :class="tab === 'selesai' ? 'border-emerald-600 text-emerald-700 font-semibold' : 'border-transparent text-slate-500 font-medium'"
                                >
                                    Selesai
                                </button>
                            </div>

                            {{-- Daftar Item Mobile --}}
                            <div class="p-3 overflow-y-auto flex-1 space-y-1">
                                <template x-for="item in filteredItems" :key="'m-' + item.id">
                                    <a
                                        :href="item.url"
                                        class="flex items-start justify-between gap-3 rounded-xl px-3.5 py-3 transition"
                                        :class="Number(item.id) === Number(selectedId) ? 'bg-emerald-50/80' : 'active:bg-slate-100'"
                                    >
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-slate-900 truncate" x-text="item.number"></p>
                                            <p class="text-xs text-slate-500 truncate mt-0.5" x-text="item.description || 'Tanpa deskripsi pekerjaan'"></p>
                                        </div>

                                        <div class="text-right shrink-0">
                                            <template x-if="item.state === 'selesai'">
                                                <span class="inline-flex items-center justify-end gap-1 text-xs font-medium text-emerald-600">
                                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <polyline points="20 6 9 17 4 12" />
                                                    </svg>
                                                    <span>Selesai</span>
                                                </span>
                                            </template>
                                            <template x-if="item.state === 'revisi'">
                                                <span class="inline-flex items-center justify-end gap-1.5 text-xs font-medium text-rose-600">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500" aria-hidden="true"></span>
                                                    <span>Revisi</span>
                                                </span>
                                            </template>
                                            <template x-if="item.state === 'proses'">
                                                <span class="inline-flex items-center justify-end gap-1.5 text-xs font-medium text-slate-700">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500" aria-hidden="true"></span>
                                                    <span x-text="item.done_count + '/' + item.total_steps"></span>
                                                </span>
                                            </template>
                                            <p class="text-[11px] text-slate-400 mt-0.5" x-text="item.short_date"></p>
                                        </div>
                                    </a>
                                </template>

                                <div x-show="filteredItems.length === 0" class="py-10 text-center text-xs text-slate-400">
                                    Tidak ada pengajuan yang cocok.
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Kanan: Tombol Primary (Desktop >= sm) --}}
        <button
            type="button"
            @click="activeModal = 'modal-op_spk'"
            class="hidden sm:inline-flex items-center justify-center gap-1.5 sm:w-auto rounded-xl bg-white hover:bg-emerald-50 text-emerald-900 text-xs sm:text-sm font-semibold px-3.5 py-2 shadow-sm hover:shadow transition focus:outline-none focus:ring-2 focus:ring-emerald-300 shrink-0"
        >
            <svg class="w-4 h-4 text-emerald-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            <span>Buat Pengajuan Baru</span>
        </button>
    </div>

    {{-- Baris Bawah: Metadata Inline Tipis & Progres --}}
    <div class="pt-2 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-2">
        {{-- Kiri: Metadata Strip 1 Baris --}}
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 sm:gap-x-0 sm:divide-x sm:divide-white/15 text-xs min-w-0">
            {{-- 1. Vendor / Karyawan PGO --}}
            <div class="flex items-center gap-1.5 sm:px-3 first:sm:pl-0 min-w-0">
                @if ($isPgo)
                    <svg class="w-3.5 h-3.5 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                @else
                    <svg class="w-3.5 h-3.5 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 21h18" />
                        <path d="M5 21V7l8-4v18" />
                        <path d="M19 21V11l-6-4" />
                        <path d="M9 9v.01" />
                        <path d="M9 12v.01" />
                        <path d="M9 15v.01" />
                        <path d="M9 18v.01" />
                    </svg>
                @endif
                <span class="text-emerald-200/80 shrink-0">{{ $isPgo ? 'Nama:' : 'Vendor:' }}</span>
                <span class="font-semibold text-white truncate max-w-[200px] sm:max-w-[240px]">
                    {{ Auth::user()->name }}
                </span>
            </div>

            {{-- 2. Jabatan (Khusus PGO) --}}
            @if ($isPgo)
                <div class="flex items-center gap-1.5 sm:px-3 min-w-0">
                    <svg class="w-3.5 h-3.5 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                    </svg>
                    <span class="text-emerald-200/80 shrink-0">Jabatan:</span>
                    @if (Auth::user()->jabatan)
                        <span class="font-semibold text-white truncate max-w-[160px]">
                            {{ Auth::user()->jabatan }}
                        </span>
                    @else
                        <a href="{{ route('profile.edit') }}" class="font-semibold text-amber-300 hover:text-amber-200 underline decoration-amber-300/60 truncate">
                            Isi jabatan di profil
                        </a>
                    @endif
                </div>
            @endif

            {{-- 3. Admin K3 --}}
            <div class="flex items-center gap-1.5 sm:px-3 min-w-0">
                <svg class="w-3.5 h-3.5 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <circle cx="12" cy="9.5" r="2" />
                    <path d="M8.5 15.5c.8-1.5 2.1-2.2 3.5-2.2s2.7.7 3.5 2.2" />
                </svg>
                <span class="text-emerald-200/80 shrink-0">Admin K3:</span>
                <span class="font-semibold text-white truncate max-w-[160px]">
                    {{ $notification?->assignedAdmin?->name ?? '-' }}
                </span>
            </div>

            {{-- 4. Dibuat --}}
            <div class="flex items-center gap-1.5 sm:px-3 min-w-0">
                <svg class="w-3.5 h-3.5 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <polyline points="12 7 12 12 15.5 14" />
                </svg>
                <span class="text-emerald-200/80 shrink-0">Dibuat:</span>
                <span class="font-semibold text-white whitespace-nowrap">
                    {{ $createdAtFormatted }}
                </span>
            </div>
        </div>

        {{-- Kanan: Badge Progres Tipis --}}
        <div class="inline-flex items-center justify-center sm:justify-start gap-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 px-3 py-1 text-[11px] font-semibold text-white w-full sm:w-auto shrink-0">
            <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]" aria-hidden="true"></span>
            <span>{{ $completedSteps }} / {{ $totalSteps }} Tahap Selesai</span>
        </div>
    </div>
</div>
