<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task - Easy Note</title>
</head>
<body>
    
    <h1>Easy Note</h1>
    <h2>Edit Task</h2>

    <form action="/tasks/{{$task->id}}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Title</label>
            <input type="text" name="title" value="{{$task->title}}" required>
        </div>

        <div>
            <label>Description</label>
            <textarea name="description">{{$task->description}}</textarea>
        </div>

        <div>
            <label>Type</label>
            <select name="type" required>
                <option value="task" {{$task->type == 'task' ? 'selected' : ''}}>Task</option>
            <option value="reminder" {{$task->type == 'reminder' ? 'selected' : ''}}>Reminder</option>
            </select>
        </div>

        <div>
            <label>Category</label>
            <input type="text" name="category" value="{{$task->category}}">
        </div>

        <div>
            <label>Due Date</label>
            <input type="date" name="due_date" value="{{$task->due_date}}" required>
        </div>

        <div>
            <label>Due Time</label>
            <input type="time" name="due_time" value="{{ $task->due_time }}">
        </div>

        <div>
            <label>Priority</label>
            <select name="priority" required>
                <option value="low" {{$task->priority=='low' ? 'selected' : ''}}>Low</option>
                <option value="medium" {{$task->priority=='medium' ? 'selected' : ''}}>Medium</option>
                <option value="high" {{$task->priority == 'high' ? 'selected' : ''}}>High</option>
            </select>
        </div>
        <button type="submit">Update Task</button>
    </form>

    <p><a href="/tasks">Back to My Tasks</a></p>
</body>
</html>