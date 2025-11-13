@vite(['resources/css/app.css', 'resources/js/app.js'])

<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo / Brand -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="font-semibold text-lg">
                        {{ config('app.name', 'Laravel') }}
                    </a>
                </div>
                <!-- Left nav (optional) -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <a href="{{ route('barangs.index') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium">
                        Barang
                    </a>
                </div>
            </div>

            <!-- Right side: auth links -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                @guest
                    <a href="{{ route('login') }}" class="text-sm underline mr-4">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-sm underline">Daftar</a>
                    @endif
                @else
                    <div class="flex items-center space-x-4">
                        <a class="text-sm" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm underline">Logout</button>
                        </form>
                    </div>
                @endguest
            </div>

            <!-- Mobile menu button (optional, for small screens) -->
        </div>
    </div>
</nav>
