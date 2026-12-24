<x-admin-layout 
    title="Dashboard | CodersFree" 
    :breadcrumbs="[
        [
            'name' => 'Dashboard',
            'href' => route('admin.dashboard'),
        ],
        [
            'name' => 'Pruebas',
        ],
    ]"
>
    <x-slot name="action">
        <x-button href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-users mr-2"></i> 
            Usuarios
        </x-button>
    </x-slot>
    Admin layout

    <x-wire-button>
        Pruebas
    </x-wire-button>
</x-admin-layout>