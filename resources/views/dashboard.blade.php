<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dashboard.css">
    <title>Dashboard</title>
    <style>
    *{
        margin:0;
        padding:0;
    }
    .navbar{
        background-color: aliceblue;
        display: flex;
        justify-content: space-between;
        padding:10px 20px;
        align-items:center;
    }
    .navbar img{
        width: 40px;
        height: 40px;
    }
    ul{
        display: flex;
        gap:8px;
        list-style: none;
        align-items:center;
        cursor:pointer;
    }
    </style>
</head>
<body>
    <nav class="navbar">
        <img src="logo.png" alt="logo">
        <ul>
            <li><a href="{{ route('item1') }}">item1</a></li>
            <li><a href="{{ route('item2') }}">item2</a></li>
        </ul>
        
    </nav>
    @yield('div')
</body>
</html>
