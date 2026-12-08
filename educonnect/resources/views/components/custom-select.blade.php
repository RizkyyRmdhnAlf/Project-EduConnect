@props([
    'id',
    'name',
    'label',
    'options' => [],
    'selected' => '',
    'placeholder' => 'Pilih opsi',
])

@php
    $selectedValue = (string) ($selected ?? '');
    $selectedLabel = $placeholder;

    foreach ($options as $optionValue => $optionLabel) {
        if ((string) $optionValue === $selectedValue) {
            $selectedLabel = $optionLabel;
            break;
        }
    }
@endphp

<div class="relative" data-custom-select>
    <label for="{{ $id }}" class="mb-1.5 block text-xs font-semibold text-[#334155]">
        {{ $label }}
    </label>

    <input type="hidden" name="{{ $name }}" value="{{ $selectedValue }}" data-select-input>

    <button
        type="button"
        id="{{ $id }}"
        aria-haspopup="listbox"
        aria-expanded="false"
        aria-controls="{{ $id }}-listbox"
        data-select-trigger
        class="flex min-h-[44px] w-full items-center justify-between gap-2 rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-left text-sm font-medium text-[#123B5D] transition-colors duration-200 hover:border-[#0F766E] focus:border-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]/30"
    >
        <span class="truncate" data-select-label>{{ $selectedLabel }}</span>
        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-4 w-4 shrink-0 text-[#475569] transition-transform duration-200"
            data-select-chevron
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="m6 9 6 6 6-6" />
        </svg>
    </button>

    <ul
        id="{{ $id }}-listbox"
        role="listbox"
        aria-label="{{ $label }}"
        data-select-menu
        class="hidden absolute right-0 left-0 z-40 mt-1.5 max-h-60 overflow-y-auto rounded-2xl border border-[#E2E8F0] bg-white p-1.5 shadow-lg shadow-[#123B5D]/10"
    >
        @foreach ($options as $optionValue => $optionLabel)
            @php
                $isCurrent = (string) $optionValue === $selectedValue;
            @endphp
            <li role="presentation">
                <button
                    type="button"
                    role="option"
                    data-select-option
                    data-value="{{ $optionValue }}"
                    data-label="{{ $optionLabel }}"
                    aria-selected="{{ $isCurrent ? 'true' : 'false' }}"
                    @class([
                        'flex min-h-[40px] w-full items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-sm transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]',
                        'bg-[#EAF6F4] font-semibold text-[#0F766E]' => $isCurrent,
                        'font-medium text-[#334155] hover:bg-[#F8FAFC] hover:text-[#123B5D]' => ! $isCurrent,
                    ])
                >
                    <span class="truncate">{{ $optionLabel }}</span>
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        data-select-check
                        @class(['h-4 w-4 shrink-0 text-[#0F766E]', 'hidden' => ! $isCurrent])
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                </button>
            </li>
        @endforeach
    </ul>
</div>

@pushOnce('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selects = Array.from(document.querySelectorAll('[data-custom-select]'));

        function closeSelect(container, restoreFocus = false) {
            const trigger = container.querySelector('[data-select-trigger]');
            const menu = container.querySelector('[data-select-menu]');
            const chevron = container.querySelector('[data-select-chevron]');
            if (!trigger || !menu) return;

            menu.classList.add('hidden');
            trigger.setAttribute('aria-expanded', 'false');
            if (chevron) chevron.classList.remove('rotate-180');
            if (restoreFocus) trigger.focus();
        }

        function closeAll(except = null) {
            selects.forEach(function (container) {
                if (container !== except) closeSelect(container);
            });
        }

        selects.forEach(function (container) {
            const trigger = container.querySelector('[data-select-trigger]');
            const menu = container.querySelector('[data-select-menu]');
            const input = container.querySelector('[data-select-input]');
            const label = container.querySelector('[data-select-label]');
            const chevron = container.querySelector('[data-select-chevron]');
            const options = Array.from(container.querySelectorAll('[data-select-option]'));

            if (!trigger || !menu || !input || !label) return;

            function openMenu() {
                closeAll(container);
                menu.classList.remove('hidden');
                trigger.setAttribute('aria-expanded', 'true');
                if (chevron) chevron.classList.add('rotate-180');
            }

            trigger.addEventListener('click', function () {
                const isOpen = !menu.classList.contains('hidden');
                if (isOpen) {
                    closeSelect(container);
                } else {
                    openMenu();
                }
            });

            trigger.addEventListener('keydown', function (event) {
                if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
                    if (menu.classList.contains('hidden')) {
                        event.preventDefault();
                        openMenu();
                        const current = options.find((opt) => opt.getAttribute('aria-selected') === 'true') || options[0];
                        if (current) current.focus();
                    }
                }
            });

            options.forEach(function (option, index) {
                option.addEventListener('click', function () {
                    const nextValue = option.getAttribute('data-value') ?? '';
                    const nextLabel = option.getAttribute('data-label') ?? '';

                    input.value = nextValue;
                    label.textContent = nextLabel;

                    options.forEach(function (opt) {
                        const selected = opt === option;
                        opt.setAttribute('aria-selected', String(selected));
                        opt.classList.toggle('bg-[#EAF6F4]', selected);
                        opt.classList.toggle('font-semibold', selected);
                        opt.classList.toggle('text-[#0F766E]', selected);
                        opt.classList.toggle('font-medium', !selected);
                        opt.classList.toggle('text-[#334155]', !selected);
                        opt.classList.toggle('hover:bg-[#F8FAFC]', !selected);
                        opt.classList.toggle('hover:text-[#123B5D]', !selected);
                        const check = opt.querySelector('[data-select-check]');
                        if (check) check.classList.toggle('hidden', !selected);
                    });

                    closeSelect(container, true);
                });

                option.addEventListener('keydown', function (event) {
                    if (event.key === 'ArrowDown') {
                        event.preventDefault();
                        const next = options[(index + 1) % options.length];
                        if (next) next.focus();
                    } else if (event.key === 'ArrowUp') {
                        event.preventDefault();
                        const prev = options[(index - 1 + options.length) % options.length];
                        if (prev) prev.focus();
                    } else if (event.key === 'Escape') {
                        event.preventDefault();
                        closeSelect(container, true);
                    }
                });
            });
        });

        document.addEventListener('click', function (event) {
            selects.forEach(function (container) {
                if (!container.contains(event.target)) {
                    closeSelect(container);
                }
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                selects.forEach(function (container) {
                    const menu = container.querySelector('[data-select-menu]');
                    if (menu && !menu.classList.contains('hidden')) {
                        closeSelect(container, true);
                    }
                });
            }
        });
    });
</script>
@endPushOnce
