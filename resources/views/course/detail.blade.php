<x-layouts.app title="Course Details">

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <h1 class="text-2xl font-bold mb-6">Course Details</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="text-gray-900">{{ $course->id }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-semibold text-gray-900">{{ $course->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Description</p>
                <p class="text-gray-900">{{ $course->description }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Duration</p>
                <p class="text-gray-900">{{ $course->duration }} weeks</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Fee</p>
                <p class="font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Difficulty</p>
                <p class="text-gray-900">{{ $course->difficulty }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Active</p>
                <p class="text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</p>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <a href="{{ route('courses.edit', $course) }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100">
                Back to Courses
            </a>
        </div>
    </div>

</x-layouts.app>