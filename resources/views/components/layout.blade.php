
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

<body class="min-h-screen flex flex-col bg-base-200">
    <!-- Top Navigation -->
    <nav class="navbar bg-base-100 shadow-md">
        <div class="navbar-start">
            <a href="/" class="btn btn-ghost text-xl gap-2">
                <img src='svg/TBT_Logo.jpeg' alt="Two Brothers Tours Logo" class="w-10 h-10 rounded">
                <span class="hidden sm:inline">Two Brothers Tours</span>
            </a>
        </div>
        <div class="navbar-end gap-2">
            <a href="#" class="btn btn-ghost btn-sm">Sign In</a>
            <a href="#" class="btn btn-primary btn-sm">Sign Up</a>
        </div>
    </nav>

    <div class="flex flex-1">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-base-100 p-6 shadow-lg">
            <nav>
                <ul class="menu menu-vertical gap-2">
                    <li>
                        <a href="/" class="flex items-center gap-3">
                            <span class="text-xl">🏠</span>
                            <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <a href="/bikeroutes" class="flex items-center gap-3">
                            <span class="text-xl">🗺</span>
                            <span>Routes</span>
                        </a>
                    </li>
                    <li>
                        <a href="/tours" class="flex items-center gap-3">
                            <span class="text-xl">🚴</span>
                            <span>Tours</span>
                        </a>
                    </li>
                    <li>
                        <a href="/bookings" class="flex items-center gap-3">
                            <span class="text-xl">📅</span>
                            <span>Bookings</span>
                        </a>
                    </li>
                    <li>
                        <a href="/message-board" class="flex items-center gap-3">
                            <span class="text-xl">✉️</span>
                            <span>Message Board</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>
            <!-- Main Content -->
            <main class="flex-1 container mx-auto px-6 py-8">

                <div class="text-3xl font-bold pt-3 pl-62 flex"> {{ isset($heading) ? $heading : 'No header found' }}</div>
                <main class="flex-1 container mx-auto px-6  py-8">
                    
                    {{ $slot }}
            </main>
        </div>
    </div>

    <footer class="footer footer-center p-5 bg-base-300 text-base-content text-xs">
        <div>
            <p>© {{ date('Y') }} Two Borthers Tour - Built with Laravel</p>
        </div>
    </footer>
</body>

</html>