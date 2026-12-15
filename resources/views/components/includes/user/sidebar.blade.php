@php
$authUser = auth()->user();
$tieneRegistroSorteo = $authUser && \App\Models\SorteoJubilado::where('user_id', $authUser->id)
    ->when(!empty($authUser->employee_id), fn ($q) => $q->orWhere('matricula', $authUser->employee_id))
    ->exists();
$mostrarSorteoEnSidebar = config('services.sorteo_jubilados.abierto') || $tieneRegistroSorteo;

$links = [
    [
    'name' => 'Dashboard',
    'icon' => 'fa-solid fa-gauge',
    'href' => route('dashboard'),
    'active' => request()->routeIs('dashboard'),
    ],
    [
    'name' => 'Registrar Asistencia',
    'icon' => 'fa-solid fa-qrcode',
    'href' => route('user.scan-attendance'),
    'active' => request()->routeIs('user.scan-attendance'),
    ],
    [
    'name' => 'Mis Asistencias',
    'icon' => 'fa-solid fa-calendar-check',
    'href' => route('user.my-attendances'),
    'active' => request()->routeIs('user.my-attendances'),
    ],
    [
    'name' => 'Eventos',
    'icon' => 'fa-solid fa-calendar-days',
    'href' => '#',
    'active' => request()->routeIs('user.events.*'),
        'submenu' => array_values(array_filter([
            $mostrarSorteoEnSidebar ? [
                'name' => 'Sorteo Jubilados',
                'icon' => 'fa-solid fa-ticket',
                'href' => route('user.events.sorteo-jubilados'),
                'active' => request()->routeIs('user.events.sorteo-jubilados'),
            ] : null,
            /* [
            'name' => 'Posada 2025',
            'icon' => 'fa-solid fa-circle',
            'href' => route('user.events.posada-2025'),
            'active' => request()->routeIs('user.events.posada-2025'),
            ], */
        ])),
    ],
    /* [
    'header' => 'Administrar página',
    ],
    [
    'name' => 'Dashboard',
    'icon' => 'fa-solid fa-gauge',
    'href' => route('admin.dashboard'),
    'active' => request()->routeIs('admin.dashboard'),
        'submenu' => [
            [
            'name' => 'Submenu 1',
            'icon' => 'fa-solid fa-circle',
            'href' => '#',
            'active' => false,
            ],
            [
            'name' => 'Submenu 2',
            'icon' => 'fa-solid fa-circle',
            'href' => '#',
            'active' => false,
            ],
        ],
    ], */
]
@endphp
<aside id="logo-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white border-r border-gray-200 sm:translate-x-0 dark:bg-gray-800 dark:border-gray-700"
    aria-label="Sidebar">
    <div class="h-full px-3 pb-4 overflow-y-auto bg-white dark:bg-gray-800">
        <ul class="space-y-2 font-medium">
            @foreach ($links as $link )
            <li>
                @isset($link['header'])
                <div class="px-2 py-2 text-xs font-semibold text-gray-500 uppercase">
                    {{ $link['header'] }}
                </div>
                @else
                    @isset($link['submenu'])
                        @php
                            $dropdownId = 'dropdown-' . \Illuminate\Support\Str::slug($link['name']);
                        @endphp
                        <button type="button"
                            class="flex items-center w-full p-2 text-base text-gray-900 transition duration-75 rounded-lg group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700 {{ $link['active'] ? 'bg-gray-100 dark:bg-gray-700' : '' }}"
                            aria-controls="{{ $dropdownId }}" data-collapse-toggle="{{ $dropdownId }}">
                            <span class="w-6 h-6 inline-flex justify-center items-center text-gray-500">
                                <i class="{{ $link['icon'] }}"></i>
                            </span>
                            <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">{{ $link['name'] }}</span>
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m1 1 4 4 4-4" />
                            </svg>
                        </button>
                        <ul id="{{ $dropdownId }}" class="{{ $link['active'] ? '' : 'hidden' }} py-2 space-y-2">
                            @foreach ($link['submenu'] as $item)
                            <li>
                                <a href="{{ $item['href'] }}"
                                    class="flex items-center w-full p-2 text-gray-900 transition duration-75 rounded-lg pl-11 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700 {{ $item['active'] ? 'bg-gray-100 dark:bg-gray-700 font-semibold' : '' }}">
                                    @isset($item['icon'])
                                        <i class="{{ $item['icon'] }} w-4 me-2 text-gray-500"></i>
                                    @endisset
                                    {{ $item['name'] }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    @else
                    <a href="{{ $link['href'] }}"
                        class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group {{ $link['active'] ? 'bg-gray-100 dark:bg-gray-700' : '' }}">
                        <span class="w-6 h-6 inline-flex justify-center items-center text-gray-500">
                            <i class="{{ $link['icon'] }}"></i>
                        </span>
                        <span class="ms-3">{{ $link['name'] }}</span>
                    </a>
                    @endisset
                @endisset
            </li>
            @endforeach
        </ul>
    </div>
</aside>
