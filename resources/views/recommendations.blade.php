<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Resep | CitaRasa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f8f2;
            color: #243b2e;
            margin: 0;
            padding: 40px 8%;
        }

        h1 {
            font-size: 36px;
        }

        .recipe-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-top: 30px;
        }

        .recipe-card {
            background: white;
            border: 1px solid #e5e5dc;
            border-radius: 16px;
            overflow: hidden;
            padding-bottom: 20px;
        }

        .recipe-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .recipe-content {
            padding: 18px;
        }

        .recipe-content h2 {
            margin-top: 0;
        }

        .recipe-content p {
            color: #777;
            line-height: 1.6;
        }

        .empty {
            background: white;
            padding: 24px;
            border-radius: 12px;
        }

        a {
            color: #36734f;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <a href="/">← Kembali ke Beranda</a>

    <h1>Resep Pilihanmu</h1>
    <p>Berikut inspirasi masakan berdasarkan cita rasa yang kamu pilih.</p>

    @if ($recipes->isEmpty())
        <div class="empty">
            <h3>Belum ada resep yang cocok.</h3>
            <p>Coba pilih kombinasi rasa lainnya, ya!</p>
        </div>
    @else
        <div class="recipe-list">
            @foreach ($recipes as $recipe)
                <div class="recipe-card">

                    @if ($recipe->image)
                        <img src="{{ asset('storage/' . $recipe->image) }}"
                             alt="{{ $recipe->name }}">
                    @endif

                    <div class="recipe-content">
                        <h2>{{ $recipe->name }}</h2>

                        <p>{{ $recipe->description }}</p>

                        <p>
                            Waktu memasak:
                            {{ $recipe->cooking_time ?? '-' }} menit
                        </p>

                        <p>
                            Tingkat kesulitan:
                            {{ $recipe->difficulty }}
                        </p>

                        <p>
                            Porsi:
                            {{ $recipe->servings }}
                        </p>
                    </div>

                </div>
            @endforeach
        </div>
    @endif

</body>
</html>
