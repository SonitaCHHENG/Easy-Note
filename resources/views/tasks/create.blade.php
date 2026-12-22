<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Task - Easy Note</title>
</head>
<body>
    
    <h1>Easy Note</h1>
    <h2>Add New Task</h2>

    <form action="/tasks" method="POST">
        @csrf 


        <div>
            <label>Title</label>
            <input type="text" name="title" required>
        </div>

        <div>
            <label>Description</label>
            <textarea name="description"></textarea>
        </div>

        <div>
            <label>Type</label>
            <select name="type" required>
                <option value="task">Task</option>
                <option value="reminder">Reminder</option>
            </select>
        </div>

        <div>
            <label>Category</label>
            <input type="text" name="category">
        </div>

        <div>
            <label>Due Date</label>
            <input type="date" name="due_date" required>
        </div>

        <div>
            <label>Due Time</label>
            <input type="time" name="due_time">
        </div>

        <div>
            <label>Priority</label>
            <select name="priority" required>
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>
        </div>

        <button type="submit">Save Task</button>
    </form>

    <p><a href="/tasks">Back to My Tasks</a></p>

</body>
</html>