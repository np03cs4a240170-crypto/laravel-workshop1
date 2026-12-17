<x-layouts.app title="Edit Student">
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Student</h1>
            <a href="{{ route('students.index') }}" class="text-sm text-gray-600 hover:text-gray-900 hover:underline">Back to Students</a>
        </div>

        <form action="{{ route('students.update', $student->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input name="name" label="Full Name" :value="old('name', $student->name)" required />
                <x-form-input name="email" label="Email" type="email" :value="old('email', $student->email)" required />
                <x-form-input name="phone" label="Phone" :value="old('phone', $student->phone)" />
                <x-form-input name="date_of_birth" label="Date of Birth" type="date" :value="old('date_of_birth', $student->date_of_birth)" />
            </div>
            <x-form-textarea name="address" label="Address" :value="old('address', $student->address)" rows="3" />

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition cursor-pointer">
                    Update Student
                </button>
                <a href="{{ route('students.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium rounded-md transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
