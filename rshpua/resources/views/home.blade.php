<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - RSHP UNAIR</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fff;
            color: #222;
        }

        header{
            background-color: #e6efff ;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 50px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10%;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            margin-left: auto;
        }

        .nav-links a {
            text-decoration: none;
            color: #000;
            font-weight: 600;
            transition: color 0.5s;
        }

        .nav-links a:hover {
            color: #3a47a0;
        }

        .hero {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            padding: 40px 60px;
            position: relative;
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: 800;
            max-width: 700px;
            margin-top: 40px;
            line-height: 1.3;
        }

        .subtitle {
            max-width: 650px;
            margin-top: 20px;
            font-size: 1rem;
            line-height: 1.5;
            color: #333;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 600;
            display: inline-block;
        }

        .btn.darkblue {
            background-color: #3949ab;
            color: #fff;
        }

        .btn.yellow {
            background-color: #ffca28;
            color: #000;
        }

        .btn:hover {
            opacity: 0.9;
            transition: 0.3s;
        }

        .hero-image img {
            width: 500px;
            border-radius: 0 0 50% 50%;
            object-fit: cover;
        }
    </style>
</head>

<body>
    <header class="logo">
        <img src="/Pictures/Unair.png" alt="" height="100">        
    </header>

    <header class="navbar">
        <nav class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('struktur') }}">Struktur Organisasi</a>
            <a href="{{ route('layanan') }}">Layanan Umum</a>
            <a href="{{ route('visi') }}">Visi, Misi, dan Tujuan</a>
        </nav>
    </header>    
    
    <section class="hero">
        <h1>Rumah Sakit Hewan Pendidikan Universitas Airlangga</h1>
        <p class="subtitle">
        Rumah Sakit Hewan Pendidikan Universitas Airlangga berinovasi untuk selalu meningkatkan kualitas pelayanan, maka dari itu Rumah Sakit Hewan Pendidikan Universitas Airlangga mempunyai fitur pendaftaran online yang mempermudah untuk mendaftarkan hewan kesayangan anda.
        </p>

        <div class="hero.image">
            <img src="https://www.google.com/url?sa=i&url=https%3A%2F%2Fwww.kompasiana.com%2Fevenywisnu%2F67778205ed6415354c458b62%2Fmembedah-rumah-sakit-hewan-universitas-airlangga-dari-sejarah-berdirinya-hingga-pelayanan-yang-diberikan&psig=AOvVaw1c65PqzizWH3rnJw326M2m&ust=1760754940073000&source=images&cd=vfe&opi=89978449&ved=0CBUQjRxqFwoTCJiLlrmZqpADFQAAAAAdAAAAABAE">
        </div>

        <div class="action-buttons">
            <a href="login.php" class="btn darkblue">Login</a>
            <a href="pendaftaran-online.php" class="btn yellow">Pendaftaran Online</a>
        </div>
    </section>
</body>
</html>