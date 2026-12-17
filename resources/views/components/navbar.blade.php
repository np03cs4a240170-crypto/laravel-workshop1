<nav class="bg-gray-900 text-white shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between py-3 gap-3">
            <a href="{{ route('courses.index') }}" class="text-xl font-bold tracking-tight hover:text-blue-400 transition">
                Training Institute
            </a>

            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                @auth
                    <a href="{{ route('courses.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Courses
                    </a>
                    <a href="{{ route('students.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Students
                    </a>
                    <span class="text-sm text-gray-400 px-2">
                        {{ auth()->user()->name }} ({{ auth()->user()->role }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-3 py-2 rounded-md text-sm font-medium bg-red-600 hover:bg-red-700 text-white cursor-pointer transition">
                            Log Out
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Register
                    </a>
                @endguest
            </div>
        </div>
    </div>
</nav>
