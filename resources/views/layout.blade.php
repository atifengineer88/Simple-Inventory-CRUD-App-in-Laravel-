<!DOCTYPE html>
<html>
<head>
    <title>Laravel Inventory App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
<div class="container mt-5">
    <h2 class="text-center mb-4">Laravel Inventory System</h2>
    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif
    @yield('content')
</div>
   
</body>
</html>