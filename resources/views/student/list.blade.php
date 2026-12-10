
<x-layouts.app title="Students">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <div class="form-group search-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body"></tbody>
    </table>

    <div id="student-pagination" class="form-group">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" disabled>Next</button>
    </div>

    <p id="student-load-error" class="error" role="alert"></p>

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
                return '<tr><td colspan="5">No students found.</td></tr>';
            }

            return data.students.map((student, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${encodeURIComponent(student.id)}">View</a>
                        <a href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
                        <form action="/students/${encodeURIComponent(student.id)}" method="POST" class="inline-form"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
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
