<div class="space-y-6">
    <!-- Encabezado y Botón Exportar a Excel -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2.5">
                <i class="fa-solid fa-ticket text-blue-600"></i>
                Sorteo de Jubilados y Pensionados
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Consulta individual por matrícula, visualización del tarjetón de pago PDF y exportación a Excel.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0" x-data="{ copied: false }">
            <button
                type="button"
                @click="navigator.clipboard.writeText('{{ route('public.sorteo-jubilados') }}'); copied = true; setTimeout(() => copied = false, 2500)"
                class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-blue-700 bg-blue-100 hover:bg-blue-200 rounded-lg shadow-sm transition"
                title="{{ route('public.sorteo-jubilados') }}"
            >
                <i class="fa-solid" :class="copied ? 'fa-check' : 'fa-link'"></i>
                <span x-text="copied ? '¡Enlace copiado!' : 'Copiar enlace público'"></span>
            </button>

            <a
                href="{{ route('admin.sorteo-jubilados.export') }}"
                style="background-color: #15803d; color: white;"
                class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg shadow-sm hover:bg-green-800 focus:ring-4 focus:ring-green-300 transition"
            >
                <i class="fa-solid fa-file-excel text-base"></i>
                <span>Exportar a Excel (.xlsx)</span>
            </a>
        </div>
    </div>

    <!-- Tarjetas de Resumen + Buscador Rápido por Matrícula -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Total Registrados -->
        <div class="lg:col-span-3 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 flex items-center gap-4">
            <span class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 dark:bg-blue-900/40 dark:text-blue-400 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-users text-xl"></i>
            </span>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Total Registrados
                </p>
                <p class="text-3xl font-extrabold text-gray-900 dark:text-white">
                    {{ $totalRegistros }}
                </p>
            </div>
        </div>

        <!-- Último Folio -->
        <div class="lg:col-span-3 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 flex items-center gap-4">
            <span class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-400 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-hashtag text-xl"></i>
            </span>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Último Folio
                </p>
                <p class="text-2xl font-extrabold font-mono text-emerald-700 dark:text-emerald-400">
                    {{ $ultimoFolio }}
                </p>
            </div>
        </div>

        <!-- Buscador por Matrícula -->
        <div class="lg:col-span-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <label for="matriculaSearch" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-2">
                <i class="fa-solid fa-magnifying-glass mr-1 text-blue-600"></i>
                Consultar Compañero por Matrícula (ver datos y tarjetón PDF)
            </label>

            <form wire:submit.prevent="buscarPorMatricula" class="flex flex-col sm:flex-row gap-2.5">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                        <i class="fa-solid fa-id-badge text-sm"></i>
                    </span>
                    <input
                        id="matriculaSearch"
                        type="text"
                        wire:model="matriculaSearch"
                        autocomplete="off"
                        placeholder="Teclea la matrícula del trabajador (ej. 98123456)..."
                        style="padding-left: 2.75rem;"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-11 pr-3 py-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                    />
                </div>

                <div class="flex gap-2 shrink-0">
                    <button
                        type="submit"
                        style="background-color: #1d4ed8; color: white;"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 transition"
                        wire:loading.attr="disabled"
                        wire:target="buscarPorMatricula"
                    >
                        <i class="fa-solid fa-search" wire:loading.remove wire:target="buscarPorMatricula"></i>
                        <i class="fa-solid fa-spinner fa-spin" wire:loading wire:target="buscarPorMatricula"></i>
                        <span>Buscar</span>
                    </button>

                    @if ($matriculaSearch !== '' || $matriculaFeedback !== null)
                        <button
                            type="button"
                            wire:click="limpiarBusquedaMatricula"
                            class="inline-flex items-center justify-center px-3 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 rounded-lg transition"
                            title="Limpiar búsqueda"
                        >
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    @endif
                </div>
            </form>

            @if ($matriculaFeedback)
                <div class="mt-3 p-3 rounded-lg text-xs flex items-start gap-2 {{ $matriculaFeedbackType === 'error' ? 'bg-red-50 text-red-700 border border-red-200 dark:bg-red-900/30 dark:text-red-300' : 'bg-amber-50 text-amber-800 border border-amber-200 dark:bg-amber-900/30 dark:text-amber-200' }}">
                    <i class="fa-solid {{ $matriculaFeedbackType === 'error' ? 'fa-circle-xmark' : 'fa-triangle-exclamation' }} mt-0.5 shrink-0"></i>
                    <span>{{ $matriculaFeedback }}</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Tabla Principal de Compañeros Registrados -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <!-- Barra de filtros de tabla -->
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50/70 dark:bg-gray-800/70">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                <div class="md:col-span-5 relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                        <i class="fa-solid fa-filter text-xs"></i>
                    </span>
                    <input
                        type="text"
                        wire:model.live.debounce.350ms="tableSearch"
                        placeholder="Filtrar tabla por nombre, matrícula, folio, CURP..."
                        style="padding-left: 2.75rem;"
                        class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-11 pr-3 py-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                    />
                </div>

                <div class="md:col-span-3">
                    <select
                        wire:model.live="filterAdscripcion"
                        class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full py-2 px-3 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    >
                        <option value="">Todas las adscripciones</option>
                        @foreach ($adscripciones as $ads)
                            <option value="{{ $ads->id }}">{{ $ads->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <select
                        wire:model.live="filterTurno"
                        class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full py-2 px-3 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    >
                        <option value="">Todos los turnos</option>
                        @foreach ($turnos as $turno)
                            <option value="{{ $turno->id }}">{{ $turno->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 flex items-center justify-end gap-2">
                    <select
                        wire:model.live="perPage"
                        class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 py-2 px-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    >
                        <option value="15">15 / pág</option>
                        <option value="30">30 / pág</option>
                        <option value="50">50 / pág</option>
                        <option value="100">100 / pág</option>
                    </select>

                    @if ($tableSearch !== '' || $filterAdscripcion !== '' || $filterTurno !== '')
                        <button
                            type="button"
                            wire:click="limpiarFiltrosTabla"
                            class="px-2.5 py-2 text-xs font-medium text-gray-600 bg-gray-200 hover:bg-gray-300 rounded-lg"
                            title="Limpiar filtros"
                        >
                            <i class="fa-solid fa-rotate-left"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tabla responsiva -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600 dark:text-gray-300">
                <thead class="text-xs uppercase bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">Folio</th>
                        <th class="px-4 py-3">Matrícula</th>
                        <th class="px-4 py-3">Compañero</th>
                        <th class="px-4 py-3">CURP</th>
                        <th class="px-4 py-3">Edad / Género</th>
                        <th class="px-4 py-3">Adscripción</th>
                        <th class="px-4 py-3">Categoría</th>
                        <th class="px-4 py-3">Turno</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($registros as $item)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold font-mono bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    {{ $item->folio }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-mono font-semibold text-indigo-700 dark:text-indigo-400">
                                {{ $item->participante_matricula }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900 dark:text-white flex items-center gap-1.5">
                                    <span>{{ $item->participante_nombre }}</span>
                                    @if (!$item->user_id)
                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300" title="Registrado directamente sin cuenta">
                                            Directo
                                        </span>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ collect([$item->telefono, $item->participante_correo !== 'N/A' ? $item->participante_correo : null])->filter()->implode(' • ') }}
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-mono text-xs text-gray-800 dark:text-gray-200">
                                {{ $item->curp }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="text-gray-900 dark:text-white font-medium">{{ $item->edad }} años</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $item->genero?->nombre ?? 'N/A' }}</div>
                            </td>
                            <td class="px-4 py-3 max-w-[200px]">
                                <span class="block truncate" title="{{ $item->adscripcion?->nombre }}">
                                    {{ $item->adscripcion?->nombre ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 max-w-[180px]">
                                <span class="block truncate" title="{{ $item->categoria?->nombre }}">
                                    {{ $item->categoria?->nombre ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 text-xs rounded-full bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                    {{ $item->turno?->nombre ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-500 dark:text-gray-400">
                                {{ $item->created_at?->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        wire:click="verDetalle({{ $item->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-100 hover:bg-blue-200 rounded-lg transition"
                                        title="Ver ficha completa y tarjetón PDF"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                        <span>Ver</span>
                                    </button>
                                    <a
                                        href="{{ route('admin.sorteo-jubilados.tarjeton', $item) }}"
                                        target="_blank"
                                        class="inline-flex items-center justify-center p-1.5 text-xs font-medium text-red-700 bg-red-100 hover:bg-red-200 rounded-lg transition"
                                        title="Abrir PDF en nueva pestaña"
                                    >
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-6 py-10 text-center text-gray-500 dark:text-gray-400">
                                <i class="fa-solid fa-folder-open text-3xl text-gray-300 mb-2 block"></i>
                                No se encontraron registros del Sorteo de Jubilados con los criterios actuales.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        @if ($registros->hasPages())
            <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
                {{ $registros->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL / PANTALLA DE DETALLE DEL TRABAJADOR + VISOR DE TARJETÓN PDF -->
    @if ($showDetailModal && $selectedRegistro)
        <div
            class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/70 backdrop-blur-sm flex items-center justify-center p-4"
            x-data
            @keydown.escape.window="$wire.cerrarDetalle()"
        >
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 w-full max-w-5xl max-h-[92vh] flex flex-col overflow-hidden">
                <!-- Encabezado Modal -->
                <div class="bg-gradient-to-r from-blue-700 to-indigo-700 px-6 py-4 text-white flex items-center justify-between gap-4 shrink-0">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user-check text-lg"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs uppercase tracking-wider text-blue-100 font-semibold">
                                Ficha del Participante — {{ $selectedRegistro->user_id ? 'Con Cuenta' : 'Registro Directo (Sin Cuenta)' }}
                            </p>
                            <h3 class="text-lg sm:text-xl font-bold truncate">
                                {{ $selectedRegistro->participante_nombre }}
                            </h3>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <span class="bg-white text-blue-800 font-mono font-extrabold text-sm sm:text-base px-3.5 py-1.5 rounded-lg shadow">
                            {{ $selectedRegistro->folio }}
                        </span>
                        <button
                            type="button"
                            wire:click="cerrarDetalle"
                            class="w-9 h-9 rounded-lg bg-white/15 hover:bg-white/25 flex items-center justify-center text-white transition"
                            title="Cerrar ventana"
                        >
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Contenido Modal (2 columnas en desktop: Datos a la izquierda, Visor PDF a la derecha) -->
                <div class="p-6 overflow-y-auto grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Columna Izquierda: Información del Compañero -->
                    <div class="lg:col-span-5 space-y-3 text-sm">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            Datos del Trabajador
                        </h4>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                <span class="block text-xs text-gray-500 dark:text-gray-400">Matrícula</span>
                                <span class="font-bold font-mono text-indigo-700 dark:text-indigo-300">
                                    {{ $selectedRegistro->participante_matricula }}
                                </span>
                            </div>

                            <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                <span class="block text-xs text-gray-500 dark:text-gray-400">Folio Sorteo</span>
                                <span class="font-bold font-mono text-emerald-700 dark:text-emerald-300">
                                    {{ $selectedRegistro->folio }}
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                <span class="block text-xs text-gray-500 dark:text-gray-400">Teléfono</span>
                                <span class="font-medium text-gray-900 dark:text-white">
                                    {{ $selectedRegistro->telefono ?: 'No proporcionado' }}
                                </span>
                            </div>

                            <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                <span class="block text-xs text-gray-500 dark:text-gray-400">Correo Electrónico</span>
                                <span class="font-medium text-gray-900 dark:text-white break-all">
                                    {{ $selectedRegistro->participante_correo }}
                                </span>
                            </div>
                        </div>

                        <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                            <span class="block text-xs text-gray-500 dark:text-gray-400">CURP</span>
                            <span class="font-bold font-mono text-gray-900 dark:text-white">
                                {{ $selectedRegistro->curp }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                <span class="block text-xs text-gray-500 dark:text-gray-400">Edad</span>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ $selectedRegistro->edad }} años</span>
                            </div>

                            <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                <span class="block text-xs text-gray-500 dark:text-gray-400">Género</span>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ $selectedRegistro->genero?->nombre ?? 'N/A' }}</span>
                            </div>
                        </div>

                        <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                            <span class="block text-xs text-gray-500 dark:text-gray-400">Adscripción</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $selectedRegistro->adscripcion?->nombre ?? 'N/A' }}</span>
                        </div>

                        <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                            <span class="block text-xs text-gray-500 dark:text-gray-400">Categoría</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $selectedRegistro->categoria?->nombre ?? 'N/A' }}</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                <span class="block text-xs text-gray-500 dark:text-gray-400">Turno</span>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ $selectedRegistro->turno?->nombre ?? 'N/A' }}</span>
                            </div>

                            <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                <span class="block text-xs text-gray-500 dark:text-gray-400">Fecha de Registro</span>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ $selectedRegistro->created_at?->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Columna Derecha: Visor Integrado del Tarjetón de Pago (PDF) -->
                    <div class="lg:col-span-7 flex flex-col">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Tarjetón de Pago Adjunto (PDF)
                                </h4>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $selectedRegistro->tarjeton_pago_nombre ?? 'tarjeton_pago.pdf' }}
                                    @if ($selectedRegistro->tarjeton_pago_size)
                                        ({{ number_format($selectedRegistro->tarjeton_pago_size / 1024, 1) }} KB)
                                    @endif
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a
                                    href="{{ route('admin.sorteo-jubilados.tarjeton', $selectedRegistro) }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-100 hover:bg-blue-200 rounded-lg transition"
                                >
                                    <i class="fa-solid fa-up-right-from-square"></i>
                                    Abrir en pestaña
                                </a>
                                <a
                                    href="{{ route('admin.sorteo-jubilados.tarjeton', ['sorteoJubilado' => $selectedRegistro, 'download' => 1]) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition"
                                >
                                    <i class="fa-solid fa-download"></i>
                                    Descargar PDF
                                </a>
                            </div>
                        </div>

                        <div class="flex-1 min-h-[420px] bg-gray-100 dark:bg-gray-900 rounded-xl border border-gray-300 dark:border-gray-600 overflow-hidden">
                            <iframe
                                src="{{ route('admin.sorteo-jubilados.tarjeton', $selectedRegistro) }}"
                                class="w-full h-full min-h-[420px]"
                                title="Visor de Tarjetón de Pago {{ $selectedRegistro->folio }}"
                            ></iframe>
                        </div>
                    </div>
                </div>

                <!-- Pie Modal -->
                <div class="px-6 py-3 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 flex justify-end shrink-0">
                    <button
                        type="button"
                        wire:click="cerrarDetalle"
                        class="px-5 py-2 text-sm font-medium text-gray-700 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 rounded-lg transition"
                    >
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
