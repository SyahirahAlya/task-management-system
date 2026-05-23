<!DOCTYPE html>
<html>
<head>
    <title>Task Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen p-10">

<div class="max-w-6xl mx-auto">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-800">
                Task Management
            </h1>

            <p class="text-gray-500 mt-2">
                Manage your tasks efficiently
            </p>
        </div>

        <a href="{{ route('tasks.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg shadow">
            + Add Task
        </a>
    </div>

    <div class="grid grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-gray-500">Total Tasks</h2>

            <p class="text-3xl font-bold mt-2">
                {{ $totalTasks }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-gray-500">Completed</h2>

            <p class="text-3xl font-bold text-green-600 mt-2">
                {{ $completedTasks }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-gray-500">Pending</h2>

            <p class="text-3xl font-bold text-yellow-500 mt-2">
                {{ $pendingTasks }}
            </p>
        </div>

    </div>

    <div class="bg-white p-6 rounded-xl shadow">

        <form method="GET"
              action="{{ route('tasks.index') }}"
              class="mb-6">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search task..."
                   class="w-full border border-gray-300 rounded-lg p-3">
        </form>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full">

            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="p-4">Title</th>
                    <th class="p-4">Description</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Action</th>
                </tr>
            </thead>

            <tbody>

            @forelse($tasks as $task)

                <tr class="border-b">

                    <td class="p-4 font-semibold">
                        {{ $task->title }}
                    </td>

                    <td class="p-4">
                        {{ $task->description }}
                    </td>

                    <td class="p-4">

                        @if($task->status == 'completed')

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Completed
                            </span>

                        @else

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                Pending
                            </span>

                        @endif

                    </td>

                    <td class="p-4 flex gap-2">

                        <a href="{{ route('tasks.edit', $task->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                            Edit
                        </a>

                        <form action="{{ route('tasks.destroy', $task->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this task?')">

                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="4" class="p-6 text-center text-gray-500">
                        No tasks found.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>