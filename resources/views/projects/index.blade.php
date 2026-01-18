<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 space-y-6">

        <div class="flex justify-between items-center">
            <h1 class="text-xl font-semibold">Projects</h1>

            <a href="{{ route('projects.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded text-sm">
                + New Project
            </a>
        </div>

        @if ($projects->isEmpty())
            <div class="text-gray-500 text-sm">
                Belum ada project.
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($projects as $project)
                <a href="{{ route('projects.show', $project) }}"
                   class="block bg-white rounded border p-4 hover:shadow">

                    <div class="font-semibold">
                        {{ $project->name }}
                    </div>

                    <div class="text-sm text-gray-600 mt-1">
                        {{ $project->description ?? '-' }}
                    </div>

                    <div class="flex justify-between text-xs text-gray-500 mt-4">
                        <span>
                            {{ $project->status->name ?? '-' }}
                        </span>
                        <span>
                            {{ $project->due_date ?? '-' }}
                        </span>
                    </div>

                </a>
            @endforeach
        </div>

    </div>
</x-app-layout>
