<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <x-form-input name="name" label="Course Name" :value="old('name', $course->name ?? '')" required />
    <x-form-input name="duration" label="Duration" :value="old('duration', $course->duration ?? '')" placeholder="e.g. 12 weeks" required />
    <x-form-input name="fee" label="Fee" type="number" step="0.01" :value="old('fee', $course->fee ?? '')" required />
    <x-form-select
        name="difficulty"
        label="Difficulty"
        :options="['Beginner' => 'Beginner', 'Intermediate' => 'Intermediate', 'Advanced' => 'Advanced']"
        :selected="old('difficulty', $course->difficulty ?? '')"
        required
    />
</div>

<div class="mt-4">
    <label class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
        <input
            type="checkbox"
            name="active"
            value="1"
            {{ old('active', $course->active ?? true) ? 'checked' : '' }}
            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
        >
        <span>Active</span>
    </label>
</div>
