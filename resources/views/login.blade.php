<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpus Mini</title>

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
<body class="font-sans bg-gray-900 text-gray-100 antialiased">

    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="bg-gray-800 p-8 rounded-lg shadow-xl w-full max-w-md">
            
            <h2 class="text-3xl font-bold text-center text-white mb-2">
                Perpus Mini
            </h2>
            <p class="text-center text-gray-400 mb-6">Login Pustakawan</p>

            <form action="/login-handler" method="POST" class="space-y-6">
                @csrf 
                
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-300">Username</label>
                    <input 
                        type="text" 
                        name="username" 
                        id="username"
                        class="mt-1 block w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                        placeholder="Masukkan username..."
                        required
                    >
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        id="password"
                        class="mt-1 block w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                        placeholder="••••••••"
                        required
                    >
                </div>
                
                <div>
                    <button 
                        type="submit" 
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 focus:ring-offset-gray-900 transition-colors"
                    >
                        Login
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>

