<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    <div class="form-group search-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            data-search-url="{{ route('courses.search') }}"
            placeholder="Search by course name..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>

                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p id="course-search-error" class="error" role="alert"></p>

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
                    : '<tr><td colspan="7">No courses found.</td></tr>';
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
                <tr>
                    <td>${rowNumber}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="${courseUrl}">View</a>
                        <a href="${courseUrl}/edit">Edit</a>
                        <form action="${courseUrl}" method="POST" class="inline-form"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>

</x-layouts.app>
