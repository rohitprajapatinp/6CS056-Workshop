
<x-layouts.app title="Students">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">Students</h1>
            <p class="text-sm text-gray-600">Manage registered students.</p>
        </div>

        <a href="{{ route('students.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700 text-center">
            Create Student
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
        <div class="mb-4">
            <label for="student-search" class="block mb-1 font-medium text-gray-700">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full md:max-w-sm border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">No.</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">Email</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">Phone</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body"></tbody>
            </table>
        </div>

        <div id="student-pagination" class="mt-4 flex items-center justify-between gap-4">
            <button type="button" id="student-previous" disabled
                    class="px-3 py-1.5 rounded-md border border-gray-300 bg-white text-sm hover:bg-gray-100 cursor-pointer disabled:opacity-50">
                Previous
            </button>
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <button type="button" id="student-next" disabled
                    class="px-3 py-1.5 rounded-md border border-gray-300 bg-white text-sm hover:bg-gray-100 cursor-pointer disabled:opacity-50">
                Next
            </button>
        </div>
    </div>

    <p id="student-load-error" class="mt-2 text-sm text-red-600" role="alert"></p>

    <script>
        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearch = document.querySelector('#student-search');
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            studentController?.abort();
            studentController = new AbortController();

            const params = new URLSearchParams();
            const search = studentSearch.value.trim();

            if (search !== '') {
                params.set('search', search);
            }
            params.set('page', String(page));

            try {
                const response = await fetch(`/students/data?${params.toString()}`, {
                    signal: studentController.signal,
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                studentTableBody.innerHTML = renderStudents(data);
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                document.querySelector('#student-load-error').textContent =
                    'Unable to load students. Please try again.';
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-4 text-center text-gray-500">No students found.</td></tr>';
            }

            return data.students.map((student, index) => `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-2 whitespace-nowrap">${index + 1}</td>
                    <td class="px-4 py-2 font-medium">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-2">${escapeHtml(student.email)}</td>
                    <td class="px-4 py-2 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-2 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <a href="/students/${encodeURIComponent(student.id)}" class="text-blue-600 hover:underline">View</a>
                            <a href="/students/${encodeURIComponent(student.id)}/edit" class="text-blue-600 hover:underline">Edit</a>
                            <form action="/students/${encodeURIComponent(student.id)}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-md text-sm cursor-pointer hover:bg-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function escapeHtml(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;
            pageLabel.textContent = `Page ${currentStudentPage}`;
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
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
</x-layouts.app>
