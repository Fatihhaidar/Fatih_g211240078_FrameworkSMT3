<!DOCTYPE html>
<html lang="en">
<head>
    <title>Aplikasi Perpustakaan Modern</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* ======================================= */
/* TEMA CYBERPUNK MENU UTAMA */
/* ======================================= */

/* Variabel Warna Cyberpunk */
:root {
    --cyber-dark: #0f0a1c;       /* Ungu gelap/hampir hitam (Background) */
    --cyber-neon-cyan: #00ffff;  /* Cyan elektrik (Aksen Utama) */
    --cyber-neon-pink: #ff00ff;  /* Magenta/pink neon (Aksen Sekunder) */
    --cyber-text: #e0e0e0;       /* Teks abu-abu terang */
    --cyber-border-dark: #3a2e5c;/* Border ungu gelap */
    --cyber-input-bg: #0b0616;   /* Background elemen yang lebih gelap */
}

/* <body> Styling */
body {
    background-color: var(--cyber-dark);
    font-family: 'Consolas', 'Courier New', monospace;
    color: var(--cyber-text);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    padding: 20px;
}

/* Container Utama */
.container {
    background-color: var(--cyber-input-bg); /* Menggunakan warna gelap untuk kontainer */
    padding: 40px 50px;
    border-radius: 4px;
    width: 100%;
    max-width: 650px; /* Ukuran yang lebih lebar untuk menu */
    border: 2px solid var(--cyber-neon-cyan);
    box-shadow: 
        0 0 15px rgba(0, 255, 255, 0.4), /* Glow Cyan */
        0 0 25px rgba(255, 0, 255, 0.2); /* Glow Magenta */
}

/* Judul Utama */
.container h2 {
    color: var(--cyber-neon-cyan);
    text-align: center;
    margin-bottom: 10px;
    font-size: 2.2rem;
    text-shadow: 0 0 8px rgba(0, 255, 255, 0.8);
    letter-spacing: 3px;
    text-transform: uppercase;
}

/* Subtitle */
.subtitle {
    color: var(--cyber-neon-pink);
    text-align: center;
    margin-bottom: 30px;
    font-size: 1rem;
    text-shadow: 0 0 3px var(--cyber-neon-pink);
}

/* Kotak Menu (Flex container) */
.menu-box {
    display: flex;
    flex-direction: column; /* Menu disusun vertikal */
    gap: 20px; /* Jarak antar item menu */
    margin-bottom: 40px;
}

/* Item Menu */
.menu-item {
    display: flex;
    align-items: center;
    padding: 20px 30px;
    text-decoration: none;
    font-size: 1.1rem;
    font-weight: bold;
    color: var(--cyber-neon-pink); /* Warna teks default Magenta */
    background-color: #1a0f30; /* Latar belakang item menu */
    border: 1px solid var(--cyber-neon-pink);
    border-radius: 2px;
    transition: all 0.3s ease-in-out;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* Efek Hover Item Menu */
.menu-item:hover {
    color: var(--cyber-dark); /* Teks menjadi gelap saat hover */
    background-color: var(--cyber-neon-cyan); /* Latar belakang berubah menjadi Cyan */
    border-color: var(--cyber-neon-cyan);
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.9); /* Efek glow yang kuat */
    transform: translateY(-2px); /* Sedikit naik */
}

/* Ikon di dalam Item Menu (Diatur di HTML) */
.menu-item i {
    font-size: 1.3rem;
}

/* Tombol Logout */
.logout-btn {
    display: block;
    width: 100%;
    text-align: center;
    padding: 15px;
    text-decoration: none;
    font-size: 1rem;
    font-weight: bold;
    color: var(--cyber-neon-cyan); /* Warna teks Cyan */
    background: none;
    border: 1px solid var(--cyber-neon-cyan);
    border-radius: 2px;
    transition: all 0.2s ease-in-out;
}

/* Efek Hover Tombol Logout */
.logout-btn:hover {
    color: var(--cyber-dark); /* Teks gelap */
    background-color: var(--cyber-neon-cyan);
    box-shadow: 0 0 10px var(--cyber-neon-cyan);
}
    </style>
</head>

<body>

<div class="container">

    <h2>Aplikasi Perpustakaan FTIK USM</h2>
    <p class="subtitle">Selamat datang! Silakan pilih menu untuk memulai:</p>

    <div class="menu-box">
        <a href="{{ url('buku') }}" class="menu-item"><i class="fas fa-book-open" style="margin-right: 12px;"></i> Kelola Data Buku</a>
        <a href="{{ url('anggota') }}" class="menu-item"><i class="fas fa-users" style="margin-right: 12px;"></i> Kelola Data Anggota</a>
        <a href="{{ url('pinjam') }}" class="menu-item"><i class="fas fa-exchange-alt" style="margin-right: 12px;"></i> Kelola Transaksi Pinjam</a>
    </div>

    <a href="{{ url('logout') }}" class="logout-btn">
        <i class="fas fa-sign-out-alt" style="margin-right: 8px;"></i> Logout
    </a>
</div>

</body>
</html>