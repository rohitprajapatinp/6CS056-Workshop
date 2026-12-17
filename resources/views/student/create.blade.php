
<x-layouts.app title="Create Student">
    <div class="w-full max-w-xl mx-auto bg-white p-6 border border-gray-200 rounded-lg shadow-sm">
        <h1 class="text-2xl font-bold mb-6">Create Student</h1>

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700">
                    Create Student
                </button>

                <a href="{{ route('students.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
