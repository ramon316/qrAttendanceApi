<div>
    @if ($registro)
        {{-- COMPROBANTE DE REGISTRO Y FOLIO PARA EL SORTEO --}}
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl rounded-xl border border-gray-200 dark:border-gray-700">
            <!-- Encabezado verde de éxito -->
            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-6 text-white">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-ticket text-2xl"></i>
                        </span>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-emerald-100 font-semibold">
                                Registro Confirmado — Sorteo Jubilados y Pensionados
                            </p>
                            <h2 class="text-2xl font-bold">
                                ¡Ya estás participando!
                            </h2>
                        </div>
                    </div>

                    <!-- Tarjeta destacada del Folio -->
                    <div class="bg-white text-emerald-800 rounded-xl px-5 py-3 text-center shadow-md shrink-0">
                        <span class="block text-[11px] uppercase tracking-widest font-semibold text-emerald-600">
                            Folio del Sorteo
                        </span>
                        <span class="block text-2xl text-black sm:text-3xl font-extrabold tracking-wider font-mono">
                            {{ $registro->folio }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-6">
                @if (session()->has('message'))
                    <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        <span>{{ session('message') }}</span>
                    </div>
                @endif

                <div class="p-4 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 rounded-lg text-sm text-blue-800 dark:text-blue-200 flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info mt-0.5 shrink-0"></i>
                    <p>
                        Guarda o toma captura de pantalla de tu folio <strong class="font-mono">{{ $registro->folio }}</strong>; es tu número oficial para participar en el sorteo.
                    </p>
                </div>

                <!-- Resumen de datos registrados -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-3.5 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                        <span class="block text-xs text-gray-500 dark:text-gray-400">Participante</span>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $registro->participante_nombre }}</span>
                    </div>

                    <div class="p-3.5 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                        <span class="block text-xs text-gray-500 dark:text-gray-400">Matrícula</span>
                        <span class="font-semibold font-mono text-indigo-700 dark:text-indigo-300">{{ $registro->participante_matricula }}</span>
                    </div>

                    <div class="p-3.5 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                        <span class="block text-xs text-gray-500 dark:text-gray-400">CURP</span>
                        <span class="font-semibold font-mono text-gray-900 dark:text-white">{{ $registro->curp }}</span>
                    </div>

                    <div class="p-3.5 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                        <span class="block text-xs text-gray-500 dark:text-gray-400">Edad / Género</span>
                        <span class="font-semibold text-gray-900 dark:text-white">
                            {{ $registro->edad }} años — {{ $registro->genero?->nombre ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="p-3.5 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                        <span class="block text-xs text-gray-500 dark:text-gray-400">Adscripción</span>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $registro->adscripcion?->nombre ?? 'N/A' }}</span>
                    </div>

                    <div class="p-3.5 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                        <span class="block text-xs text-gray-500 dark:text-gray-400">Categoría</span>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $registro->categoria?->nombre ?? 'N/A' }}</span>
                    </div>

                    <div class="p-3.5 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                        <span class="block text-xs text-gray-500 dark:text-gray-400">Turno</span>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $registro->turno?->nombre ?? 'N/A' }}</span>
                    </div>

                    @if ($registro->telefono || $registro->participante_correo !== 'N/A')
                        <div class="p-3.5 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                            <span class="block text-xs text-gray-500 dark:text-gray-400">Contacto</span>
                            <span class="font-semibold text-gray-900 dark:text-white break-all">
                                {{ collect([$registro->telefono, $registro->participante_correo !== 'N/A' ? $registro->participante_correo : null])->filter()->implode(' • ') }}
                            </span>
                        </div>
                    @endif

                    <div class="sm:col-span-2 p-3.5 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <i class="fa-solid fa-file-pdf text-red-600 text-xl shrink-0"></i>
                            <div class="min-w-0">
                                <span class="block text-xs text-gray-500 dark:text-gray-400">Tarjetón de Pago Adjunto</span>
                                <span class="block font-semibold text-gray-900 dark:text-white truncate">
                                    Recibido correctamente
                                    @if ($registro->tarjeton_pago_size)
                                        <span class="text-xs font-normal text-gray-500">
                                            ({{ number_format($registro->tarjeton_pago_size / 1024, 1) }} KB)
                                        </span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        @if (auth()->check() && (auth()->id() === $registro->user_id || auth()->user()->isAdmin()))
                            <a
                                href="{{ route('user.events.sorteo-jubilados.tarjeton', $registro) }}"
                                target="_blank"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-medium text-blue-700 bg-blue-100 hover:bg-blue-200 rounded-lg transition shrink-0"
                            >
                                <i class="fa-solid fa-eye"></i>
                                Ver PDF
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-emerald-700 bg-emerald-100 rounded-lg shrink-0">
                                <i class="fa-solid fa-lock"></i>
                                Resguardado de forma segura
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Pie con fecha, imprimir y opción de otro registro en modo público -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <span class="text-xs text-gray-500 dark:text-gray-400">
                        Registrado el {{ $registro->created_at?->format('d/m/Y H:i') }}
                    </span>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($isPublic && !auth()->check())
                            <button
                                type="button"
                                wire:click="nuevoRegistroPublico"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-lg transition"
                            >
                                <i class="fa-solid fa-arrow-left"></i>
                                Volver al inicio
                            </button>
                        @endif

                        <button
                            type="button"
                            onclick="window.print()"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 rounded-lg transition"
                        >
                            <i class="fa-solid fa-print"></i>
                            Imprimir comprobante
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @elseif (!$registroAbierto)
        {{-- AVISO DE REGISTRO CERRADO + CONSULTA DE FOLIO PARA YA REGISTRADOS --}}
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="bg-gradient-to-r from-amber-500 to-orange-600 px-6 py-6 text-white">
                <div class="flex items-center gap-4">
                    <span class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-lock text-2xl"></i>
                    </span>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-amber-100 font-semibold">
                            Sorteo de Jubilados y Pensionados
                        </p>
                        <h2 class="text-2xl font-bold">
                            Registro Cerrado
                        </h2>
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-6">
                <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg text-sm text-amber-900 dark:text-amber-200 flex items-start gap-3">
                    <i class="fa-solid fa-circle-info text-amber-600 mt-0.5 text-lg shrink-0"></i>
                    <div>
                        <p class="font-semibold mb-1">
                            El periodo de registro para este sorteo ha concluido.
                        </p>
                        <p>
                            Ya no se aceptan nuevas inscripciones. Agradecemos mucho el interés y la participación de todos nuestros compañeros jubilados y pensionados.
                        </p>
                    </div>
                </div>

                @if ($isPublic)
                    <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h3 class="text-base font-bold text-gray-900 dark:text-white mb-1 flex items-center gap-2">
                            <i class="fa-solid fa-ticket text-blue-600"></i>
                            ¿Ya te habías registrado? Consulta tu Folio
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">
                            Si completaste tu registro antes del cierre, ingresa tu matrícula y CURP para consultar e imprimir tu comprobante.
                        </p>

                        <form wire:submit.prevent="consultarMiFolio" class="space-y-4">
                            @if ($consultaError)
                                <div class="p-4 bg-red-50 border border-red-300 text-red-700 rounded-lg text-sm flex items-start gap-2.5">
                                    <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0"></i>
                                    <span>{{ $consultaError }}</span>
                                </div>
                            @endif

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="consultaMatriculaClosed" class="block mb-1.5 text-sm font-medium text-gray-900 dark:text-white">
                                        Matrícula <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                                            <i class="fa-solid fa-id-badge text-sm"></i>
                                        </span>
                                        <input
                                            type="text"
                                            id="consultaMatriculaClosed"
                                            wire:model="consultaMatricula"
                                            autocomplete="off"
                                            placeholder="Ej. 98123456"
                                            style="padding-left: 2.75rem;"
                                            class="font-mono bg-gray-50 border @error('consultaMatricula') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-11 pr-3 py-2.5 dark:bg-gray-700 dark:placeholder-gray-400 dark:text-white"
                                        />
                                    </div>
                                    @error('consultaMatricula')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="consultaCurpClosed" class="block mb-1.5 text-sm font-medium text-gray-900 dark:text-white">
                                        CURP <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                                            <i class="fa-solid fa-id-card text-sm"></i>
                                        </span>
                                        <input
                                            type="text"
                                            id="consultaCurpClosed"
                                            wire:model="consultaCurp"
                                            maxlength="18"
                                            autocomplete="off"
                                            placeholder="18 caracteres"
                                            style="padding-left: 2.75rem;"
                                            class="uppercase font-mono bg-gray-50 border @error('consultaCurp') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-11 pr-3 py-2.5 dark:bg-gray-700 dark:placeholder-gray-400 dark:text-white"
                                        />
                                    </div>
                                    @error('consultaCurp')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button
                                    type="submit"
                                    style="background-color: #1d4ed8; color: white;"
                                    class="hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2.5 inline-flex items-center gap-2"
                                >
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <span>Consultar mi Folio</span>
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    @else
        {{-- FORMULARIO DE REGISTRO AL SORTEO (CON PESTAÑA DE CONSULTA DE FOLIO EN MODO PÚBLICO) --}}
        <div class="bg-white dark:bg-gray-800 overflow-visible shadow-xl rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <!-- Header -->
                <div class="mb-6 pb-4 border-b border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="w-11 h-11 inline-flex items-center justify-center rounded-xl bg-blue-100 text-blue-600 dark:bg-blue-900/40 dark:text-blue-400 shrink-0">
                            <i class="fa-solid fa-ticket text-xl"></i>
                        </span>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">
                                Registro — Sorteo de Jubilados y Pensionados
                            </h2>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-0.5">
                                {{ $modoConsulta ? 'Ingresa tu matrícula y CURP para consultar tu folio asignado.' : 'Completa tus datos y adjunta tu tarjetón de pago en PDF para obtener tu folio de participación.' }}
                            </p>
                        </div>
                    </div>

                    @if ($isPublic)
                        <div class="inline-flex rounded-lg bg-gray-100 dark:bg-gray-700 p-1 shrink-0 self-start sm:self-center">
                            <button
                                type="button"
                                wire:click="toggleModoConsulta(false)"
                                class="px-3.5 py-1.5 text-xs font-semibold rounded-md transition {{ !$modoConsulta ? 'bg-white text-blue-700 shadow-sm dark:bg-gray-800 dark:text-blue-300' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900' }}"
                            >
                                <i class="fa-solid fa-user-plus mr-1"></i>Nuevo Registro
                            </button>
                            <button
                                type="button"
                                wire:click="toggleModoConsulta(true)"
                                class="px-3.5 py-1.5 text-xs font-semibold rounded-md transition {{ $modoConsulta ? 'bg-white text-blue-700 shadow-sm dark:bg-gray-800 dark:text-blue-300' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900' }}"
                            >
                                <i class="fa-solid fa-magnifying-glass mr-1"></i>Consultar mi Folio
                            </button>
                        </div>
                    @endif
                </div>

                @if ($modoConsulta)
                    {{-- PANEL PÚBLICO: CONSULTAR MI FOLIO POR MATRÍCULA + CURP --}}
                    <form wire:submit.prevent="consultarMiFolio" class="space-y-5">
                        @if ($consultaError)
                            <div class="p-4 bg-red-50 border border-red-300 text-red-700 rounded-lg text-sm flex items-start gap-2.5">
                                <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0"></i>
                                <span>{{ $consultaError }}</span>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="consultaMatricula" class="block mb-1.5 text-sm font-medium text-gray-900 dark:text-white">
                                    Matrícula <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                                        <i class="fa-solid fa-id-badge text-sm"></i>
                                    </span>
                                    <input
                                        type="text"
                                        id="consultaMatricula"
                                        wire:model="consultaMatricula"
                                        autocomplete="off"
                                        placeholder="Ej. 98123456"
                                        style="padding-left: 2.75rem;"
                                        class="font-mono bg-gray-50 border @error('consultaMatricula') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-11 pr-3 py-2.5 dark:bg-gray-700 dark:placeholder-gray-400 dark:text-white"
                                    />
                                </div>
                                @error('consultaMatricula')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="consultaCurp" class="block mb-1.5 text-sm font-medium text-gray-900 dark:text-white">
                                    CURP <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                                        <i class="fa-solid fa-id-card text-sm"></i>
                                    </span>
                                    <input
                                        type="text"
                                        id="consultaCurp"
                                        wire:model="consultaCurp"
                                        maxlength="18"
                                        autocomplete="off"
                                        placeholder="18 caracteres"
                                        style="padding-left: 2.75rem;"
                                        class="uppercase font-mono bg-gray-50 border @error('consultaCurp') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-11 pr-3 py-2.5 dark:bg-gray-700 dark:placeholder-gray-400 dark:text-white"
                                    />
                                </div>
                                @error('consultaCurp')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex justify-end pt-3 border-t border-gray-200 dark:border-gray-700">
                            <button
                                type="submit"
                                style="background-color: #1d4ed8; color: white;"
                                class="hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2.5 inline-flex items-center gap-2"
                            >
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <span>Buscar mi Folio</span>
                            </button>
                        </div>
                    </form>
                @else
                    <!-- Resumen de errores -->
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-300 text-red-700 rounded-lg dark:bg-red-900/30 dark:text-red-200 dark:border-red-700" role="alert">
                            <div class="flex items-start gap-2.5">
                                <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0"></i>
                                <div class="flex-1 text-sm">
                                    <p class="font-semibold mb-1">Por favor corrige los siguientes campos:</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form wire:submit.prevent="save" class="space-y-6">
                        <!-- Fila 0: Matrícula y Nombre Completo -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label for="matricula" class="block mb-1.5 text-sm font-medium text-gray-900 dark:text-white">
                                    Matrícula <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                                        <i class="fa-solid fa-id-badge text-sm"></i>
                                    </span>
                                    <input
                                        type="text"
                                        id="matricula"
                                        wire:model.live.debounce.400ms="matricula"
                                        maxlength="20"
                                        autocomplete="off"
                                        placeholder="Ej. 98123456"
                                        style="padding-left: 2.75rem;"
                                        class="font-mono bg-gray-50 border @error('matricula') border-red-500 focus:ring-red-500 focus:border-red-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600 @enderror text-gray-900 text-sm rounded-lg block w-full pl-11 pr-3 py-2.5 dark:bg-gray-700 dark:placeholder-gray-400 dark:text-white"
                                    />
                                </div>
                                @error('matricula')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                        <i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="nombre_completo" class="block mb-1.5 text-sm font-medium text-gray-900 dark:text-white">
                                    Nombre Completo <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                                        <i class="fa-solid fa-user text-sm"></i>
                                    </span>
                                    <input
                                        type="text"
                                        id="nombre_completo"
                                        wire:model.blur="nombre_completo"
                                        maxlength="180"
                                        placeholder="Ej. Juan Pérez López"
                                        style="padding-left: 2.75rem;"
                                        class="bg-gray-50 border @error('nombre_completo') border-red-500 focus:ring-red-500 focus:border-red-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600 @enderror text-gray-900 text-sm rounded-lg block w-full pl-11 pr-3 py-2.5 dark:bg-gray-700 dark:placeholder-gray-400 dark:text-white"
                                    />
                                </div>
                                @error('nombre_completo')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                        <i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Fila 0.5: Teléfono y Correo (opcionales) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="telefono" class="block mb-1.5 text-sm font-medium text-gray-900 dark:text-white">
                                    Teléfono <span class="text-xs font-normal text-gray-400">(Opcional)</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                                        <i class="fa-solid fa-phone text-sm"></i>
                                    </span>
                                    <input
                                        type="tel"
                                        id="telefono"
                                        wire:model.blur="telefono"
                                        maxlength="20"
                                        placeholder="Ej. 6141234567"
                                        style="padding-left: 2.75rem;"
                                        class="bg-gray-50 border @error('telefono') border-red-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600 @enderror text-gray-900 text-sm rounded-lg block w-full pl-11 pr-3 py-2.5 dark:bg-gray-700 dark:placeholder-gray-400 dark:text-white"
                                    />
                                </div>
                                @error('telefono')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="correo" class="block mb-1.5 text-sm font-medium text-gray-900 dark:text-white">
                                    Correo Electrónico <span class="text-xs font-normal text-gray-400">(Opcional)</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                                        <i class="fa-solid fa-envelope text-sm"></i>
                                    </span>
                                    <input
                                        type="email"
                                        id="correo"
                                        wire:model.blur="correo"
                                        maxlength="150"
                                        placeholder="Ej. correo@ejemplo.com"
                                        style="padding-left: 2.75rem;"
                                        class="bg-gray-50 border @error('correo') border-red-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600 @enderror text-gray-900 text-sm rounded-lg block w-full pl-11 pr-3 py-2.5 dark:bg-gray-700 dark:placeholder-gray-400 dark:text-white"
                                    />
                                </div>
                                @error('correo')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Fila 1: CURP y Edad -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div class="md:col-span-2">
                                <label for="curp" class="block mb-1.5 text-sm font-medium text-gray-900 dark:text-white">
                                    CURP <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                                        <i class="fa-solid fa-id-card text-sm"></i>
                                    </span>
                                    <input
                                        type="text"
                                        id="curp"
                                        wire:model.live.debounce.350ms="curp"
                                        maxlength="18"
                                        autocomplete="off"
                                        placeholder="Ej. ABCD600101HCHXYZ01"
                                        style="padding-left: 2.75rem;"
                                        class="uppercase font-mono bg-gray-50 border @error('curp') border-red-500 focus:ring-red-500 focus:border-red-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600 @enderror text-gray-900 text-sm rounded-lg block w-full pl-11 pr-3 py-2.5 dark:bg-gray-700 dark:placeholder-gray-400 dark:text-white"
                                    />
                                </div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    18 caracteres. Al completarla se sugiere automáticamente tu edad y género.
                                </p>
                                @error('curp')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                        <i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="edad" class="block mb-1.5 text-sm font-medium text-gray-900 dark:text-white">
                                    Edad <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center justify-center w-10 text-gray-400">
                                        <i class="fa-solid fa-cake-candles text-sm"></i>
                                    </span>
                                    <input
                                        type="number"
                                        id="edad"
                                        wire:model.blur="edad"
                                        min="18"
                                        max="110"
                                        placeholder="Ej. 62"
                                        style="padding-left: 2.75rem;"
                                        class="bg-gray-50 border @error('edad') border-red-500 focus:ring-red-500 focus:border-red-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600 @enderror text-gray-900 text-sm rounded-lg block w-full pl-11 pr-3 py-2.5 dark:bg-gray-700 dark:placeholder-gray-400 dark:text-white"
                                    />
                                </div>
                                @error('edad')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                        <i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Fila 2: Género y Turno (Selectores con búsqueda/filtro) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <x-searchable-select
                                label="Género"
                                name="genero_id"
                                :options="$generosOptions"
                                placeholder="Escribe para filtrar género..."
                                icon="fa-solid fa-venus-mars"
                                :required="true"
                            />

                            <x-searchable-select
                                label="Turno"
                                name="turno_id"
                                :options="$turnosOptions"
                                placeholder="Escribe para filtrar turno..."
                                icon="fa-solid fa-clock"
                                :required="true"
                            />
                        </div>

                        <!-- Fila 3: Adscripción y Categoría (Selectores con búsqueda/filtro) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <x-searchable-select
                                label="Adscripción"
                                name="adscripcion_id"
                                :options="$adscripcionesOptions"
                                placeholder="Escribe tu unidad o hospital..."
                                icon="fa-solid fa-hospital"
                                :required="true"
                            />

                            <x-searchable-select
                                label="Categoría"
                                name="categoria_id"
                                :options="$categoriasOptions"
                                placeholder="Escribe tu categoría..."
                                icon="fa-solid fa-briefcase-medical"
                                :required="true"
                            />
                        </div>

                        <!-- Fila 4: Tarjetón de Pago (PDF <= 200 KB con compresión automática en navegador) -->
                        <div
                            x-data="tarjetonPdfUploader($wire)"
                            class="pt-2"
                        >
                            <label for="tarjeton_input" class="block mb-1.5 text-sm font-medium text-gray-900 dark:text-white">
                                Tarjetón de Pago (PDF) <span class="text-red-500">*</span>
                            </label>

                            <div
                                class="border-2 border-dashed rounded-xl p-5 transition-colors {{ $errors->has('tarjeton') ? 'border-red-400 bg-red-50/40 dark:bg-red-900/10' : 'border-gray-300 hover:border-blue-400 bg-gray-50/70 dark:bg-gray-700/40 dark:border-gray-600' }}"
                            >
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-start gap-3">
                                        <span class="w-10 h-10 rounded-lg bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400 flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-file-pdf text-xl"></i>
                                        </span>
                                        <div class="text-sm">
                                            <p class="font-medium text-gray-900 dark:text-white">
                                                Adjunta tu último tarjetón de pago en formato PDF
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                                Límite: <strong>200 KB</strong>. Si tu PDF pesa más, el sistema intentará reducirlo automáticamente antes de subirlo.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="shrink-0">
                                        <input
                                            x-ref="fileInput"
                                            id="tarjeton_input"
                                            type="file"
                                            accept="application/pdf,.pdf"
                                            class="hidden"
                                            @change="handleFileChange($event)"
                                        />
                                        <button
                                            type="button"
                                            @click="$refs.fileInput.click()"
                                            :disabled="processing || uploading"
                                            class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-blue-700 bg-blue-100 hover:bg-blue-200 disabled:opacity-50 rounded-lg transition"
                                        >
                                            <i class="fa-solid fa-upload"></i>
                                            <span x-text="fileName ? 'Cambiar PDF' : 'Seleccionar PDF'"></span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Estado de compresión / subida -->
                                <div x-show="processing || uploading" x-cloak class="mt-4">
                                    <div class="flex items-center justify-between text-xs text-blue-700 dark:text-blue-300 mb-1">
                                        <span class="flex items-center gap-2">
                                            <i class="fa-solid fa-spinner fa-spin"></i>
                                            <span x-text="statusMessage"></span>
                                        </span>
                                        <span x-show="uploading" x-text="uploadProgress + '%'"></span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2 overflow-hidden">
                                        <div
                                            class="bg-blue-600 h-2 rounded-full transition-all duration-200"
                                            :style="'width: ' + (uploading ? uploadProgress : 65) + '%'"
                                        ></div>
                                    </div>
                                </div>

                                <!-- Archivo listo -->
                                <div
                                    x-show="!processing && !uploading && fileName && !clientError"
                                    x-cloak
                                    class="mt-4 p-3 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-700 rounded-lg flex items-center justify-between gap-3"
                                >
                                    <div class="flex items-center gap-2.5 min-w-0 text-sm">
                                        <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
                                        <div class="min-w-0">
                                            <p class="font-medium text-emerald-900 dark:text-emerald-100 truncate" x-text="fileName"></p>
                                            <p class="text-xs text-emerald-700 dark:text-emerald-300" x-text="sizeSummary"></p>
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        @click="clearFile()"
                                        class="text-xs font-medium text-red-600 hover:text-red-800 px-2 py-1 rounded shrink-0"
                                    >
                                        <i class="fa-solid fa-trash-can mr-1"></i>Quitar
                                    </button>
                                </div>

                                <!-- Error en cliente -->
                                <div
                                    x-show="clientError"
                                    x-cloak
                                    class="mt-3 p-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-lg text-xs text-red-700 dark:text-red-300 flex items-start gap-2"
                                >
                                    <i class="fa-solid fa-triangle-exclamation mt-0.5 shrink-0"></i>
                                    <span x-text="clientError"></span>
                                </div>
                            </div>

                            @error('tarjeton')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">
                                    <i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Botón de envío -->
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                <i class="fa-solid fa-shield-halved mr-1 text-blue-600"></i>
                                Al registrarte se generará tu folio consecutivo único para el sorteo.
                            </p>

                            <button
                                type="submit"
                                style="background-color: #1d4ed8; color: white;"
                                class="hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-3 text-center inline-flex items-center justify-center min-w-[220px] disabled:opacity-60"
                                wire:loading.attr="disabled"
                                wire:target="save,tarjeton"
                            >
                                <span wire:loading.remove wire:target="save" class="flex items-center gap-2">
                                    <i class="fa-solid fa-ticket"></i>
                                    <span>Generar mi Registro y Folio</span>
                                </span>
                                <span wire:loading wire:target="save" class="flex items-center gap-2">
                                    <i class="fa-solid fa-spinner fa-spin"></i>
                                    <span>Registrando...</span>
                                </span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>

@once
<script>
    function loadExternalScript(src) {
        return new Promise((resolve, reject) => {
            const existing = document.querySelector(`script[src="${src}"]`);
            if (existing) {
                if (existing.dataset.loaded === 'true') return resolve();
                existing.addEventListener('load', resolve);
                existing.addEventListener('error', reject);
                return;
            }
            const script = document.createElement('script');
            script.src = src;
            script.async = true;
            script.onload = () => {
                script.dataset.loaded = 'true';
                resolve();
            };
            script.onerror = reject;
            document.head.appendChild(script);
        });
    }

    function tarjetonPdfUploader($wire) {
        const MAX_BYTES = 200 * 1024; // 200 KB
        const MAX_RAW_BYTES = 10 * 1024 * 1024; // 10 MB entrada máxima para intentar comprimir

        return {
            processing: false,
            uploading: false,
            uploadProgress: 0,
            statusMessage: '',
            fileName: '',
            sizeSummary: '',
            clientError: '',

            formatKb(bytes) {
                if (bytes >= 1024 * 1024) {
                    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
                }
                return (bytes / 1024).toFixed(1) + ' KB';
            },

            clearFile() {
                this.fileName = '';
                this.sizeSummary = '';
                this.clientError = '';
                this.uploadProgress = 0;
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.value = '';
                }
                $wire.limpiarTarjeton();
            },

            async handleFileChange(event) {
                const file = event.target.files?.[0];
                if (!file) return;

                this.clientError = '';
                this.fileName = '';
                this.sizeSummary = '';

                const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
                if (!isPdf) {
                    this.clientError = 'Solo se permiten archivos en formato PDF (.pdf).';
                    this.$refs.fileInput.value = '';
                    return;
                }

                if (file.size > MAX_RAW_BYTES) {
                    this.clientError = `El archivo seleccionado es demasiado grande (${this.formatKb(file.size)}). El máximo procesable es 10 MB.`;
                    this.$refs.fileInput.value = '';
                    return;
                }

                let fileToUpload = file;
                let summary = `Tamaño: ${this.formatKb(file.size)} (dentro del límite de 200 KB)`;

                if (file.size > MAX_BYTES) {
                    this.processing = true;
                    this.statusMessage = `El PDF pesa ${this.formatKb(file.size)}. Reduciendo automáticamente a menos de 200 KB...`;

                    try {
                        const compressed = await this.compressPdfToLimit(file, MAX_BYTES);
                        if (!compressed || compressed.size > MAX_BYTES) {
                            this.processing = false;
                            const achieved = compressed ? this.formatKb(compressed.size) : this.formatKb(file.size);
                            this.clientError = `Tu PDF pesa ${this.formatKb(file.size)} y lo mínimo alcanzado fue ${achieved} (límite: 200 KB). Por favor adjunta solo la hoja de tu tarjetón de pago.`;
                            this.$refs.fileInput.value = '';
                            $wire.limpiarTarjeton();
                            return;
                        }

                        fileToUpload = compressed;
                        summary = `Optimizado automáticamente: ${this.formatKb(file.size)} → ${this.formatKb(compressed.size)}`;
                    } catch (err) {
                        console.error('Error al comprimir PDF en cliente:', err);
                        this.processing = false;
                        this.clientError = `No se pudo comprimir automáticamente el PDF (${this.formatKb(file.size)}). Reduce tu archivo a menos de 200 KB e inténtalo de nuevo.`;
                        this.$refs.fileInput.value = '';
                        $wire.limpiarTarjeton();
                        return;
                    } finally {
                        this.processing = false;
                    }
                }

                this.uploading = true;
                this.uploadProgress = 0;
                this.statusMessage = 'Subiendo tarjetón de pago...';

                $wire.upload(
                    'tarjeton',
                    fileToUpload,
                    () => {
                        this.uploading = false;
                        this.fileName = fileToUpload.name;
                        this.sizeSummary = summary;
                    },
                    () => {
                        this.uploading = false;
                        this.clientError = 'Ocurrió un error al subir el archivo. Intenta nuevamente.';
                        this.$refs.fileInput.value = '';
                    },
                    (evt) => {
                        this.uploadProgress = evt.detail?.progress ?? 0;
                    }
                );
            },

            async compressPdfToLimit(file, maxBytes) {
                await Promise.all([
                    loadExternalScript('https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js'),
                    loadExternalScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js'),
                ]);

                const pdfjsLib = window.pdfjsLib;
                const { jsPDF } = window.jspdf;

                pdfjsLib.GlobalWorkerOptions.workerSrc =
                    'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                const arrayBuffer = await file.arrayBuffer();
                const pdfDoc = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
                const totalPages = pdfDoc.numPages;

                const attempts = [
                    { scale: 1.25, quality: 0.72 },
                    { scale: 1.05, quality: 0.58 },
                    { scale: 0.90, quality: 0.45 },
                    { scale: 0.75, quality: 0.35 },
                    { scale: 0.65, quality: 0.28 },
                    { scale: 0.55, quality: 0.22 },
                ];

                let smallestBlob = null;

                for (const attempt of attempts) {
                    let outPdf = null;

                    for (let pageNum = 1; pageNum <= totalPages; pageNum++) {
                        const page = await pdfDoc.getPage(pageNum);
                        const viewport = page.getViewport({ scale: attempt.scale });

                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');
                        canvas.width = Math.floor(viewport.width);
                        canvas.height = Math.floor(viewport.height);

                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, canvas.width, canvas.height);

                        await page.render({ canvasContext: ctx, viewport }).promise;

                        const imgData = canvas.toDataURL('image/jpeg', attempt.quality);
                        const orientation = viewport.width > viewport.height ? 'l' : 'p';
                        const pageWidthPt = (viewport.width * 72) / (96 * attempt.scale);
                        const pageHeightPt = (viewport.height * 72) / (96 * attempt.scale);

                        if (pageNum === 1) {
                            outPdf = new jsPDF({
                                orientation,
                                unit: 'pt',
                                format: [pageWidthPt, pageHeightPt],
                                compress: true,
                            });
                        } else {
                            outPdf.addPage([pageWidthPt, pageHeightPt], orientation);
                        }

                        outPdf.addImage(imgData, 'JPEG', 0, 0, pageWidthPt, pageHeightPt, undefined, 'FAST');

                        canvas.width = 0;
                        canvas.height = 0;
                    }

                    const blob = outPdf.output('blob');
                    if (!smallestBlob || blob.size < smallestBlob.size) {
                        smallestBlob = blob;
                    }

                    if (blob.size <= maxBytes) {
                        return new File([blob], file.name, { type: 'application/pdf' });
                    }
                }

                return smallestBlob ? new File([smallestBlob], file.name, { type: 'application/pdf' }) : null;
            },
        };
    }
</script>
@endonce
