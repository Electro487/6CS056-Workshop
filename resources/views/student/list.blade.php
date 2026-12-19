<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Students</h1>
            <p class="text-sm text-gray-500">Browse and manage enrolled students.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 text-center">Create Student</a>
    </div>

    <div class="mb-4">
        <label for="student-search" class="block text-sm font-medium text-gray-700">Search Students</label>
        <input
            type="search" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
    <table class="w-full min-w-[600px]">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 whitespace-nowrap">ID</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 whitespace-nowrap">Name</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 whitespace-nowrap">Email</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 whitespace-nowrap">Phone</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 whitespace-nowrap">Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>
    </div>

    <div id="student-pagination" class="mt-4 flex items-center justify-center gap-4">
        <button type="button" id="student-previous" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-sm text-gray-500">No students found.</td>
                    </tr>
                `;
            }

            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm whitespace-nowrap">${student.id}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap">
                            <a href="/students/${student.id}" class="font-medium text-blue-600 hover:underline mr-2">View</a>
                            <a href="/students/${student.id}/edit" class="font-medium text-blue-600 hover:underline mr-2">Edit</a>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page.
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page.
            nextButton.disabled = currentStudentPage >= lastStudentPage;

            // Display the current page.
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        async function loadStudents(page = 1) {
            // Cancel any request still in flight
            studentController?.abort();
            studentController = new AbortController();

            const params = new URLSearchParams({
                search: studentSearch.value,
                page,
            });

            try {
                const response = await fetch(`/students/data?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Loading students failed with status ${response.status}`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                studentTableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-3 text-sm text-gray-500">Could not load students. Please try again.</td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            // Searching always starts from page 1
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>
