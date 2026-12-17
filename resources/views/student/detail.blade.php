<x-layouts.app title="Student Details">
    <div class="w-full max-w-3xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
            <div class="flex items-center gap-2">
                <a href="{{ route('students.index') }}"
                   class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium rounded-md transition">
                    Back
                </a>
                <a href="{{ route('students.edit', $student->id) }}"
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition">
                    Edit
                </a>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500">ID</p>
                    <p class="text-base font-medium text-gray-900 mt-1">{{ $student->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="text-base font-medium text-gray-900 mt-1">{{ $student->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="text-base font-medium text-gray-900 mt-1">{{ $student->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Phone</p>
                    <p class="text-base font-medium text-gray-900 mt-1">{{ $student->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Address</p>
                    <p class="text-base font-medium text-gray-900 mt-1">{{ $student->address ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Date of Birth</p>
                    <p class="text-base font-medium text-gray-900 mt-1">{{ $student->date_of_birth ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
