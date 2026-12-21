
<!DOCTYPE html>
<html>
<head>
    <title>My Laravel Website</title>
</head>
<body>

    <header>
        <h1>My Laravel Website</h1>
        <nav>
            <a href="/about">About</a> |
            <a href="/equipment">Equipment</a>
        </nav>
    </header>

    <hr>

    <main>
        @yield('content')
    </main>

    <hr>

    <footer>
        <p>Copyright 2026 - My Laravel Website</p>
    </footer>

</body>
</html>
