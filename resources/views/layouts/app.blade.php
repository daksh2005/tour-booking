<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tour Booking Platform')</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #9be1ff, #b4f2ff);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER / NAVBAR */
        header {
            background: linear-gradient(90deg, #ff9a9e, #fad0c4);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 14px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            border-radius: 0 0 15px 15px;
        }

        header .logo {
            font-weight: 700;
            font-size: 1.2em;
            color: #2b2b2b;
        }

        header .logo span {
            color: #3b3bd6;
            font-weight: 800;
        }

        nav a {
            margin: 0 12px;
            color: #2b2b2b;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        nav a:hover {
            color: #3b3bd6;
            text-decoration: underline;
        }

        /* MAIN CONTENT AREA */
        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 20px;
        }

        /* FOOTER */
        footer {
            background: linear-gradient(90deg, #fad0c4, #ff9a9e);
            color: #2b2b2b;
            text-align: center;
            padding: 10px 20px;
            font-size: 0.9em;
            font-weight: 500;
            border-radius: 15px 15px 0 0;
            box-shadow: 0 -4px 8px rgba(0, 0, 0, 0.1);
        }

        footer span {
            color: #3b3bd6;
            font-weight: 700;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                text-align: center;
            }
            nav a {
                display: inline-block;
                margin: 8px;
            }
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header>
        <div class="logo">🌍 <span>Tour Booking</span></div>
        <nav>
            <a href="{{ route('tours.index') }}">Home</a>
            <a href="{{ route('tours.create') }}">Add Tour</a>
            <a href="{{ route('bookings.index') }}">Bookings</a>
        </nav>
    </header>

    <!-- MAIN PAGE CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer>
        © 2025 <span>Tour Booking Platform</span> | Designed by <span>Daksh</span> 💫
    </footer>

</body>
</html>

