<nav class="bg-gray-800 shadow-lg">
    <div class="container mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <div class="flex-shrink-0">
                <a href="/dashboard?username={{ request('username') }}" class="text-2xl font-bold text-red-500">PerpusMini</a>
            </div>
            
            <div class="hidden sm:block sm:ml-6">
                <div class="flex space-x-4">
                    <a href="/dashboard?username={{ request('username') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">Dashboard</a>
                    <a href="/pengelolaan?username={{ request('username') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">Pengelolaan</a>
                    <a href="/profile?username={{ request('username') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">Profile</a>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                 <span class="text-gray-400 text-sm hidden sm:block">
                    Halo, <strong class="font-medium text-red-400">{{ request('username') ?? 'Tamu' }}</strong>
                 </span>
                 <a href="/login" class="text-gray-300 hover:bg-red-600 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors border border-gray-700 hover:border-red-600">
                    Logout
                 </a>
            </div>

        </div>
    </div>
</nav>
