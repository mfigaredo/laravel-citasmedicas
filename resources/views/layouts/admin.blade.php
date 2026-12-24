@props([
    'title' => config('app.name', 'Laravel'),
    'breadcrumbs' => [],
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        {{-- Fontawesome --}}
        <script src="https://kit.fontawesome.com/78134ca23b.js" crossorigin="anonymous"></script>

        {{-- SweetAlert2 --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        {{-- Wireui --}}
        @wireUiScripts

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased bg-gray-50">
        
        @include('layouts.includes.admin.navigation')     
        @include('layouts.includes.admin.sidebar')     

        <div class="p-4 sm:ml-64">
            <div class="mt-14 flex items-center">
                @include('layouts.includes.admin.breadcrumb')
                @isset($action)
                    <div class="ml-auto">
                        {{$action}}
                    </div>
                @endisset
            </div>
            {{-- <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14"> --}}
                {{ $slot }}
            {{-- </div> --}}
        </div>


        @stack('modals')

        @livewireScripts

        <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>

        @if (session('swal'))
            <script>
                Swal.fire(@json(session('swal') ?? []));
            </script>
            
        @endif

        <script>
            forms = document.querySelectorAll('.delete-form')

            forms.forEach(form => {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();
                    Swal.fire({
                        title: "¿Estás seguro?",
                        text: "No podrás revertir esto!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "¡Sí, eliminar!",
                        cancelButtonText: "Cancelar",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Swal.fire({
                            //     title: "Deleted!",
                            //     text: "Your file has been deleted.",
                            //     icon: "success"
                            // }); 
                            form.submit();
                        }
                    });
                });
            });
        </script>
    </body>
</html>
