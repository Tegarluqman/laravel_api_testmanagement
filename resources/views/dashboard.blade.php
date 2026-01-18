<x-app-layout>

    <div class="max-w-6xl mx-auto py-6">

        <!-- =============================== -->
        <!-- HEADER -->
        <!-- =============================== -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold">My Projects</h1>

            <a
                href="{{ route('projects.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded text-sm"
            >
                + New Project
            </a>
        </div>

        <!-- =============================== -->
        <!-- PROJECT LIST -->
        <!-- =============================== -->
        @if ($projects->count())

            <div class="grid grid-cols-3 gap-4">

                @foreach ($projects as $project)

                    <!-- PROJECT CARD -->
                    <a
                        href="{{ route('projects.show', $project) }}"
                        class="block p-4 border rounded hover:bg-gray-50"
                    >
                        <h2 class="font-semibold text-lg">
                            {{ $project->name }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $project->description }}
                        </p>

                        <div class="text-xs text-gray-400 mt-2">
                            Status:
                            {{ $project->status->name ?? '-' }}
                        </div>
                    </a>

                @endforeach

            </div>

        @else
            <p class="text-gray-500">No projects yet.</p>
        @endif

    </div>

</x-app-layout>
