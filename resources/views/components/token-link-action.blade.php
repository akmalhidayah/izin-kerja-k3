@props([
    'record',
    'routeName',
    'regenerateType',
    'compact' => false,
    'popover' => false,
    'popoverKey' => null,
    'helpText' => 'Salin link berikut dan kirimkan ke pihak terkait untuk tanda tangan:',
])

@php
    $expiresAt = $record?->token_expires_at ? \Illuminate\Support\Carbon::parse($record->token_expires_at) : null;
    $isExpired = !$record?->token || !$expiresAt || $expiresAt->isPast();
    $tokenUrl = !$isExpired ? route($routeName, $record->token) : null;
    $popoverId = $popoverKey ?: 'token-' . $regenerateType;
@endphp

@if ($record)
    @if ($popover)
        <div
            class="relative inline-flex"
            @click.outside="if (openPopover === '{{ $popoverId }}') openPopover = null"
        >
            <button
                type="button"
                @click.stop="openPopover = openPopover === '{{ $popoverId }}' ? null : '{{ $popoverId }}'"
                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-700 transition"
                title="Kelola Link Token"
            >
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                </svg>
                <span>Token</span>
                @if ($isExpired)
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0" title="Token expired"></span>
                @endif
            </button>

            <div
                x-show="openPopover === '{{ $popoverId }}'"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                class="absolute left-1/2 -translate-x-1/2 top-full mt-2 w-72 p-3 rounded-xl bg-white border border-slate-200 shadow-xl z-30 text-left"
            >
                <p class="text-[11px] font-medium text-slate-600 leading-snug">
                    {{ $isExpired ? 'Link token sudah expired. Regenerate untuk membuat link baru:' : $helpText }}
                </p>

                <div class="flex items-center gap-1.5 mt-2">
                    <input
                        type="text"
                        value="{{ $tokenUrl ?? 'Token expired' }}"
                        readonly
                        class="text-[11px] border border-slate-200 rounded-lg px-2 py-1.5 w-full bg-slate-50 text-slate-700"
                    >

                    @if ($isExpired)
                        <form method="POST" action="{{ route('token-links.regenerate', ['type' => $regenerateType, 'id' => $record->id]) }}" class="shrink-0">
                            @csrf
                            <button type="submit"
                                class="px-2.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-semibold rounded-lg transition">
                                Regenerate
                            </button>
                        </form>
                    @else
                        <button type="button"
                            onclick='copyPermitTokenLink(@json($tokenUrl))'
                            class="px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-semibold rounded-lg transition shrink-0">
                            Salin
                        </button>
                    @endif
                </div>

                @if (!$isExpired)
                    <p class="mt-1.5 text-[10px] text-slate-500">
                        Expired: {{ $expiresAt->format('d/m/Y H:i') }}
                    </p>
                @endif
            </div>
        </div>
    @elseif ($compact)
        @if ($isExpired)
            <form method="POST" action="{{ route('token-links.regenerate', ['type' => $regenerateType, 'id' => $record->id]) }}" class="inline-flex">
                @csrf
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white p-1 rounded-full"
                    title="Regenerate Link Token">
                    <i class="fas fa-rotate text-xs"></i>
                </button>
            </form>
        @else
            <button type="button"
                onclick='copyPermitTokenLink(@json($tokenUrl))'
                class="bg-blue-600 hover:bg-blue-700 text-white p-1 rounded-full"
                title="Salin Link">
                <i class="fas fa-link text-xs"></i>
            </button>
        @endif
    @else
        <div class="mt-2 text-xs text-gray-700">
            {{ $isExpired ? 'Link token sudah expired. Regenerate untuk membuat link baru:' : $helpText }}
            <div class="flex items-center gap-2 mt-1">
                <input type="text" value="{{ $tokenUrl ?? 'Token expired' }}" readonly
                    class="text-xs border-gray-300 rounded p-1 w-full bg-gray-100">

                @if ($isExpired)
                    <form method="POST" action="{{ route('token-links.regenerate', ['type' => $regenerateType, 'id' => $record->id]) }}">
                        @csrf
                        <button type="submit"
                            class="px-2 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                            Regenerate
                        </button>
                    </form>
                @else
                    <button type="button"
                        onclick='copyPermitTokenLink(@json($tokenUrl))'
                        class="px-2 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">
                        Salin
                    </button>
                @endif
            </div>
            @if (!$isExpired)
                <div class="mt-1 text-[10px] text-gray-500">
                    Expired: {{ $expiresAt->format('d/m/Y H:i') }}
                </div>
            @endif
        </div>
    @endif
@endif

@once
    <script>
        function showPermitTokenNotice(icon, title, text) {
            if (window.Swal) {
                Swal.fire({
                    icon: icon,
                    title: title,
                    text: text,
                    timer: 2200,
                    showConfirmButton: false,
                });
                return;
            }

            alert(text || title);
        }

        function copyPermitTokenLink(tokenUrl) {
            navigator.clipboard.writeText(tokenUrl).then(() => {
                showPermitTokenNotice('success', 'Link berhasil disalin', 'Link token sudah masuk clipboard.');
            }).catch(() => {
                showPermitTokenNotice('error', 'Gagal menyalin', 'Salin link secara manual dari kolom link.');
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            @if (session('token_regenerated'))
                showPermitTokenNotice('success', 'Regenerate sukses', @json(session('token_regenerated')));
            @endif
        });
    </script>
@endonce
