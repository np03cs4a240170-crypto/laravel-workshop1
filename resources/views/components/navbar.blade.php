<nav class="navbar">
    <div class="container navbar-content" style="display: flex; justify-content: space-between; align-items: center;">
        <a href="{{ url('/courses') }}" class="brand" style="font-size: 1.25rem; font-weight: bold;">Training Institute</a>

        <div class="nav-links" style="display: flex; align-items: center; gap: 20px;">
            @guest
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">Login</a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}">Courses</a>
                <a href="{{ route('students.index') }}">Students</a>
                <span style="color: #e2e8f0; margin-left: 10px;">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-sm" style="background: #ef4444; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>