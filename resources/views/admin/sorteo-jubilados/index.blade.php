<x-admin-layout
    title="Sorteo Jubilados y Pensionados"
    :breadcrumbs="[
        ['name' => 'Dashboard', 'href' => route('admin.dashboard')],
        ['name' => 'Sorteo Jubilados', 'href' => route('admin.sorteo-jubilados.index')],
    ]">

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @livewire('admin.sorteo-jubilados-manager')
        </div>
    </div>

</x-admin-layout>
