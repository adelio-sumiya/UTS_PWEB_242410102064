<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpus Mini - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/css/app.css')
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['NuberNext', 'sans-serif'] 
                    }
                }
            }
        }
    </script>

</head>
<body class="font-sans bg-gray-900 text-gray-100 antialiased flex flex-col min-h-screen">

    <x-navbar />

    <main class="grow container mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <x-footer />

</body>
</html>