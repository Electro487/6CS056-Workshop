<x-layouts.app title="Login">
    <div class="mx-auto mt-4 w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
    <h1 class="mb-6 text-2xl font-bold">Login</h1>

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <x-form-input name="email" label="Email" type="email" required />
        <x-form-input name="password" label="Password" type="password" required />

        <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Login</button>
        <a href="{{ route('register') }}" class="mt-4 block text-center text-sm text-blue-600 hover:underline">Need an account? Register</a>
    </form>
    </div>
</x-layouts.app>
