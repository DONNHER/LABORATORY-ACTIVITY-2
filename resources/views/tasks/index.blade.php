<!DOCTYPE html>
<html>
<head>
    <title>DONNHER Tasks</title>
    <style>
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            max-width: 900px; 
            margin: 50px auto; 
            padding: 30px; 
            background: linear-gradient(135deg, #11998e, #38ef7d); 
            min-height: 100vh;
        }
        .card { 
            padding: 30px; 
            border-radius: 15px; 
            background: rgba(255,255,255,0.95); 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h1 { 
            color: #11998e; 
            margin-bottom: 30px; 
            text-align: center;
            font-size: 2.2em;
        }
        h3 { 
            color: #11998e; 
            margin-bottom: 20px;
        }
        .create-form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        input[type="text"] {
            width: 100%; 
            padding: 15px; 
            border: 2px solid #ddd; 
            border-radius: 8px; 
            font-size: 16px;
            box-sizing: border-box;
        }
        input[type="text"]:focus {
            border-color: #11998e;
            outline: none;
            box-shadow: 0 0 10px rgba(17,153,142,0.3);
        }
        .btn { 
            padding: 12px 24px; 
            border: none; 
            border-radius: 8px; 
            text-decoration: none; 
            cursor: pointer; 
            font-size: 16px; 
            font-weight: 500;
            margin-right: 10px;
            margin-bottom: 10px;
            display: inline-block;
        }
        .btn-success { 
            background: #28a745; 
            color: white; 
        }
        .btn-warning { 
            background: #ffc107; 
            color: black; 
        }
        .btn-danger { 
            background: #dc3545; 
            color: white; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px; 
        }
        th, td { 
            padding: 18px; 
            text-align: left; 
            border-bottom: 1px solid #eee;
        }
        th { 
            background: #11998e; 
            color: white; 
            font-weight: 600;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .empty-state { 
            text-align: center; 
            padding: 60px 20px; 
            color: #6c757d; 
        }
        .success-msg {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            border-left: 5px solid #28a745;
            margin-bottom: 25px;
        }
        .error-msg {
            color: #dc3545;
            font-size: 14px;
            display: block;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1> DONNHER's Tasks ({{ $tasks->total() }})</h1>
        <a href="{{ route('profile') }}" class="btn btn-success" style="padding: 12px 20px; vertical-align: middle;">Go to Profile</a>
        
        @if(session('success'))
            <div class="success-msg">
                {{ session('success') }}
            </div>
        @endif

        <!-- CREATE FORM - EMBEDDED IN INDEX (NO SEPARATE CREATE PAGE NEEDED) -->
        <div class="create-form">
            <h3> Add New Task</h3>
            <form method="POST" action="{{ route('tasks.store') }}">
                @csrf
                <input type="text" 
                       name="title" 
                       placeholder="Enter task title..." 
                       value="{{ old('title') }}" 
                       required>
                @error('title')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
                <br><br>
                <button type="submit" class="btn btn-success"> Add Task</button>
            </form>
        </div>

        @if($tasks->count() > 0)
            <!-- TASKS TABLE -->
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th> Task Title</th>
                        <th> Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                    <tr>
                        <td style="font-weight: bold; color: #11998e;">{{ $task->id }}</td>
                        <td style="font-weight: 500;">{{ $task->title }}</td>
                        <td>{{ $task->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning"> Edit</a>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}" style="display: inline;" onsubmit="return confirm('Delete this task? ')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 8px 16px; font-size: 14px;"> Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @if($tasks->hasPages())
                <div style="text-align: center; margin-top: 30px;">
                    {{ $tasks->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <h3> No tasks yet!</h3>
                </div>
        @endif
    </div>
</body>
</html>
