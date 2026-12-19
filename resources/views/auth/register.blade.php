<x-layouts.app title="Register">
    <div class="mx-auto mt-4 w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
    <h1 class="mb-6 text-2xl font-bold">Register</h1>

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <x-form-input name="name" label="Name" required />
        <x-form-input name="email" label="Email" type="email" required />
        <x-form-input name="password" label="Password" type="password" required />
        <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

        <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Register</button>
        <a href="{{ route('login') }}" class="mt-4 block text-center text-sm text-blue-600 hover:underline">Already have an account? Login</a>
    </form>
    </div>
</x-layouts.app>
