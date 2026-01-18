<x-app-layout>
<div class="max-w-7xl mx-auto py-6 space-y-8">

    <h1 class="text-xl font-semibold">{{ $project->name }}</h1>

    <div class="grid grid-cols-{{ count($statuses) }} gap-6">

        @foreach ($statuses as $status)
        <div class="bg-gray-50 rounded p-3 space-y-3">

            <!-- SECTION TITLE -->
            <h2 class="text-sm font-semibold text-gray-600">
                {{ $status->name }}
            </h2>

            <!-- ================================================= -->
            <!-- TASK TABLE HEADER -->
            <!-- ================================================= -->
            <div class="grid grid-cols-7 gap-3 text-xs font-semibold text-gray-600 border-b pb-1">
                <div class="col-span-2">Task</div>
                <div>Assigned</div>
                <div>Start</div>
                <div>Due</div>
                <div>Status</div>
                <div>Order</div>
            </div>
            
            <!-- ===================================================== -->
            <!-- TASK CARD (1 ROW = 1 TASK) -->
            <!-- ===================================================== -->
<div
    class="grid grid-cols-7 gap-3 items-center bg-white p-2 rounded border text-sm"
    x-data="{
        name: '{{ $task->name }}',
        assigned_to: '{{ $task->assigned_to }}',
        start_date: '{{ $task->start_date }}',
        due_date: '{{ $task->due_date }}'
    }"
>

    <!-- ================================================= -->
    <!-- COLUMN 1: TASK NAME (tasks.name) -->
    <!-- ================================================= -->
    <div class="col-span-2">
        <input
            x-model="name"
            @change="
                fetch('{{ route('tasks.inline-update', $task) }}',{
                    method:'PATCH',
                    headers:{
                        'X-CSRF-TOKEN':'{{ csrf_token() }}',
                        'Content-Type':'application/json'
                    },
                    body: JSON.stringify({ name })
                })
            "
            class="w-full border-none bg-transparent focus:ring-0"
        >
    </div>

    <!-- ================================================= -->
    <!-- COLUMN 2: ASSIGNED USER (tasks.assigned_to) -->
    <!-- ================================================= -->
    <div>
        <select
            x-model="assigned_to"
            @change="
                fetch('{{ route('tasks.inline-update', $task) }}',{
                    method:'PATCH',
                    headers:{
                        'X-CSRF-TOKEN':'{{ csrf_token() }}',
                        'Content-Type':'application/json'
                    },
                    body: JSON.stringify({ assigned_to })
                })
            "
            class="bg-transparent text-xs border-none focus:ring-0"
        >
            <option value="">-</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- ================================================= -->
    <!-- COLUMN 3: START DATE (tasks.start_date) -->
    <!-- ================================================= -->
    <div>
        <input
            type="date"
            x-model="start_date"
            @change="
                fetch('{{ route('tasks.inline-update', $task) }}',{
                    method:'PATCH',
                    headers:{
                        'X-CSRF-TOKEN':'{{ csrf_token() }}',
                        'Content-Type':'application/json'
                    },
                    body: JSON.stringify({ start_date })
                })
            "
            class="bg-transparent text-xs border-none focus:ring-0"
        >
    </div>

    <!-- ================================================= -->
    <!-- COLUMN 4: DUE DATE (tasks.due_date) -->
    <!-- ================================================= -->
    <div>
        <input
            type="date"
            x-model="due_date"
            @change="
                fetch('{{ route('tasks.inline-update', $task) }}',{
                    method:'PATCH',
                    headers:{
                        'X-CSRF-TOKEN':'{{ csrf_token() }}',
                        'Content-Type':'application/json'
                    },
                    body: JSON.stringify({ due_date })
                })
            "
            class="bg-transparent text-xs border-none focus:ring-0"
        >
    </div>

    <!-- ================================================= -->
    <!-- COLUMN 5: STATUS (tasks.project_status_id) -->
    <!-- ================================================= -->
    <div>
        <select
            class="bg-transparent text-xs border-none focus:ring-0"
            @change="
                fetch('{{ route('tasks.update-status', $task) }}',{
                    method:'PATCH',
                    headers:{
                        'X-CSRF-TOKEN':'{{ csrf_token() }}',
                        'Content-Type':'application/json'
                    },
                    body: JSON.stringify({
                        project_status_id:$event.target.value
                    })
                })
            "
        >
            @foreach ($statuses as $s)
                <option value="{{ $s->id }}"
                    @selected($task->project_status_id==$s->id)>
                    {{ $s->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- ================================================= -->
    <!-- COLUMN 6–7: ORDER CONTROL (tasks.order) -->
    <!-- ================================================= -->
    <div class="flex flex-col items-center text-xs space-y-1">
        <!-- UP -->
        <form method="POST" action="{{ route('tasks.move', $task) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="direction" value="up">
            <button>▲</button>
        </form>

        <!-- DOWN -->
        <form method="POST" action="{{ route('tasks.move', $task) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="direction" value="down">
            <button>▼</button>
        </form>
    </div>

</div>
<!-- ================= END TASK CARD ================= -->


            <!-- ADD TASK -->
            <form
                method="POST"
                action="{{ route('projects.tasks.store', $project) }}"
            >
                @csrf
                <input type="hidden"
                       name="project_status_id"
                       value="{{ $status->id }}">

                <input
                    name="name"
                    placeholder="+ Add task"
                    class="w-full bg-transparent text-sm border-none focus:ring-0"
                    required
                >
            </form>

        </div>
        @endforeach

    </div>

</div>
</x-app-layout>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.task-container').forEach(container => {

        new Sortable(container, {
            group: 'tasks',
            animation: 150,

            onEnd: function (evt) {

                const taskId = evt.item.dataset.taskId;
                const newStatusId = evt.to.dataset.statusId;

                // Ambil urutan baru
                const order = Array.from(evt.to.children)
                    .filter(el => el.dataset.taskId)
                    .map((el, index) => ({
                        id: el.dataset.taskId,
                        order: index + 1
                    }));

                fetch("{{ route('tasks.reorder') }}", {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        task_id: taskId,
                        project_status_id: newStatusId,
                        order: order
                    })
                })
                .then(res => res.json())
                .then(res => {
                    console.log('reorder success', res);
                })
                .catch(err => {
                    console.error('reorder error', err);
                });
            }
        });

    });

});
</script>
@endpush

