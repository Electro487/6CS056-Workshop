<x-layouts.app title="Create Student">
    <div class="w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
    <h1 class="mb-6 text-2xl font-bold">Create Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <x-students.form :student="new \App\Models\Student()" />

        <div class="mt-6 flex flex-col gap-2 sm:flex-row">

        <button type="submit" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Create Student</button>
        <a href="{{ route('students.index') }}" class="inline-block rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 text-center">Cancel</a>
        </div>
    </form>
    </div>
</x-layouts.app>
