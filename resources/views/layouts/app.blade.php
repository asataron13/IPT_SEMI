<!DOCTYPE html>
<html>
<head>
    <title>Borrowing System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f5f6fa;
        }

        .navbar {
            background: #2f3640;
            color: white;
            padding: 15px;
        }

        .navbar a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
        }

        .container {
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .btn {
            padding: 8px 12px;
            background: #0984e3;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-danger {
            background: red;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>

<body>

<div class="navbar">
    <a href="/dashboard">Dashboard</a>
    <a href="/items">Items</a>
    <a href="/borrows">Borrow</a>
    <a href="/report">Report</a>
</div>

<div class="container">
    @yield('content')
</div>

</body>
</html>
