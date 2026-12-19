<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Courses</h1>
            <p class="text-sm text-gray-500">Manage the courses offered by the institute.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 text-center">Create Course</a>
    </div>

    <div class="mb-4">
        <label for="course-search" class="block text-sm font-medium text-gray-700">Search Courses</label>
            <input
            type="search" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            id="course-search"
            placeholder="Search by course name..."
            >
        </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
    <table class="w-full min-w-[600px]">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 whitespace-nowrap">ID</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 whitespace-nowrap">Name</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 whitespace-nowrap">Duration</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 whitespace-nowrap">Fee</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 whitespace-nowrap">Difficulty</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 whitespace-nowrap">Active</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 whitespace-nowrap">Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm whitespace-nowrap">{{ $course->id }}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">{{ $course->name }}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">{{ $course->duration }} weeks</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">{{ $course->difficulty }}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">
                        <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:underline mr-2">View</a>
                        <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-600 hover:underline mr-2">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-3 text-sm text-gray-500">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchController;

        async function searchCourses(search) {
            // Cancel the previous request so an old response cannot overwrite newer results
            searchController?.abort();
            searchController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: searchController.signal,
                });

                // Handle 4xx/5xx responses (e.g. 401, 419, 500)
                if (!response.ok) {
                    throw new Error(`Search failed with status ${response.status}`);
                }

                const courses = await response.json();

                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : '<tr><td colspan="7" class="px-4 py-3 text-sm text-gray-500">No courses found.</td></tr>';
            } catch (error) {
                // Aborted requests are expected when a newer search starts
                if (error.name === 'AbortError') {
                    return;
                }

                // Network failures, non-OK responses, and invalid JSON all land here
                console.error(error);
                courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-3 text-sm text-gray-500">Could not load courses. Please try again.</td></tr>';
            }
        }

        let searchTimeout;

        searchInput.addEventListener('input', function () {
            // Clear the previous timeout so only the last keystroke triggers a search
            clearTimeout(searchTimeout);

            // Wait 300ms after the user stops typing before searching
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrftoken"]')?.getAttribute('content');
            return `
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm whitespace-nowrap">${course.id}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">${course.name}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">${course.duration} weeks</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">${course.difficulty}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">
                        <a href="/courses/${course.id}" class="font-medium text-blue-600 hover:underline mr-2">View</a>
                        <a href="/courses/${course.id}/edit" class="font-medium text-blue-600 hover:underline mr-2">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md px-2 py-1 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
