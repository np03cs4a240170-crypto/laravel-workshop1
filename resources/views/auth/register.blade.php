<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8 mt-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6 text-center">Register</h1>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <x-form-input label="Name" name="name" type="text" required autofocus />
            <x-form-input label="Email" name="email" type="email" required />
            <x-form-input label="Password" name="password" type="password" required />
            <x-form-input label="Confirm Password" name="password_confirmation" type="password" required />

            <button type="submit"
                    class="w-full mt-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md cursor-pointer transition">
                Register
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium hover:underline">
                Login
            </a>
        </p>
    </div>
</x-layouts.app>
