<x-app-layout>
    <div class="p-6 max-w-4xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">Create Project</h1>

        <form action="{{ route('projects.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Project Name</label>
                <input type="text" name="name"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            <div>
                <label class="block font-medium">Description</label>
                <textarea name="description"
                          class="w-full border rounded px-3 py-2"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium">Start Date</label>
                    <input type="date" name="start_date"
                           class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block font-medium">Due Date</label>
                    <input type="date" name="due_date"
                           class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div>
                <label class="block font-medium">Status</label>
                <select name="project_status_id"
                        class="w-full border rounded px-3 py-2">
                    @foreach ($statuses as $status)
                        <option value="{{ $status->id }}">
                            {{ $status->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                    Save
                </button>

                <a href="{{ route('projects.index') }}"
                   class="px-4 py-2 border rounded">
                    Cancel
                </a>
            </div>

        </form>

    </div>
</x-app-layout>
