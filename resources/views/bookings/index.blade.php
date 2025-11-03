<!DOCTYPE html>
<html>
<head>
    <title>📋 All Bookings - Admin Dashboard</title>
    <style>
        body {
            font-family: Poppins, sans-serif;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            color: #333;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #444;
            margin-bottom: 30px;
        }
        .container {
            width: 90%;
            margin: auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 20px;
        }
        .search-bar {
            text-align: center;
            margin-bottom: 15px;
        }
        .search-bar input {
            width: 60%;
            padding: 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 15px;
            overflow: hidden;
        }
        th, td {
            padding: 12px 20px;
            text-align: center;
        }
        th {
            background: linear-gradient(to right, #ff9a9e, #fad0c4);
            color: #fff;
            text-transform: uppercase;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background: #fff0f5;
        }
        .btn-delete {
            background: #ff4b5c;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 6px 10px;
            cursor: pointer;
        }
        .btn-delete:hover {
            background: #ff1e40;
        }
        .success {
            background: linear-gradient(to right, #a8ff78, #78ffd6);
            padding: 10px;
            border-radius: 8px;
            color: #155724;
            font-weight: 600;
            text-align: center;
            margin-bottom: 15px;
        }
        a.back {
            display: block;
            width: fit-content;
            margin: 30px auto;
            text-decoration: none;
            background: #ff758c;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
        }
        a.back:hover {
            background: #ff7eb3;
        }
    </style>
</head>
<body>
    <h1>📋 All Tour Bookings</h1>

    <div class="container">
        {{-- ✅ Success Message --}}
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        {{-- 🔍 Search Bar --}}
        <div class="search-bar">
            <form method="GET" action="{{ route('bookings.index') }}">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name or email...">
            </form>
        </div>

        {{-- 🧾 Bookings Table --}}
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tour Name</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Booking Date</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>
                        <td>{{ $booking->tour->name ?? 'N/A' }}</td>
                        <td>{{ $booking->customer_name }}</td>
                        <td>{{ $booking->customer_email }}</td>
                        <td>{{ $booking->booking_date }}</td>
                        <td>{{ $booking->created_at->format('d M Y') }}</td>
                        <td>
                            <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this booking?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No bookings found yet 😢</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('tours.index') }}" class="back">⬅ Back to Tours</a>
    </div>
</body>
</html>
