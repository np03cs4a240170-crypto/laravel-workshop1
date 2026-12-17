<x-layouts.app title="Course Details">
    <div class="w-full max-w-3xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
            <div class="flex items-center gap-2">
                <a href="{{ route('courses.index') }}"
                   class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium rounded-md transition">
                    Back
                </a>
                <a href="{{ route('courses.edit', $course->id) }}"
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition">
                    Edit
                </a>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500">ID</p>
                    <p class="text-base font-medium text-gray-900 mt-1">{{ $course->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="text-base font-medium text-gray-900 mt-1">{{ $course->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Duration</p>
                    <p class="text-base font-medium text-gray-900 mt-1">{{ $course->duration }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Fee</p>
                    <p class="text-base font-medium text-gray-900 mt-1">{{ number_format($course->fee, 2) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Difficulty</p>
                    <p class="text-base font-medium text-gray-900 mt-1">{{ $course->difficulty }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Active</p>
                    <p class="text-base font-medium text-gray-900 mt-1">{{ $course->active ? 'Yes' : 'No' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
