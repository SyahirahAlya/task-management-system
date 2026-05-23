<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-r from-yellow-100 to-orange-100 min-h-screen p-10">

<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-xl">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-4xl font-bold text-gray-800">
            Edit Task
        </h1>

        <a href="{{ route('tasks.index') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow">
            Back
        </a>

    </div>

    @if ($errors->any())

        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">

            <ul class="list-disc ml-5">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Task Title
            </label>

            <input type="text"
                   name="title"
                   value="{{ $task->title }}"
                   class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-yellow-400">

        </div>

        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Description
            </label>

            <textarea name="description"
                      rows="5"
                      class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-yellow-400">{{ $task->description }}</textarea>

        </div>

        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Status
            </label>

            <select name="status"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-yellow-400">

                <option value="not started"
                    {{ $task->status == 'not started' ? 'selected' : '' }}>
                    Not Started
                </option>

                <option value="pending"
                    {{ $task->status == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="completed"
                    {{ $task->status == 'completed' ? 'selected' : '' }}>
                    Completed
                </option>

            </select>

        </div>

        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Priority
            </label>

            <select name="priority"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-yellow-400">

                <option value="low"
                    {{ $task->priority == 'low' ? 'selected' : '' }}>
                    Low
                </option>

                <option value="medium"
                    {{ $task->priority == 'medium' ? 'selected' : '' }}>
                    Medium
                </option>

                <option value="high"
                    {{ $task->priority == 'high' ? 'selected' : '' }}>
                    High
                </option>

            </select>

        </div>

        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Due Date
            </label>

            <input type="date"
                   name="due_date"
                   value="{{ $task->due_date }}"
                   class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-yellow-400">

        </div>

        <div class="mb-6">

            <label class="block mb-2 font-semibold">
                Due Time
            </label>

            <input type="time"
                   name="due_time"
                   value="{{ \Carbon\Carbon::parse($task->due_time)->format('H:i') }}"
                   class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-yellow-400">

        </div>

        <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-xl shadow">
            Update Task
        </button>

    </form>

</div>

</body>
</html>