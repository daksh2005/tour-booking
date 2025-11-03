@extends('layouts.app')

@section('title', 'Add New Tour')

@section('content')
<style>
    body {
        background: linear-gradient(120deg, #89f7fe, #66a6ff);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .form-container {
        background: white;
        border-radius: 20px;
        padding: 40px 50px;
        width: 100%;
        max-width: 520px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        text-align: center;
        color: #4a4ae6;
        margin-bottom: 25px;
        font-size: 1.8em;
    }

    label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 6px;
    }

    input, textarea {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid #ddd;
        border-radius: 10px;
        margin-bottom: 15px;
        font-size: 0.95em;
        transition: 0.3s;
    }

    input:focus, textarea:focus {
        border-color: #4a4ae6;
        outline: none;
        box-shadow: 0 0 6px rgba(74, 74, 230, 0.3);
    }

    textarea {
        resize: none;
        height: 80px;
    }

    button {
        width: 100%;
        background: linear-gradient(135deg, #42e695, #3bb2b8);
        color: white;
        font-weight: 600;
        font-size: 1em;
        border: none;
        border-radius: 12px;
        padding: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    button:hover {
        background: linear-gradient(135deg, #3bb2b8, #42e695);
        transform: scale(1.03);
    }

    a.back {
        display: inline-block;
        margin-top: 15px;
        color: #4a4ae6;
        font-weight: 500;
        text-decoration: none;
    }

    a.back:hover {
        text-decoration: underline;
    }

    /* Responsive Fix */
    @media (max-width: 600px) {
        .form-container {
            padding: 30px 25px;
            margin: 20px;
        }
        h1 {
            font-size: 1.5em;
        }
    }
</style>

<div class="form-container">
    <h1>➕ Add a New Tour</h1>

    <form action="{{ route('tours.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="name">Tour Name:</label>
        <input type="text" name="name" id="name" placeholder="e.g. Manali Adventure" required>

        <label for="location">Location:</label>
        <input type="text" name="location" id="location" placeholder="e.g. Himachal Pradesh" required>

        <label for="description">Description:</label>
        <textarea name="description" id="description" placeholder="Write a short description..." required></textarea>

        <label for="price">Price (₹):</label>
        <input type="number" name="price" id="price" placeholder="e.g. 5000" required>

        <label for="image">Upload Image:</label>
        <input type="file" name="image" id="image" accept="image/*">

        <button type="submit">✨ Add Tour</button>
    </form>

    <a href="{{ route('tours.index') }}" class="back">← Back to Tours</a>
</div>
@endsection


