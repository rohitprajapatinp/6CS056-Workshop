
<x-layouts.app title="Student Details">
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <h1 class="text-2xl font-bold mb-6">Student Details</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="text-gray-900">{{ $student->id }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-semibold text-gray-900">{{ $student->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="text-gray-900">{{ $student->email }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="text-gray-900">{{ $student->phone }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Address</p>
                <p class="text-gray-900">{{ $student->address }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Age</p>
                <p class="text-gray-900">{{ $student->age ?? 'Not available' }}</p>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <a href="{{ route('students.edit', $student) }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100">
                Back to Students
            </a>
        </div>
    </div>
</x-layouts.app>
