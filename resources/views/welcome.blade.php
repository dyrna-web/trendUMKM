<!DOCTYPE html>
<html>
<head>
    <title>Trend UMKM</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <!-- Icon (Font Awesome) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f06292, #f8bbd0, #ffe0e0);
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            transition: 0.3s;
            height: 200px; /* bisa disesuaikan */
            display: flex;
            align-items: flex-end;
            color: white;
            background-size: cover;
            background-position: center;
        }

        .card::before {
            /* [TAMBAH] overlay transparan agar tulisan terbaca */
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4); /* transparan hitam */
            z-index: 0;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        
        

        .card-body {
            pposition: relative;
            padding: 15px;
            z-index: 1;
        }

        .platform {
             font-size: 14px;
            color: #f0f0f0; /* putih supaya terbaca */
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
            background: #ff7a00;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .icon {
            margin-right: 5px;
        }
    </style>
</head>
<body>

<h1>🔥 Trending UMKM</h1>

<div class="container">
    @foreach ($trends as $trend)

        <div class="card" style="background-image: url('{{ asset('images/' . $trend['gambar_file']) }}');">

            <!-- GAMBAR RANDOM -->
            <img src="https://source.unsplash.com/300x200/?business,trend" alt="trend">

            <div class="card-body">

                <h2>{{ $trend['judul'] }}</h2>

                <p class="platform">
                    @if($trend['platform'] == 'TikTok')
                        <i class="fab fa-tiktok icon"></i>
                    @elseif($trend['platform'] == 'Instagram')
                        <i class="fab fa-instagram icon"></i>
                    @elseif($trend['platform'] == 'Pinterest')
                        <i class="fab fa-pinterest icon"></i>
                    @endif

                    {{ $trend['platform'] }}
                </p>

                <a href="{{ $trend['link'] }}" target="_blank" class="btn">
                    🔗 Lihat Trend
                </a>

            </div>
        </div>

    @endforeach
</div>

</body>
</html>