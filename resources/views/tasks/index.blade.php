<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easy Note</title>
</head>
<body>
    
    <h1>
        Easy Note
    </h1>

    <p>Welcome, {{ auth()->user()->name}}!</p>

    <h2>
        My Tasks
    </h2>

    <p>
        <a href="/tasks/create">+ Add New Task</a>
    </p>

    @if(session('success'))
        <p>{{session('success')}}</p>
    @endif

    @if($tasks->isEmpty())
        <p>You don't have any tasks yet.</p>
    @else   
        @foreach ($tasks as $task)
            <div>
                <h3>{{ $task->title}}</h3>
                <p>{{$task->description}}</p>
                <p>Due Date: {{ $task->due_date}}</p>
                <p>Priority: {{$task->priority}}</p>
                <p>Status: {{$task->status}}</p>

                <form action = "/tasks/{{$task->id}}/status" method="POST">
                    @csrf
                    @method('PATCH')

                    <button>
                        @if($task->status == 'pending')
                            Mark as Completed
                        @else
                            Mark as Pending
                        @endif
                    </button>

                </form> 

                <a href="/tasks/{{$task->id}}/edit">Edit</a>

                <form action="/tasks/{{$task->id}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>

            </div>
            <hr>

        @endforeach
    @endif

    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Logout</button>

    </form>
</body>
</html>