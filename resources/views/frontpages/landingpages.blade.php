<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", sans-serif;
            background-color: #f5f7fb;
            min-height: 100vh;
            padding: 50px 40px;
        }

        h1 {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: #111;
            margin-bottom: 40px;
        }

        .product-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 230px;
            padding: 25px 20px;
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
        }

        .card img {
            width: 100%;
            height: 160px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .product-name {
            font-size: 1rem;
            font-weight: 600;
            color: #000;
            margin-bottom: 8px;
        }

        .product-price {
            font-size: 0.95rem;
            color: #333;
            font-weight: 500;
        }

        footer {
            text-align: center;
            font-size: 0.9rem;
            color: #777;
            margin-top: 60px;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>

    <div class="product-grid">
        @foreach ($products as $product)
            <div class="card">
                <img src="{{ asset('storage/' . $product->img) }}" alt="{{ $product->name }}">
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-price">Rp {{ number_format($product->price, 2, ',', '.') }}</div>
            </div>
        @endforeach
    </div>

    <footer>© 2025 Commerce</footer>
</body>
</html>
