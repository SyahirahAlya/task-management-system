<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen p-10">

<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow">

    <h1 class="text-3xl font-bold mb-6 text-gray-800">
        Edit Task
    </h1>

    @if ($errors->any())

        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">

            <ul class="list-disc ml-5">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    <form action="{{ route('tasks.update', $task->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Task Title
            </label>

            <input type="text"
                   name="title"
                   value="{{ old('title', $task->title) }}"
                   class="w-full border border-gray-300 rounded-lg p-3">

        </div>

        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                Description
            </label>

            <textarea name="description"
                      rows="5"
                      class="w-full border border-gray-300 rounded-lg p-3">{{ old('description', $task->description) }}</textarea>

        </div>

        <div class="mb-6">

            <label class="block mb-2 font-semibold">
                Status
            </label>

            <select name="status"
                    class="w-full border border-gray-300 rounded-lg p-3">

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

        <div class="flex gap-3">

            <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">
                Update Task
            </button>

            <a href="{{ route('tasks.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">
                Back
            </a>

        </div>

    </form>

</div>

</body>
</html>