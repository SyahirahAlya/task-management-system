<!DOCTYPE html>
<html>
<head>
    <title>Task Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-r from-blue-100 to-purple-100 min-h-screen p-10">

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

        <div class="flex gap-3">

            <a href="{{ route('tasks.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg shadow">
                + Add Task
            </a>

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button class="bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-lg shadow">
                    Logout
                </button>

            </form>

        </div>

    </div>

    <div class="grid grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-2xl shadow-lg">
            <h2 class="text-gray-500">Total Tasks</h2>

            <p class="text-4xl font-bold mt-2 text-blue-600">
                {{ $totalTasks }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-lg">
            <h2 class="text-gray-500">Completed</h2>

            <p class="text-4xl font-bold mt-2 text-green-600">
                {{ $completedTasks }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-lg">
            <h2 class="text-gray-500">Pending</h2>

            <p class="text-4xl font-bold mt-2 text-yellow-500">
                {{ $pendingTasks }}
            </p>
        </div>

    </div>

    <div class="bg-white p-6 rounded-2xl shadow-xl">

        <form method="GET"
              action="{{ route('tasks.index') }}"
              class="mb-6">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search task..."
                   class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-400">

        </form>

        <div class="flex gap-3 mb-6">

            <a href="{{ route('tasks.index') }}"
               class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">
                All
            </a>

            <a href="{{ route('tasks.index', ['status' => 'not started']) }}"
               class="bg-gray-500 text-white hover:bg-gray-600 px-4 py-2 rounded-lg">
                Not Started
            </a>

            <a href="{{ route('tasks.index', ['status' => 'pending']) }}"
               class="bg-yellow-400 text-white hover:bg-yellow-500 px-4 py-2 rounded-lg">
                Pending
            </a>

            <a href="{{ route('tasks.index', ['status' => 'completed']) }}"
               class="bg-green-500 text-white hover:bg-green-600 px-4 py-2 rounded-lg">
                Completed
            </a>

        </div>

        @if(session('success'))

            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>

        @endif

        <table class="w-full">

            <thead>

                <tr class="bg-gray-100 text-left">

                    <th class="p-4 rounded-l-lg">Title</th>

                    <th class="p-4">Description</th>

                    <th class="p-4">Status</th>

                    <th class="p-4">Priority</th>

                    <th class="p-4 text-right">Due Date</th>

                    <th class="p-4 rounded-r-lg text-center">Action</th>

                </tr>

            </thead>

            <tbody>

            @forelse($tasks as $task)

                <tr class="border-b hover:bg-gray-50 transition">

                    <td class="p-4 font-semibold">
                        {{ $task->title }}
                    </td>

                    <td class="p-4">
                        {{ $task->description }}
                    </td>

                    <td class="p-4">

                        @if($task->status == 'completed')

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                Completed
                            </span>

                        @elseif($task->status == 'pending')

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold">
                                Pending
                            </span>

                        @else

                            <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm font-semibold">
                                Not Started
                            </span>

                        @endif

                    </td>

                    <td class="p-4">

                        @if($task->priority == 'high')

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">
                                High
                            </span>

                        @elseif($task->priority == 'medium')

                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                                Medium
                            </span>

                        @else

                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm font-semibold">
                                Low
                            </span>

                        @endif

                    </td>

                    <td class="p-4 text-right">

                        <div class="inline-block bg-white border border-gray-200 px-4 py-2 rounded-2xl shadow-sm">

                            <div class="text-sm font-bold text-gray-800">
                                {{ \Carbon\Carbon::parse($task->due_time)->format('H:i') }}
                            </div>

                            <div class="text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') }}
                            </div>

                        </div>

                    </td>

                    <td class="p-4">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('tasks.edit', $task->id) }}"
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg shadow">
                                Edit
                            </a>

                            <form action="{{ route('tasks.destroy', $task->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this task?')">

                                @csrf
                                @method('DELETE')

                                <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="p-10 text-center text-gray-500">

                        <div class="text-6xl mb-4">
                            📋
                        </div>

                        <p class="text-xl font-semibold">
                            No tasks found
                        </p>

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>