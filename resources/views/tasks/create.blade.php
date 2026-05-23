<!DOCTYPE html>
<html>
<head>
    <title>Create Task</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-r from-blue-100 to-purple-100 min-h-screen p-10">

<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-xl">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-4xl font-bold text-gray-800">
            Create Task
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

    <form action="{{ route('tasks.store') }}" method="POST">

        @csrf

        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Task Title
            </label>

            <input type="text"
                   name="title"
                   placeholder="Enter task title"
                   class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-400">

        </div>

        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Description
            </label>

            <textarea name="description"
                      rows="5"
                      placeholder="Enter task description"
                      class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-400"></textarea>

        </div>

        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Status
            </label>

            <select name="status"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-400">

                <option value="not started">
                    Not Started
                </option>

                <option value="pending">
                    Pending
                </option>

                <option value="completed">
                    Completed
                </option>

            </select>

        </div>

        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Priority
            </label>

            <select name="priority"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-400">

                <option value="low">
                    Low
                </option>

                <option value="medium">
                    Medium
                </option>

                <option value="high">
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
                   class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-400">

        </div>

        <div class="mb-6">

            <label class="block mb-2 font-semibold">
                Due Time
            </label>

            <input type="time"
                   name="due_time"
                   class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-400">

        </div>

        <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl shadow">
            Save Task
        </button>

    </form>

</div>

</body>
</html>