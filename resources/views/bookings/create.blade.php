<!DOCTYPE html>
<html>
<head>
    <title>Book Your Tour - {{ $tour->name }}</title>
    <style>
        body {
            font-family: Poppins, sans-serif;
            background: linear-gradient(to right, #89f7fe, #66a6ff);
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 25px;
            text-align: center;
        }
        h1 {
            color: #0078ff;
        }
        label {
            display: block;
            text-align: left;
            font-weight: 600;
            margin-top: 10px;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-top: 5px;
        }
        button {
            background: #66a6ff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            margin-top: 20px;
            cursor: pointer;
        }
        button:hover {
            background: #89f7fe;
        }
        .error {
            color: #d9534f;
            font-size: 14px;
            margin-top: 10px;
        }
        a.back {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #0078ff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧳 Book Your Tour</h1>
        <h2>{{ $tour->name }}</h2>
        <p><strong>Location:</strong> {{ $tour->location }}</p>
        <p><strong>Price:</strong> ₹{{ $tour->price }}</p>

        {{-- Display validation errors --}}
        @if ($errors->any())
            <div class="error">
                <ul style="list-style: none; padding: 0;">
                    @foreach ($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Booking Form --}}
        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf
            <input type="hidden" name="tour_id" value="{{ $tour->id }}">

            <label for="customer_name">Your Name</label>
            <input type="text" name="customer_name" id="customer_name" required>

            <label for="customer_email">Your Email</label>
            <input type="email" name="customer_email" id="customer_email" required>

            <label for="booking_date">Booking Date</label>
            <input type="date" name="booking_date" id="booking_date" required>

            <button type="submit">Confirm Booking ✈️</button>
        </form>

        <a href="{{ route('tours.index') }}" class="back">⬅ Back to Tours</a>
    </div>
</body>
</html>

