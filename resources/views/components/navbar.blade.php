<nav class="flex flex-col items-center justify-between gap-3 bg-gray-900 px-4 py-3 text-white md:flex-row md:px-6">
    <a href="{{ url('/') }}" class="text-xl font-bold">Training Institute</a>

    <div class="flex flex-wrap items-center justify-center gap-2">
        @auth
            <a href="{{ route('courses.index') }}"
               class="rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700 font-semibold' : '' }}">
                Courses
            </a>
            <a href="{{ route('students.index') }}"
               class="rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700 font-semibold' : '' }}">
                Students
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm hover:bg-gray-700">Log Out</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}"
               class="rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700 font-semibold' : '' }}">
                Register
            </a>
            <a href="{{ route('login') }}"
               class="rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700 font-semibold' : '' }}">
                Login
            </a>
        @endguest
    </div>
</nav>
