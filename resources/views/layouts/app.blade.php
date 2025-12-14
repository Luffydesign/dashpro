<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            display: flex;
        }
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #343a40;
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .active-link {
            background: #0d6efd;
        }
        .content-area {
            padding: 30px;
            width: 100%;
        }

    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center">STRAWHATS CAFE</h4>
    @auth
    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active-link' : '' }}"><i class="fa-solid fa-user"></i>  Profile</a>
    @else
    <a href="{{ route('login') }}" class="{{ request()->routeIs('profile.*') ? 'active-link' : '' }}"><i class="fa-solid fa-user"></i>  Profile</a>
    @endauth
    <hr style="border-color: #555;">

    <a href="{{ route('introduction') }}" class="{{ request()->routeIs('introduction') ? 'active-link' : '' }}"><i class="fa-solid fa-book"></i>   Introduction</a>
    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active-link' : '' }}"><i class="fa-solid fa-phone"></i>   Contact</a>
    <a href="{{ route('menu') }}" class="{{ request()->routeIs('menu') ? 'active-link' : '' }}"><i class="fa-solid fa-utensils"></i>    Menu</a>
    <a  href="{{ route('setting') }}" class="{{ request()->routeIs('setting') ? 'active-link' : '' }}"><i class="fa-solid fa-gear"></i>    Setting</a>

</div>

<!-- MAIN CONTENT -->
<div class="content-area">
    @yield('content')
</div>

</body>
</html>
