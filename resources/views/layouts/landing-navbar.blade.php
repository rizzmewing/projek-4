<nav class="bg-white shadow-lg">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex justify-between">
            <div class="flex space-x-7">
                <div>
                    <a href="/" class="flex items-center py-4 px-2">
                        <span class="font-semibold text-gray-500 text-lg">{{ config('app.name', 'Laravel') }}</span>
                    </a>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                @guest
                    <a href="/login" class="py-2 px-4 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition duration-300">
                        <i class="fas fa-sign-in-alt mr-2"></i>Admin Login
                    </a>
                @else
                    <a href="/admin/dashboard" class="py-2 px-4 bg-green-500 text-white rounded-lg hover:bg-green-600 transition duration-300">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </div>
</nav>