<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CitaRasa | Temukan Resep Favoritmu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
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
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid #edf0e9;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            color: #39734B;
            letter-spacing: -1px;
        }

        .logo span {
            color: #D6A65D;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            font-size: 14px;
            font-weight: 600;
            color: #536457;
        }

        .nav-links a:hover {
            color: #438454;
        }

        .login-btn {
            background: #39734B;
            color: white !important;
            padding: 11px 23px;
            border-radius: 9px;
        }

        .hero {
            padding: 55px 8%;
        }

        .hero-box {
            min-height: 460px;
            border-radius: 25px;
            overflow: hidden;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(19,42,27,.88), rgba(19,42,27,.12)),
                url('https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1800&q=85') center/cover;
        }

        .hero-content {
            color: white;
            padding: 65px;
            max-width: 650px;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,.18);
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 12px;
            margin-bottom: 22px;
            letter-spacing: 1px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(36px, 5vw, 57px);
            line-height: 1.18;
            margin-bottom: 20px;
        }

        .hero p {
            color: #e9efe9;
            line-height: 1.8;
            font-size: 15px;
            max-width: 470px;
            margin-bottom: 30px;
        }

        .primary-btn {
            display: inline-block;
            background: #A9C99C;
            color: #23442D;
            padding: 14px 25px;
            border-radius: 9px;
            font-weight: 700;
            font-size: 14px;
        }

        .section {
            padding: 45px 8%;
        }

        .section-heading {
            margin-bottom: 28px;
        }

        .section-heading small {
            color: #6D966F;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-size: 11px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            margin: 9px 0;
        }

        .section-heading p {
            color: #849087;
            font-size: 14px;
            line-height: 1.7;
        }

        .taste-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 15px;
        }

        .taste-option {
            display: block;
            cursor: pointer;
        }

        .taste-option input {
            display: none;
        }

        .taste-card {
            height: 100%;
            min-height: 165px;
            background: white;
            border: 1px solid #e8eee5;
            border-radius: 14px;
            padding: 22px 10px;
            text-align: center;
            transition: .2s;
        }

        .taste-option:hover .taste-card {
            border-color: #65956B;
            transform: translateY(-3px);
        }

        .taste-option input:checked + .taste-card {
            border-color: #65956B;
            background: #edf5e9;
            transform: translateY(-3px);
        }

        .taste-number {
            font-size: 29px;
            margin-bottom: 10px;
            color: #253D2D;
        }

        .taste-card h3 {
            font-size: 14px;
        }

        .taste-card p {
            font-size: 11px;
            color: #8A968C;
            margin-top: 5px;
        }

        .taste-action {
            margin-top: 23px;
        }

        .taste-action button {
            background: #39734B;
            border: none;
            color: white;
            padding: 14px 25px;
            border-radius: 9px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
        }

        .taste-action button:hover {
            background: #285D39;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
        }

        .category-card {
            background: white;
            border: 1px solid #E7ECE4;
            border-radius: 14px;
            padding: 25px 18px;
            transition: .2s;
        }

        .category-card:hover {
            border-color: #82A987;
            transform: translateY(-4px);
        }

        .category-card span {
            display: inline-block;
            color: #65956B;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .category-card h3 {
            font-size: 15px;
            margin-bottom: 8px;
        }

        .category-card p {
            color: #89938A;
            font-size: 12px;
            line-height: 1.6;
        }

        .recipe-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .recipe-card-link {
            display: block;
            border-radius: 15px;
            height: 100%;
            transition: .2s;
        }

        .recipe-card {
            background: white;
            border: 1px solid #e9eee7;
            border-radius: 15px;
            overflow: hidden;
            height: 100%;
            transition: .2s;
        }

        .recipe-card-link:hover .recipe-card {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(35,60,40,.09);
            border-color: #82A987;
        }

        .recipe-image {
            width: 100%;
            height: 215px;
            object-fit: cover;
            display: block;
            background: #edf1e9;
        }

        .image-fallback {
            width: 100%;
            height: 215px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf1e9;
            color: #67816a;
            font-size: 13px;
            text-align: center;
            padding: 15px;
        }

        .recipe-info {
            padding: 19px;
        }

        .recipe-tag {
            color: #57815E;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .recipe-info h3 {
            font-size: 18px;
            margin: 9px 0;
        }

        .recipe-info p {
            color: #89938A;
            font-size: 13px;
            line-height: 1.6;
        }

        .recipe-meta {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #edf0eb;
            padding-top: 14px;
            margin-top: 16px;
            font-size: 12px;
            color: #718075;
            gap: 10px;
        }

        .empty-state {
            background: white;
            border: 1px solid #e7ece4;
            border-radius: 14px;
            padding: 35px;
            color: #718075;
            text-align: center;
            line-height: 1.7;
        }

        .footer {
            background: #264A33;
            color: white;
            padding: 40px 8%;
            margin-top: 60px;
        }

        .footer p {
            color: #d4e0d3;
            font-size: 13px;
            margin-top: 10px;
        }

        @media(max-width: 900px) {
            .taste-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .category-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .recipe-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 18px 5%;
                flex-direction: column;
                gap: 17px;
            }

            .nav-links {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
                font-size: 12px;
            }

            .hero {
                padding: 25px 5%;
            }

            .hero-box {
                min-height: 430px;
            }

            .hero-content {
                padding: 30px;
            }

            .section {
                padding: 35px 5%;
            }

            .taste-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .category-grid,
            .recipe-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .recipe-image,
            .image-fallback {
                height: 145px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="{{ route('home') }}" class="logo">
        CitaRasa<span>.</span>
    </a>

    <nav class="nav-links">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="#rasa">Pilih Rasa</a>
        <a href="#kategori">Kategori</a>
        <a href="#resep">Resep</a>
        <a href="#" class="login-btn">Masuk</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-box">
        <div class="hero-content">
            <span class="hero-label">
                JELAJAHI KEKAYAAN KULINER INDONESIA
            </span>

            <h1>Temukan Masakan yang Sesuai dengan Cita Rasamu.</h1>

            <p>
                Bingung mau masak apa hari ini?
                Temukan inspirasi makanan, jajanan, dan minuman
                Indonesia berdasarkan rasa yang kamu sukai.
            </p>

            <a href="#rasa" class="primary-btn">
                Jelajahi Resep &nbsp; →
            </a>
        </div>
    </div>
</section>

<section class="section" id="rasa">
    <div class="section-heading">
        <small>REKOMENDASI BERDASARKAN RASA</small>
        <h2>Apa yang Ingin Kamu Rasakan?</h2>
        <p>
            Pilih satu atau beberapa rasa favoritmu untuk menemukan inspirasi masakan.
        </p>
    </div>

    {{-- Form diarahkan kembali ke bagian hasil rekomendasi --}}
    <form action="{{ route('home') }}#resep" method="GET">
        <div class="taste-grid">
            @foreach ($tastes as $index => $taste)
                <label class="taste-option">
                    <input
                        type="checkbox"
                        name="tastes[]"
                        value="{{ $taste->id }}"
                        {{ in_array((string) $taste->id, array_map('strval', $selectedTastes), true) ? 'checked' : '' }}
                    >

                    <div class="taste-card">
                        <div class="taste-number">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>

                        <h3>{{ $taste->name }}</h3>
                        <p>{{ $taste->description }}</p>
                    </div>
                </label>
            @endforeach
        </div>

        <div class="taste-action">
            <button type="submit">
                Temukan Rekomendasi →
            </button>
        </div>
    </form>
</section>

<section class="section" id="kategori">
    <div class="section-heading">
        <small>JELAJAHI KULINER</small>
        <h2>Beragam Pilihan Masakan</h2>
        <p>Dari hidangan utama hingga minuman khas Nusantara.</p>
    </div>

    <div class="category-grid">
        @forelse ($categories as $index => $category)
            <div class="category-card">
                <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <h3>{{ $category->name }}</h3>
                <p>{{ $category->description }}</p>
            </div>
        @empty
            <p>Belum ada kategori yang tersedia.</p>
        @endforelse
    </div>
</section>

<section class="section" id="resep">
    <div class="section-heading">
        <small>INSPIRASI HARI INI</small>

        @if (count($selectedTastes) > 0)
            <h2>Resep Sesuai Cita Rasamu</h2>
            <p>
                Berikut resep yang memiliki kecocokan dengan cita rasa pilihanmu.
            </p>
        @else
            <h2>Rekomendasi Resep</h2>
            <p>
                Beberapa inspirasi hidangan yang bisa kamu coba di rumah.
            </p>
        @endif
    </div>

    @if ($recipes->count() > 0)
        <div class="recipe-grid">
            @foreach ($recipes as $recipe)

                <a
                    href="{{ route('recipes.show', $recipe->slug) }}"
                    class="recipe-card-link"
                    aria-label="Lihat resep {{ $recipe->name }}"
                >
                    <article class="recipe-card">

                        @if ($recipe->image)
                            <img
                                class="recipe-image"
                                src="{{ asset($recipe->image) }}"
                                alt="Foto {{ $recipe->name }}"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >

                            <div class="image-fallback" style="display:none;">
                                Foto {{ $recipe->name }} belum dapat ditampilkan.
                            </div>
                        @else
                            <div class="image-fallback">
                                Foto {{ $recipe->name }} belum tersedia.
                            </div>
                        @endif

                        <div class="recipe-info">
                            <span class="recipe-tag">
                                {{ $recipe->category_name }}
                            </span>

                            <h3>{{ $recipe->name }}</h3>

                            <p>{{ $recipe->description }}</p>

                            <div class="recipe-meta">
                                <span>
                                    {{ $recipe->cooking_time ? $recipe->cooking_time . ' menit' : 'Waktu belum tersedia' }}
                                </span>

                                <span>
                                    {{ $recipe->difficulty ?: 'Belum tersedia' }}
                                </span>
                            </div>
                        </div>

                    </article>
                </a>

            @endforeach
        </div>
    @else
        <div class="empty-state">
            <h3>Belum ada resep yang cocok.</h3>

            <p>
                Coba pilih kombinasi rasa yang lain untuk menemukan
                inspirasi masakan Indonesia.
            </p>

            <br>

            <a href="{{ route('home') }}" class="primary-btn">
                Lihat Semua Resep
            </a>
        </div>
    @endif
</section>

<footer class="footer">
    <h2>CitaRasa.</h2>
    <p>Pilih Rasanya, Temukan Masakannya.</p>
    <p>© {{ date('Y') }} CitaRasa. Semua hak dilindungi.</p>
</footer>

</body>
</html>
