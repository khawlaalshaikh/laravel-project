<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f8; margin: 0; padding: 0; }
        .container { width: 80%; margin: 30px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; }
        a.button { padding: 8px 14px; background: #3498db; color: white; border-radius: 5px; text-decoration: none; }
        a.button:hover { background: #2980b9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f1f1f1; }
        .success { background: #2ecc71; color: white; padding: 10px; border-radius: 5px; }
        form { display: inline; }
        input[type="text"], textarea { width: 100%; padding: 8px; margin: 5px 0 15px; border: 1px solid #ccc; border-radius: 5px; }
        input[type="submit"], button { padding: 8px 14px; border: none; background: #27ae60; color: white; border-radius: 5px; cursor: pointer; }
        input[type="submit"]:hover, button:hover { background: #219150; }
        .search-box { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>
