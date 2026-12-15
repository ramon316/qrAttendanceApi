@props([
    'label',
    'name',
    'options' => [],
    'placeholder' => 'Escribe para buscar o selecciona...',
    'required' => false,
    'icon' => null,
])

@php
    $hasError = $errors->has($name);
@endphp

<div
    x-data="{
        open: false,
        search: '',
        highlighted: 0,
        selectedValue: $wire.entangle('{{ $name }}').live,
        options: @js($options),

        normalize(str) {
            return String(str ?? '')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '');
        },

        get selectedLabel() {
            const found = this.options.find(opt => String(opt.id) === String(this.selectedValue));
            return found ? found.nombre : '';
        },

        get filteredOptions() {
            const term = this.normalize(this.search.trim());
            if (!term) return this.options;
            return this.options.filter(opt =>
                this.normalize(opt.nombre).includes(term) ||
                (opt.clave && this.normalize(opt.clave).includes(term))
            );
        },

        openDropdown() {
            this.open = true;
            this.highlighted = 0;
        },

        selectOption(opt) {
            this.selectedValue = opt.id;
            this.search = opt.nombre;
            this.open = false;
        },

        clearSelection() {
            this.selectedValue = '';
            this.search = '';
            this.open = true;
            this.$nextTick(() => this.$refs.input?.focus());
        },

        handleBlur() {
            this.open = false;
            this.search = this.selectedLabel;
        },

        moveDown() {
            if (!this.open) { this.openDropdown(); return; }
            if (this.filteredOptions.length === 0) return;
            this.highlighted = (this.highlighted + 1) % this.filteredOptions.length;
        },

        moveUp() {
            if (!this.open) { this.openDropdown(); return; }
            if (this.filteredOptions.length === 0) return;
            this.highlighted = (this.highlighted - 1 + this.filteredOptions.length) % this.filteredOptions.length;
        },

        selectHighlighted() {
            if (this.open && this.filteredOptions[this.highlighted]) {
                this.selectOption(this.filteredOptions[this.highlighted]);
            }
        },

        init() {
            this.search = this.selectedLabel;
            this.$watch('selectedValue', () => {
                if (!this.open) {
                    this.search = this.selectedLabel;
                }
            });
        }
    }"
    @click.outside="handleBlur()"
    class="relative"
>
    <label for="{{ $name }}_search" class="block mb-1.5 text-sm font-medium text-gray-900 dark:text-white">
        {{ $label }}
        @if ($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    <div class="relative">
        @if ($icon)
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                <i class="{{ $icon }} text-sm"></i>
            </span>
        @endif

        <input
            x-ref="input"
            id="{{ $name }}_search"
            type="text"
            autocomplete="off"
            x-model="search"
            @focus="openDropdown(); if (selectedLabel && search === selectedLabel) { search = ''; }"
            @input="open = true; highlighted = 0; if (search.trim() === '') { selectedValue = ''; }"
            @keydown.arrow-down.prevent="moveDown()"
            @keydown.arrow-up.prevent="moveUp()"
            @keydown.enter.prevent="selectHighlighted()"
            @keydown.escape.prevent="handleBlur()"
            placeholder="{{ $placeholder }}"
            style="{{ $icon ? 'padding-left: 2.75rem; padding-right: 3.5rem;' : 'padding-left: 0.75rem; padding-right: 3.5rem;' }}"
            class="bg-gray-50 border {{ $hasError ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600' }} text-gray-900 text-sm rounded-lg block w-full {{ $icon ? 'pl-11' : 'pl-3' }} pr-14 py-2.5 dark:bg-gray-700 dark:placeholder-gray-400 dark:text-white"
        />

        <div class="absolute inset-y-0 right-0 flex items-center pr-2 gap-1">
            <button
                type="button"
                x-show="selectedValue !== '' && selectedValue !== null"
                x-cloak
                @click="clearSelection()"
                title="Limpiar selección"
                class="p-1 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 focus:outline-none"
            >
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
            <button
                type="button"
                @click="open ? handleBlur() : (openDropdown(), $refs.input.focus())"
                tabindex="-1"
                class="p-1 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 focus:outline-none"
            >
                <i class="fa-solid fa-chevron-down text-xs transition-transform duration-150" :class="open ? 'rotate-180' : ''"></i>
            </button>
        </div>
    </div>

    <!-- Lista desplegable filtrable -->
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute z-30 mt-1 w-full bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg shadow-lg max-h-60 overflow-y-auto"
    >
        <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">
            <template x-for="(opt, index) in filteredOptions" :key="opt.id">
                <li>
                    <button
                        type="button"
                        @mousedown.prevent="selectOption(opt)"
                        @mouseenter="highlighted = index"
                        class="w-full text-left px-3 py-2 flex items-center justify-between gap-2 transition-colors"
                        :class="{
                            'bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-200': highlighted === index,
                            'font-semibold': String(opt.id) === String(selectedValue)
                        }"
                    >
                        <span x-text="opt.nombre" class="truncate"></span>
                        <i
                            x-show="String(opt.id) === String(selectedValue)"
                            class="fa-solid fa-check text-blue-600 dark:text-blue-400 text-xs shrink-0"
                        ></i>
                    </button>
                </li>
            </template>

            <li x-show="filteredOptions.length === 0" class="px-3 py-3 text-center text-gray-500 dark:text-gray-400 text-xs">
                No se encontraron coincidencias para "<span x-text="search" class="font-medium"></span>".
            </li>
        </ul>
    </div>

    @error($name)
        <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">
            <i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}
        </p>
    @enderror
</div>
