<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $recipe->name }} | CitaRasa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #FAFBF7;
            color: #253D2D;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            min-height: 82px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
            border-bottom: 1px solid #edf0e9;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            color: #39734B;
        }

        .logo span {
            color: #D6A65D;
        }

        .back-link {
            font-size: 14px;
            color: #55745C;
            font-weight: 600;
        }

        .back-link:hover {
            color: #D6A65D;
        }

        .container {
            max-width: 1050px;
            margin: 45px auto;
            padding: 0 25px;
        }

        .breadcrumb {
            color: #839087;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .recipe-header {
            margin-bottom: 28px;
        }

        .category {
            color: #67916B;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 5vw, 45px);
            margin: 12px 0;
        }

        .description {
            color: #7E8A80;
            line-height: 1.8;
            max-width: 750px;
            font-size: 15px;
        }

        .recipe-image {
            width: 100%;
            height: 390px;
            object-fit: cover;
            object-position: center;
            border-radius: 18px;
            background: #edf1e9;
            margin-bottom: 25px;
            display: block;
        }

        .image-fallback {
            width: 100%;
            min-height: 250px;
            background: #edf1e9;
            border: 1px dashed #b9cbb8;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #67816a;
            font-size: 14px;
            margin-bottom: 25px;
            text-align: center;
            padding: 20px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 35px;
        }

        .meta-card {
            background: white;
            border: 1px solid #e7ece4;
            border-radius: 12px;
            padding: 20px;
        }

        .meta-card small {
            display: block;
            color: #89948B;
            margin-bottom: 7px;
            font-size: 12px;
        }

        .meta-card strong {
            font-size: 15px;
        }

        .taste-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 15px;
        }

        .taste-tag {
            background: #EDF5E9;
            color: #47764D;
            border-radius: 30px;
            padding: 8px 14px;
            font-size: 12px;
            font-weight: 600;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 0.85fr 1.4fr;
            gap: 25px;
            margin-top: 35px;
            align-items: start;
        }

        .content-card {
            background: white;
            border: 1px solid #e7ece4;
            border-radius: 15px;
            padding: 28px;
        }

        .content-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            margin-bottom: 22px;
        }

        .ingredient-list {
            list-style: none;
        }

        .ingredient-list li {
            padding: 13px 0;
            border-bottom: 1px solid #edf0eb;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
        }

        .ingredient-list li:last-child {
            border-bottom: none;
        }

        .quantity {
            color: #67916B;
            font-weight: 700;
            text-align: right;
        }

        .step-list {
            list-style: none;
            counter-reset: step;
        }

        .step-list li {
            counter-increment: step;
            position: relative;
            padding: 0 0 23px 48px;
            margin-bottom: 20px;
            border-bottom: 1px solid #edf0eb;
            color: #667369;
            font-size: 14px;
            line-height: 1.8;
        }

        .step-list li:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .step-list li::before {
            content: counter(step);
            position: absolute;
            left: 0;
            top: 0;
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #EDF5E9;
            color: #47764D;
            font-weight: 700;
        }

        .empty-message {
            color: #89948B;
            font-size: 13px;
            line-height: 1.7;
        }

        .footer {
            background: #264A33;
            color: white;
            padding: 35px 8%;
            margin-top: 65px;
        }

        .footer p {
            color: #d4e0d3;
            font-size: 13px;
            margin-top: 9px;
        }

        @media(max-width: 700px) {
            .navbar {
                padding: 18px 5%;
                min-height: 70px;
            }

            .logo {
                font-size: 23px;
            }

            .container {
                margin-top: 30px;
            }

            .recipe-image,
            .image-fallback {
                height: 250px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .meta-grid {
                grid-template-columns: 1fr;
            }

            .content-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="{{ route('home') }}" class="logo">
        CitaRasa<span>.</span>
    </a>

    <a href="{{ route('home') }}" class="back-link">
        ← Kembali ke Beranda
    </a>
</header>

<main class="container">

    <div class="breadcrumb">
        Beranda / Resep / {{ $recipe->name }}
    </div>

    <section class="recipe-header">
        <span class="category">{{ $recipe->category_name }}</span>

        <h1>{{ $recipe->name }}</h1>

        <p class="description">
            {{ $recipe->description }}
        </p>

        <div class="taste-tags">
            @forelse ($recipeTastes as $taste)
                <span class="taste-tag">{{ $taste }}</span>
            @empty
                <span class="empty-message">
                    Belum ada informasi cita rasa.
                </span>
            @endforelse
        </div>
    </section>

    {{-- FOTO RESEP --}}
    @if ($recipe->image)
        <img
            class="recipe-image"
            src="{{ asset($recipe->image) }}"
            alt="Foto {{ $recipe->name }}"
            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
        >

        <div class="image-fallback" style="display: none;">
            Foto {{ $recipe->name }} tidak dapat ditampilkan.
        </div>
    @else
        <div class="image-fallback">
            Foto {{ $recipe->name }} belum tersedia.
        </div>
    @endif

    {{-- INFORMASI RESEP --}}
    <section class="meta-grid">

        <div class="meta-card">
            <small>Waktu Memasak</small>
            <strong>
                {{ $recipe->cooking_time ?: 'Belum tersedia' }}
            </strong>
        </div>

        <div class="meta-card">
            <small>Tingkat Kesulitan</small>
            <strong>
                {{ $recipe->difficulty ?: 'Belum tersedia' }}
            </strong>
        </div>

        <div class="meta-card">
            <small>Jumlah Porsi</small>
            <strong>
                {{ $recipe->servings ? $recipe->servings . ' porsi' : 'Belum tersedia' }}
            </strong>
        </div>

    </section>

    {{-- BAHAN DAN LANGKAH MEMASAK --}}
    <section class="content-grid">

        <div class="content-card">
            <h2>Bahan-Bahan</h2>

            @if ($ingredients->count() > 0)
                <ul class="ingredient-list">
                    @foreach ($ingredients as $ingredient)
                        <li>
                            <span>{{ $ingredient->name }}</span>

                            <span class="quantity">
                                {{ $ingredient->quantity }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="empty-message">
                    Daftar bahan untuk resep ini belum tersedia.
                </p>
            @endif
        </div>

        <div class="content-card">
            <h2>Langkah Memasak</h2>

            @if ($steps->count() > 0)
                <ol class="step-list">
                    @foreach ($steps as $step)
                        <li>
                            {{ $step->instruction }}
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="empty-message">
                    Langkah memasak untuk resep ini belum tersedia.
                </p>
            @endif
        </div>

    </section>

</main>

<footer class="footer">
    <div class="logo" style="color: white;">
        CitaRasa<span>.</span>
    </div>

    <p>
        Pilih Rasanya, Temukan Masakannya.
    </p>

    <p>
        © {{ date('Y') }} CitaRasa. Semua hak dilindungi.
    </p>
</footer>

</body>
</html>
