
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easy Note</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen">


    <div class="max-w-5xl mx-auto px-6 py-10">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Easy Note</h1>
                <p class="text-gray-500 mt-1">
                    Welcome, {{ auth()->user()->name }}!
                </p>
            </div>

            <form action="/logout" method="POST">
                @csrf
                <button type="submit"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg">
                    Logout
                </button>
            </form>
        </div>

        <!-- Tasks heading -->
        <div class="flex justify-between items-center mb-5">
            <h2 class="text-2xl font-semibold">My Tasks</h2>

            <a href="/tasks/create"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                + Add New Task
            </a>
        </div>

        <!-- Success message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        <!-- Date filters -->
        <div class="bg-white p-5 rounded-xl shadow-sm mb-5">
            <h3 class="font-semibold mb-3">Filter by Date</h3>

            <div class="flex flex-wrap gap-3">
                <a href="/tasks?filter=all" class="text-blue-600 hover:underline">All Tasks</a>
                <a href="/tasks?filter=today" class="text-blue-600 hover:underline">Today</a>
                <a href="/tasks?filter=week" class="text-blue-600 hover:underline">This Week</a>
                <a href="/tasks?filter=month" class="text-blue-600 hover:underline">This Month</a>
                <a href="/tasks?filter=overdue" class="text-red-600 hover:underline">Overdue</a>
            </div>
        </div>

        <!-- Search -->
        <form action="/tasks" method="GET"
            class="bg-white p-5 rounded-xl shadow-sm mb-5">
            <label class="block font-semibold mb-2">Search Tasks</label>

            <div class="flex gap-2">
                <input type="text" name="search"
                    placeholder="Search by title..."
                    value="{{ request('search') }}"
                    class="border border-gray-300 rounded-lg px-3 py-2 flex-1">

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                    Search
                </button>
            </div>
        </form>

        <!-- Advanced filters -->
        <form action="/tasks" method="GET"
            class="bg-white p-5 rounded-xl shadow-sm mb-6">

            <h3 class="font-semibold mb-3">More Filters</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>
                    <label class="block text-sm mb-1">Category</label>
                    <input type="text" name="category"
                        value="{{ request('category') }}"
                        placeholder="Enter category"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm mb-1">Priority</label>
                    <select name="priority"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="">All Priorities</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm mb-1">Status</label>
                    <select name="status"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

            </div>

            <div class="flex gap-3 mt-4">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                    Apply Filters
                </button>

                <a href="/tasks"
                    class="bg-gray-200 hover:bg-gray-300 px-5 py-2 rounded-lg">
                    Clear Filters
                </a>
            </div>
        </form>

        <!-- Task list -->
        @if($tasks->isEmpty())

            <div class="bg-white rounded-xl shadow-sm p-10 text-center">
                <h3 class="text-lg font-semibold text-gray-700">
                    No tasks found
                </h3>
                <p class="text-gray-500 mt-2">
                    Add a new task or change your filters.
                </p>
            </div>

        @else

            @foreach ($tasks as $task)

                <div class="bg-white rounded-xl shadow-sm p-5 mb-4">

                    <div class="flex justify-between items-start">

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ $task->title }}
                            </h3>

                            <p class="text-gray-500 text-sm mt-1">
                                {{ $task->description }}
                            </p>
                        </div>

                        <span class="text-sm px-3 py-1 rounded-full
                            {{ $task->status == 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($task->status) }}
                        </span>

                    </div>

                    <div class="flex flex-wrap gap-4 text-sm text-gray-500 mt-4">
                        <span>Due: {{ $task->due_date }}</span>
                        <span>Priority: {{ ucfirst($task->priority) }}</span>
                        <span>Type: {{ ucfirst($task->type) }}</span>
                        <span>Category: {{ $task->category ?? 'None' }}</span>
                    </div>

                    <div class="flex flex-wrap gap-3 mt-5">

                        <form action="/tasks/{{ $task->id }}/status" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg text-sm">
                                {{ $task->status == 'pending' ? 'Mark Completed' : 'Mark Pending' }}
                            </button>
                        </form>

                        <a href="/tasks/{{ $task->id }}/edit"
                            class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-2 rounded-lg text-sm">
                            Edit
                        </a>

                        <form action="/tasks/{{ $task->id }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this task?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-2 rounded-lg text-sm">
                                Delete
                            </button>
                        </form>

                    </div>

                </div>

            @endforeach

        @endif

    </div>

</body>
</html>
