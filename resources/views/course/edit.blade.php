<x-layouts.app title="Edit Course">
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Course</h1>
            <a href="{{ route('courses.index') }}" class="text-sm text-gray-600 hover:text-gray-900 hover:underline">Back to Courses</a>
        </div>

        <form action="{{ route('courses.update', $course->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            @include('course._form')

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition cursor-pointer">
                    Update Course
                </button>
                <a href="{{ route('courses.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium rounded-md transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
