
<!DOCTYPE html>
<html lang="en" data-theme="lofi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two Brothers Tours</title>
    <link rel="preconnect" href="<https://fonts.bunny.net>">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-base-200 font-sans">
    <nav class="navbar bg-base-100">
        <div class="navbar-start">
            <a href="/" class="btn btn-ghost text-xl">
            <img style='vertical-align:middle; width: 40px;' src='svg/TBT_Logo.jpeg'></a>
            <div class="text-xl">Two Brothers Tour</div>
            </div>
        </div>
        <div class="navbar-end gap-2">
            <a href="#" class="btn btn-ghost btn-sm">Sign In</a>
            <a href="#" class="btn btn-primary btn-sm">Sign Up</a>
        </div>
    </nav>
    
    <nav id="sidebarMenu" class="pt-3 pl-10 bg-light sidebar collapse">
        <div class="position-sticky pt-3 sidebar-sticky">
            <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" aria-current="page" href="/">
                <span data-feather="home" class="align-text-bottom"></span>
                🏠 Home
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="bikeroutes">
                <span data-feather="file" class="align-text-bottom"></span>
                🗺 Routes
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="//your links/route for page content">
                <span data-feather="edit" class="align-text-bottom"></span>
                //Links name
                </a>
            </li>
            </ul>
        </div>
    </nav>

    <div class="text-3xl font-bold pt-3 pl-100 flex"> {{ isset($heading) ? $heading : 'No header found' }}</div>
    <main class="flex-1 container mx-auto px-6  py-8">
        
        {{ $slot }}
    </main>

    <footer class="footer footer-center p-5 bg-base-300 text-base-content text-xs">
        <div>
            <p>© {{ date('Y') }} Two Borthers Tour - Built with Laravel</p>
        </div>
    </footer>
</body>

</html>