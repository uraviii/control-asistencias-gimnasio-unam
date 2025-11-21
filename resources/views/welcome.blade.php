<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UNAM - Registro de Asistencias</title>

    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    @livewireStyles

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-blue-200 text-gray-200 font-sans antialiased">

{{-- <body class="text-gray-200 font-sans antialiased bg-cover bg-center bg-no-repeat" 
      style="background-image: url('/img/fondo_gym2.gif');"> --}}





    @if (Route::has('login'))
        <div class="fixed top-4 right-6 z-10 text-white">
            <livewire:welcome.navigation />
        </div>
    @endif

    <main class="flex items-center justify-center min-h-screen px-4">
        
        <livewire:asistencias.asistencias-registro />

    </main>

    @livewireScripts

    <script>
        window.addEventListener('swal', event => {
            // 'detail[0]' o 'detail' para compatibilidad
            const detail = Array.isArray(event.detail) ? event.detail[0] : event.detail;

            Swal.fire({
                toast: true, // ¡La clave!
                position: 'top-end', // En la esquina superior derecha
                icon: detail.icon || 'info',
                title: detail.title || 'Notificación',
                text: detail.text || '',
                showConfirmButton: false,
                timer: 3500, // 3.5 segundos
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        });
    </script>
</body>
</html>