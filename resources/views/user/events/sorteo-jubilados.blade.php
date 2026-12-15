<x-user-layout
    title="Sorteo Jubilados"
    :breadcrumbs="[
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Eventos', 'url' => '#'],
        ['name' => 'Sorteo Jubilados', 'url' => route('user.events.sorteo-jubilados')],
    ]">

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            @livewire('user.sorteo-jubilados-form')
        </div>
    </div>

</x-user-layout>
