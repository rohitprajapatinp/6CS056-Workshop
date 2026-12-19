<x-layouts.app title="Edit Course">

    <div class="w-full max-w-xl mx-auto bg-white p-6 border border-gray-200 rounded-lg shadow-sm">
        <h1 class="text-2xl font-bold mb-6">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')

            @include('course._form')

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700">
                    Update Course
                </button>

                <a href="{{ route('courses.show', $course) }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100">
                    Cancel
                </a>
            </div>
        </form>
    </div>

</x-layouts.app>