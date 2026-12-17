<x-layouts.app title="Courses">

    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">Courses</h1>
            <p class="text-sm text-gray-600">Manage training institute courses.</p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700 text-center">
            Create Course
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
        <div class="mb-4">
            <label for="course-search" class="block mb-1 font-medium text-gray-700">Search Courses</label>
            <input
                type="search"
                id="course-search"
                data-search-url="{{ route('courses.search') }}"
                placeholder="Search by course name..."
                class="block w-full md:max-w-sm border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">No.</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">Duration</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">Fee</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">Active</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">
                    @forelse($courses as $course)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-2 whitespace-nowrap">{{ $loop->iteration }}</td>
                            <td class="px-4 py-2 font-medium">{{ $course->name }}</td>
                            <td class="px-4 py-2 whitespace-nowrap">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-2 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-2 whitespace-nowrap">{{ $course->difficulty }}</td>
                            <td class="px-4 py-2 whitespace-nowrap">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                            <td class="px-4 py-2 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:underline">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="text-blue-600 hover:underline">Edit</a>

                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-4 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p id="course-search-error" class="mt-2 text-sm text-red-600" role="alert"></p>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchError = document.querySelector('#course-search-error');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        async function searchCourses(search) {
            courseController?.abort();
            courseController = new AbortController();
            courseSearchError.textContent = '';

            const params = new URLSearchParams({ search });
            const url = `${searchInput.dataset.searchUrl}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    signal: courseController.signal,
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const courses = await response.json();
                courseResults.innerHTML = courses.length
                    ? courses.map((course, index) => buildTableRow(course, index + 1)).join('')
                    : '<tr><td colspan="7" class="px-4 py-4 text-center text-gray-500">No courses found.</td></tr>';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseSearchError.textContent = 'Unable to load courses. Please try again.';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            courseController?.abort();
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        function buildTableRow(course, rowNumber) {
            const courseUrl = `/courses/${encodeURIComponent(course.id)}`;

            return `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-2 whitespace-nowrap">${rowNumber}</td>
                    <td class="px-4 py-2 font-medium">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-2 whitespace-nowrap">${escapeHtml(course.duration)} weeks</td>
                    <td class="px-4 py-2 whitespace-nowrap">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-2 whitespace-nowrap">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-2 whitespace-nowrap">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-2 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <a href="${courseUrl}" class="text-blue-600 hover:underline">View</a>
                            <a href="${courseUrl}/edit" class="text-blue-600 hover:underline">Edit</a>
                            <form action="${courseUrl}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-md text-sm cursor-pointer hover:bg-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>

</x-layouts.app>
