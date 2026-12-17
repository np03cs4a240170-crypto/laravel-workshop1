<x-layouts.app title="Courses">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="text-sm text-gray-600 mt-1">Manage and search all available courses.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition whitespace-nowrap">
            + Create Course
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-200 bg-gray-50">
            <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full sm:w-80 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-gray-700 font-semibold">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3 whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-3 whitespace-nowrap">Active</th>
                        <th class="px-4 py-3 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-table-body" class="divide-y divide-gray-200 bg-white">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-500">{{ $course->id }}</td>
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->duration }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $course->active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $course->active ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap space-x-2">
                                <a href="{{ route('courses.show', $course->id) }}" class="text-blue-600 hover:text-blue-800 font-medium hover:underline">View</a>
                                <a href="{{ route('courses.edit', $course->id) }}" class="text-indigo-600 hover:text-indigo-800 font-medium hover:underline">Edit</a>
                                <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this course?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded cursor-pointer transition">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('course-search');
        const tableBody = document.getElementById('course-table-body');
        const csrfToken = '{{ csrf_token() }}';
        let debounceTimer = null;
        let controller = null;

        async function searchCourses(query) {
            if (controller) controller.abort();
            controller = new AbortController();

            try {
                const res = await fetch(`{{ route('courses.search') }}?search=${encodeURIComponent(query)}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: controller.signal
                });
                const courses = await res.json();

                if (!courses.length) {
                    tableBody.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
                    return;
                }

                tableBody.innerHTML = courses.map(course => `
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 whitespace-nowrap text-gray-500">${course.id}</td>
                        <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">${course.name}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">${course.duration}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">${Number(course.fee).toFixed(2)}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">${course.difficulty}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full ${course.active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700'}">
                                ${course.active ? 'Yes' : 'No'}
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap space-x-2">
                            <a href="/courses/${course.id}" class="text-blue-600 hover:text-blue-800 font-medium hover:underline">View</a>
                            <a href="/courses/${course.id}/edit" class="text-indigo-600 hover:text-indigo-800 font-medium hover:underline">Edit</a>
                            <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Delete this course?');">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="px-2.5 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded cursor-pointer transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                `).join('');
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }

        searchInput.addEventListener('input', (e) => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => searchCourses(e.target.value.trim()), 300);
        });
    </script>
</x-layouts.app>
