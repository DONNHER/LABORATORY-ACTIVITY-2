<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 50px auto; padding: 30px; border: 1px solid #ddd; }
        .grace-card { padding: 20px; border: 1px solid #ccc; border-radius: 8px; background: #f9f9f9; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"] { width: 100%; padding: 10px; box-sizing: border-box; }
        .grace-btn { padding: 10px 15px; border: none; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 10px; cursor: pointer; }
        .grace-btn-success { background-color: #28a745; color: white; }
        .grace-btn-secondary { background-color: #6c757d; color: white; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="grace-card">
        <h2 style="color: #2d5a3a; margin-bottom: 25px;"> Edit Task</h2>

        @if ($errors->any())
            <div style="color: red; margin-bottom: 15px;">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Task Title</label>
                <input type="text" name="title" value="{{ $task->title }}" required>
            </div>

            <button type="submit" class="grace-btn grace-btn-success"> Update Task</button>
            <a href="{{ route('tasks.index') }}" class="grace-btn grace-btn-secondary"> Back to Tasks</a>
        </form>
    </div>
</body>
</html>
