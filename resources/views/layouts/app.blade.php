<!DOCTYPE html>
<html>
<head>
    <title>Alexis Zandro D. Grejaldo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .sidebar {
            height: 100vh;
            background: #343a40;
            color: white;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 10px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .content {
            padding: 20px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">
            <h4>AZ Records</h4>
            <a href="{{ route('records.index') }}">📊 Dashboard</a>
          
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 content">
            @yield('content')
        </div>

    </div>
</div>

</body>
</html>