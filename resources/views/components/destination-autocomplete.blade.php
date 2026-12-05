@props([
    'prefix' => 'dest',
    'label' => 'Kota / Kecamatan Tujuan Pengiriman',
    'required' => false,
    'destinationId' => '',
    'destinationLabel' => '',
    'placeholder' => 'Ketik kecamatan, kota, atau kode pos (contoh: Gambir / Bekasi / 15157)...',
    'helperText' => '',
])

@php
    $destIdVal = trim((string) $destinationId);
    $destLabelVal = trim((string) $destinationLabel);
    $hasSelection = $destIdVal !== '' && $destLabelVal !== '';
    if (!$hasSelection) {
        $destIdVal = '';
        $destLabelVal = '';
    }
@endphp

<div class="space-y-1.5 relative" id="{{ $prefix }}-wrapper" data-dest-prefix="{{ $prefix }}">
    <label for="{{ $prefix }}-search" class="block text-xs font-bold text-neutral-700 dark:text-zinc-300">
        {{ $label }}
        @if($required)
            <span class="text-[#C8102E]">*</span>
        @endif
    </label>

    <input type="hidden" id="{{ $prefix }}-id" name="destination_id" value="{{ $destIdVal }}">
    <input type="hidden" id="{{ $prefix }}-label" name="destination_label" value="{{ $destLabelVal }}">

    <div class="relative">
        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-neutral-400 dark:text-zinc-500 text-sm pointer-events-none">
            <i class="fa-solid fa-map-location-dot"></i>
        </span>
        <input
            type="text"
            id="{{ $prefix }}-search"
            value="{{ $destLabelVal }}"
            autocomplete="off"
            placeholder="{{ $placeholder }}"
            oninput="window.GasproDestPicker.onInput('{{ $prefix }}', this.value)"
            onfocus="window.GasproDestPicker.onFocus('{{ $prefix }}')"
            class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-neutral-300 dark:border-zinc-700 text-xs sm:text-sm outline-none focus:border-[#C8102E] focus:ring-1 focus:ring-[#C8102E] bg-neutral-50/50 dark:bg-zinc-900 text-neutral-900 dark:text-white placeholder-neutral-400 dark:placeholder-zinc-500 transition"
        >
        <button
            type="button"
            id="{{ $prefix }}-clear"
            onclick="window.GasproDestPicker.clear('{{ $prefix }}')"
            title="Hapus pilihan wilayah"
            class="{{ $hasSelection ? '' : 'hidden' }} absolute inset-y-0 right-0 pr-3.5 flex items-center text-neutral-400 hover:text-[#C8102E] transition cursor-pointer"
        >
            <i class="fa-solid fa-circle-xmark text-sm"></i>
        </button>
    </div>

    <!-- Dropdown Hasil Pencarian RajaOngkir -->
    <div
        id="{{ $prefix }}-dropdown"
        class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-700 rounded-xl shadow-2xl z-50 max-h-60 overflow-y-auto divide-y divide-neutral-100 dark:divide-zinc-800"
    ></div>

    <!-- Badge Wilayah Terpilih -->
    <div
        id="{{ $prefix }}-badge"
        class="{{ $hasSelection ? '' : 'hidden' }} p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 flex items-center justify-between gap-2.5 text-xs"
    >
        <div class="flex items-start gap-2 min-w-0">
            <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 text-sm mt-0.5 shrink-0"></i>
            <div class="min-w-0">
                <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">
                    Tujuan Pengiriman Terpilih
                </div>
                <div id="{{ $prefix }}-badge-text" class="font-bold text-neutral-900 dark:text-white text-[11px] sm:text-xs truncate">
                    {{ $destLabelVal }}
                </div>
            </div>
        </div>
        <button
            type="button"
            onclick="window.GasproDestPicker.clear('{{ $prefix }}')"
            class="text-[11px] font-bold text-[#C8102E] dark:text-red-400 hover:underline shrink-0 cursor-pointer"
        >
            Ganti Tujuan
        </button>
    </div>

    @if($helperText)
        <p class="text-[11px] text-neutral-500 dark:text-zinc-400 leading-relaxed">
            {{ $helperText }}
        </p>
    @endif
</div>

@pushOnce('scripts')
<script>
    window.GasproDestPicker = window.GasproDestPicker || {
        _timers: {},
        _results: {},

        escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        },

        el(prefix, suffix) {
            return document.getElementById(`${prefix}-${suffix}`);
        },

        onInput(prefix, value) {
            const keyword = value.trim();
            const hiddenId = this.el(prefix, 'id');
            const hiddenLabel = this.el(prefix, 'label');
            const clearBtn = this.el(prefix, 'clear');
            const dropdown = this.el(prefix, 'dropdown');
            const badge = this.el(prefix, 'badge');

            if (clearBtn) {
                clearBtn.classList.toggle('hidden', keyword.length === 0);
            }

            // Reset nilai terpilih jika user mengetik ulang kata kunci yang berbeda
            if (hiddenId && hiddenId.value && hiddenLabel && keyword !== hiddenLabel.value) {
                hiddenId.value = '';
                hiddenLabel.value = '';
                if (badge) badge.classList.add('hidden');
            }

            if (keyword.length < 2) {
                if (dropdown) {
                    dropdown.classList.add('hidden');
                    dropdown.innerHTML = '';
                }
                return;
            }

            clearTimeout(this._timers[prefix]);
            this._timers[prefix] = setTimeout(() => {
                this.search(prefix, keyword);
            }, 320);
        },

        onFocus(prefix) {
            const dropdown = this.el(prefix, 'dropdown');
            const hiddenId = this.el(prefix, 'id');
            if (dropdown && dropdown.innerHTML.trim() !== '' && (!hiddenId || !hiddenId.value)) {
                dropdown.classList.remove('hidden');
            }
        },

        search(prefix, keyword) {
            const dropdown = this.el(prefix, 'dropdown');
            if (!dropdown) return;

            dropdown.classList.remove('hidden');
            dropdown.innerHTML = `
                <div class="p-3.5 text-xs text-neutral-500 dark:text-zinc-400 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-spinner fa-spin text-[#C8102E]"></i>
                    <span>Mencari kecamatan / kota "${this.escapeHtml(keyword)}"...</span>
                </div>
            `;

            fetch(`{{ route('shipping.destinations') }}?q=${encodeURIComponent(keyword)}`, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(json => {
                const list = json.data || [];
                this._results[prefix] = list;

                if (!list.length) {
                    dropdown.innerHTML = `
                        <div class="p-3.5 text-xs text-neutral-500 dark:text-zinc-400 text-center">
                            Lokasi "<strong>${this.escapeHtml(keyword)}</strong>" tidak ditemukan. Coba ketik nama kecamatan, kota, atau kode pos 5 digit.
                        </div>
                    `;
                    return;
                }

                dropdown.innerHTML = list.map((item, idx) => `
                    <button
                        type="button"
                        onclick="window.GasproDestPicker.choose('${this.escapeHtml(prefix)}', ${idx})"
                        class="w-full text-left px-3.5 py-2.5 hover:bg-red-50 dark:hover:bg-red-950/40 transition flex items-start justify-between gap-2.5 cursor-pointer"
                    >
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-neutral-900 dark:text-white truncate">
                                ${this.escapeHtml(item.subdistrict_name ? item.subdistrict_name + ', ' : '')}${this.escapeHtml(item.district_name)}
                            </div>
                            <div class="text-[11px] text-neutral-500 dark:text-zinc-400 truncate mt-0.5">
                                ${this.escapeHtml(item.city_name)}, ${this.escapeHtml(item.province_name)}
                            </div>
                        </div>
                        ${item.zip_code ? `<span class="px-2 py-0.5 rounded bg-neutral-100 dark:bg-zinc-800 text-neutral-700 dark:text-zinc-300 font-mono text-[10px] font-bold shrink-0">${this.escapeHtml(item.zip_code)}</span>` : ''}
                    </button>
                `).join('');
            })
            .catch(() => {
                dropdown.innerHTML = `
                    <div class="p-3.5 text-xs text-red-600 dark:text-red-400 text-center">
                        Gagal memuat daftar wilayah pengiriman. Silakan periksa koneksi internet.
                    </div>
                `;
            });
        },

        choose(prefix, idx) {
            const list = this._results[prefix] || [];
            const item = list[idx];
            if (!item) return;

            const destId = String(item.id);
            const destLabel = item.label || [item.subdistrict_name, item.district_name, item.city_name, item.province_name, item.zip_code].filter(Boolean).join(', ');

            this.setSelection(prefix, destId, destLabel);
        },

        setSelection(prefix, destId, destLabel) {
            const hiddenId = this.el(prefix, 'id');
            const hiddenLabel = this.el(prefix, 'label');
            const search = this.el(prefix, 'search');
            const clearBtn = this.el(prefix, 'clear');
            const dropdown = this.el(prefix, 'dropdown');
            const badge = this.el(prefix, 'badge');
            const badgeText = this.el(prefix, 'badge-text');

            if (hiddenId) hiddenId.value = destId || '';
            if (hiddenLabel) hiddenLabel.value = destLabel || '';
            if (search) search.value = destLabel || '';

            const hasVal = Boolean(destId && destLabel);
            if (clearBtn) clearBtn.classList.toggle('hidden', !hasVal);
            if (dropdown) dropdown.classList.add('hidden');
            if (badgeText) badgeText.textContent = destLabel || '';
            if (badge) badge.classList.toggle('hidden', !hasVal);
        },

        clear(prefix) {
            this.setSelection(prefix, '', '');
            const search = this.el(prefix, 'search');
            if (search) search.focus();
        }
    };

    document.addEventListener('click', function(e) {
        document.querySelectorAll('[data-dest-prefix]').forEach(wrapper => {
            const prefix = wrapper.getAttribute('data-dest-prefix');
            const dropdown = document.getElementById(`${prefix}-dropdown`);
            if (dropdown && !wrapper.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    });
</script>
@endPushOnce
