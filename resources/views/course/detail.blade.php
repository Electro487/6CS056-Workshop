<x-layouts.app title="Course Details">
    <h1 class="mb-4 text-2xl font-bold">Course Details</h1>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <dt class="text-sm text-gray-500">ID</dt>
                <dd class="font-semibold text-gray-900">{{ $course->id }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Name</dt>
                <dd class="font-semibold text-gray-900">{{ $course->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Description</dt>
                <dd class="font-semibold text-gray-900">{{ $course->description }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Duration</dt>
                <dd class="font-semibold text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Fee</dt>
                <dd class="font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Difficulty</dt>
                <dd class="font-semibold text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Active</dt>
                <dd class="font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
        </dl>
    </div>

    <div class="mt-6 flex flex-col gap-2 sm:flex-row">

    <a href="{{ route('courses.edit', $course) }}" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit Course</a>
    <a href="{{ route('courses.index') }}" class="inline-block rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 text-center">Back to Courses</a>
    </div>
</x-layouts.app>
