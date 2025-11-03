<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌍 Explore Beautiful Tours</title>
    <style>
        /* 🌈 Base Styles */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #a1c4fd, #c2e9fb);
            margin: 0;
            padding: 0;
            color: #222;
            transition: background 0.5s ease, color 0.5s ease;
        }

        /* 🌐 Navbar */
        nav {
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav h2 {
            font-size: 1.6em;
            margin: 0;
            letter-spacing: 1px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 25px;
            margin: 0;
            padding: 0;
        }

        nav ul li a {
            text-decoration: none;
            color: white;
            font-weight: 500;
            transition: color 0.3s ease, transform 0.3s ease;
        }

        nav ul li a:hover {
            color: #ffd6ff;
            transform: scale(1.1);
        }

        /* 🏔️ Page Heading */
        h1 {
            text-align: center;
            font-size: 2.6em;
            margin: 50px 0 40px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
        }

        /* 🧱 Grid Layout */
        .tour-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 60px;
        }

        /* 🧳 Tour Card */
        .tour {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .tour:hover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: 0 12px 25px rgba(0,0,0,0.2);
        }

        /* 🖼️ Image */
        .tour img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        /* 📜 Tour Content */
        .tour-content {
            padding: 20px;
            text-align: center;
        }

        .tour h2 {
            font-size: 1.4em;
            margin-bottom: 10px;
        }

        .tour p {
            font-size: 0.95em;
            margin-bottom: 8px;
            color: #444;
        }

        /* ✈️ Button */
        a.button {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 25px;
            border-radius: 25px;
            background: linear-gradient(135deg, #ff7eb3, #ff758c);
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        a.button:hover {
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            transform: scale(1.05);
        }

        /* ✅ Success Message */
        .success-message {
            background: linear-gradient(to right, #a8ff78, #78ffd6);
            color: #155724;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 25px;
            font-weight: 600;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* 🌙 Dark Mode */
        @media (prefers-color-scheme: dark) {
            body {
                background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
                color: #f2f2f2;
            }

            nav {
                background: linear-gradient(135deg, #232526, #414345);
            }

            .tour {
                background: rgba(30, 30, 30, 0.8);
                box-shadow: 0 8px 25px rgba(0,0,0,0.4);
            }

            .tour-content p {
                color: #ccc;
            }

            a.button {
                background: linear-gradient(135deg, #00c6ff, #0072ff);
            }

            a.button:hover {
                background: linear-gradient(135deg, #4facfe, #00f2fe);
            }

            .success-message {
                background: linear-gradient(to right, #00b09b, #96c93d);
                color: #fff;
            }

            /* 🔍 Filter Form */
.filter-form {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
    margin-bottom: 40px;
}

.filter-form input {
    padding: 10px 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    width: 200px;
    font-size: 1em;
    transition: border-color 0.3s ease;
}

.filter-form input:focus {
    border-color: #764ba2;
    outline: none;
}

.filter-form button {
    padding: 10px 20px;
    border: none;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

.filter-form button:hover {
    background: linear-gradient(135deg, #6b73ff, #000dff);
    transform: scale(1.05);
}

.filter-form .reset {
    background: linear-gradient(135deg, #ff9a9e, #fad0c4);
    color: #222;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.filter-form .reset:hover {
    background: linear-gradient(135deg, #ff758c, #ff7eb3);
    color: white;
}

        }
    </style>
</head>
<body>
    {{-- 🌐 Navbar --}}
    <nav>
        <h2>🌍 Tour Booking</h2>
        <ul>
            <li><a href="{{ route('tours.index') }}">Home</a></li>
            <li><a href="{{ route('tours.create') }}">Add Tour</a></li>
            <li><a href="{{ route('bookings.index') }}">Bookings</a></li>
        </ul>
    </nav>

    {{-- ✅ Success Message --}}
    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <h1>Explore Beautiful Tours ✨</h1>

    {{-- 🔍 Search & Filter Form --}}
<form method="GET" action="{{ route('tours.index') }}" class="filter-form">
    <input type="text" name="search" placeholder="Search by tour name or location..." value="{{ request('search') }}">
    <input type="number" name="min_price" placeholder="Min Price ₹" value="{{ request('min_price') }}">
    <input type="number" name="max_price" placeholder="Max Price ₹" value="{{ request('max_price') }}">
    <button type="submit">Search 🔎</button>
    <a href="{{ route('tours.index') }}" class="reset">Reset</a>
</form>


    {{-- ✅ Tours Grid --}}
    <div class="tour-container">
        @foreach ($tours as $tour)
            <div class="tour">
                @if($tour->image)
                    <img src="{{ asset('storage/' . $tour->image) }}" alt="{{ $tour->name }}">
                @else
                    <img src="{{ asset('images/default-tour.jpg') }}" alt="No image available">
                @endif
                <div class="tour-content">
                    <h2>{{ $tour->name }}</h2>
                    <p>{{ Str::limit($tour->description, 100) }}</p>
                    <p><strong>📍 Location:</strong> {{ $tour->location }}</p>
                    <p><strong>💰 Price:</strong> ₹{{ $tour->price }}</p>
                    <a href="{{ route('bookings.create', $tour->id) }}" class="button">Book Now ✈️</a>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>




