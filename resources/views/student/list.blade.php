<x-layouts.app title="Students">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="text-sm text-gray-600 mt-1">Manage student records with live search and pagination.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition whitespace-nowrap">
            + Create Student
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-200 bg-gray-50">
            <label for="student-search" class="block text-sm font-medium text-gray-700 mb-1">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="w-full sm:w-80 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-gray-700 font-semibold">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200 bg-white">
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">Loading students...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="px-4 py-3 bg-gray-50 border-t border-gray-200 flex items-center justify-between gap-4">
            <button id="prev-page"
                    class="px-3 py-1.5 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer transition">
                Previous
            </button>
            <span id="page-info" class="text-sm text-gray-700 font-medium">Page 1</span>
            <button id="next-page"
                    class="px-3 py-1.5 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer transition">
                Next
            </button>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('student-search');
        const tableBody = document.getElementById('student-table-body');
        const prevBtn = document.getElementById('prev-page');
        const nextBtn = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');
        const csrfToken = '{{ csrf_token() }}';

        let currentPage = 1;
        let currentQuery = '';
        let debounceTimer = null;
        let controller = null;

        async function loadStudents(page = 1, query = '') {
            if (controller) controller.abort();
            controller = new AbortController();

            const params = new URLSearchParams({ page });
            if (query) params.set('search', query);

            try {
                const res = await fetch(`{{ route('students.data') }}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: controller.signal
                });
                const payload = await res.json();
                const students = payload.students || payload.data || [];

                currentPage = payload.current_page || 1;
                pageInfo.textContent = `Page ${currentPage}`;
                prevBtn.disabled = currentPage <= 1;
                nextBtn.disabled = currentPage >= (payload.last_page || 1);

                if (!students.length) {
                    tableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
                    return;
                }

                tableBody.innerHTML = students.map(s => `
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 whitespace-nowrap text-gray-500">${s.id}</td>
                        <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">${s.name}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">${s.email}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">${s.phone ?? ''}</td>
                        <td class="px-4 py-3 whitespace-nowrap space-x-2">
                            <a href="/students/${s.id}" class="text-blue-600 hover:text-blue-800 font-medium hover:underline">View</a>
                            <a href="/students/${s.id}/edit" class="text-indigo-600 hover:text-indigo-800 font-medium hover:underline">Edit</a>
                            <form action="/students/${s.id}" method="POST" class="inline" onsubmit="return confirm('Delete this student?');">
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

        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) loadStudents(currentPage - 1, currentQuery);
        });

        nextBtn.addEventListener('click', () => {
            loadStudents(currentPage + 1, currentQuery);
        });

        searchInput.addEventListener('input', (e) => {
            currentQuery = e.target.value.trim();
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => loadStudents(1, currentQuery), 300);
        });

        loadStudents(1, '');
    </script>
</x-layouts.app>
