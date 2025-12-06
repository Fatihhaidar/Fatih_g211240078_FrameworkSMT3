<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Anggota - [DATA HARVEST]</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* ======================================= */
        /* TEMA CYBERPUNK DAFTAR ANGGOTA */
        /* ======================================= */

        /* Variabel Warna Cyberpunk */
        :root {
            --cyber-dark: #0f0a1c;       /* Ungu gelap/hampir hitam (Background) */
            --cyber-background: #1e133c; /* Ungu gelap untuk kontainer */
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
            padding: 30px;
            min-height: 100vh;
        }
        
        /* Judul Halaman */
        h1 {
            color: var(--cyber-neon-cyan);
            text-shadow: 0 0 5px var(--cyber-neon-cyan);
            text-transform: uppercase;
            margin-bottom: 25px;
            letter-spacing: 2px;
            font-size: 1.8rem;
        }

        /* ---------------------------------- */
        /* 1. Tautan Tambah/Kembali */
        /* ---------------------------------- */

        /* Tautan Umum */
        body > a {
            display: inline-block;
            padding: 10px 15px;
            margin-bottom: 20px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: bold;
            border-radius: 2px;
            transition: all 0.2s ease-in-out;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Tautan Tambah Anggota (Aksen Cyan) */
        a[href*="anggota/add"] {
            color: var(--cyber-dark);
            background-color: var(--cyber-neon-cyan);
            border: 1px solid var(--cyber-neon-cyan);
        }

        a[href*="anggota/add"]:hover {
            box-shadow: 0 0 10px var(--cyber-neon-cyan);
            background-color: #00e5e5;
        }

        /* Tautan Kembali (Aksen Pink/Magenta) */
        a[href*="perpus"] {
            color: var(--cyber-neon-pink);
            background-color: transparent;
            border: 1px solid var(--cyber-neon-pink);
            margin-top: 20px;
        }

        a[href*="perpus"]:hover {
            box-shadow: 0 0 10px var(--cyber-neon-pink);
            background-color: var(--cyber-neon-pink);
            color: var(--cyber-dark);
        }

        /* ---------------------------------- */
        /* 2. Styling Tabel */
        /* ---------------------------------- */

        .container-table {
            background-color: var(--cyber-background);
            padding: 20px;
            border: 1px solid var(--cyber-neon-cyan);
            border-radius: 4px;
            box-shadow: 0 0 10px rgba(0, 255, 255, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--cyber-background);
            border: none;
        }

        /* Header Tabel */
        table th {
            background-color: var(--cyber-input-bg);
            color: var(--cyber-neon-cyan);
            padding: 15px 10px;
            text-align: left;
            border-bottom: 2px solid var(--cyber-neon-cyan);
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        /* Baris Data */
        table td {
            padding: 12px 10px;
            border-bottom: 1px solid var(--cyber-border-dark);
            color: var(--cyber-text);
        }

        /* Efek Hover Baris */
        table tr:hover {
            background-color: #2c1a52; 
        }

        /* Kolom Aksi */
        table td:last-child {
            white-space: nowrap;
        }

        /* ---------------------------------- */
        /* 3. Tautan Aksi (Edit/Delete) */
        /* ---------------------------------- */

        /* Tautan Aksi Edit */
        table td a[href*="edit"] {
            color: var(--cyber-neon-pink);
            text-decoration: none;
            margin-right: 15px;
            transition: color 0.2s;
        }

        table td a[href*="edit"]:hover {
            color: #ff80ff;
            text-shadow: 0 0 5px var(--cyber-neon-pink);
        }

        /* Tautan Aksi Delete */
        table td a[href*="delete"] {
            color: #ff5757; 
            text-decoration: none;
            transition: color 0.2s;
        }

        table td a[href*="delete"]:hover {
            color: #ff9999;
            text-shadow: 0 0 5px #ff5757;
        }

        /* ---------------------------------- */
        /* 4. Paginasi */
        /* ---------------------------------- */
        .pagination-info {
            text-align: center;
            margin-top: 20px;
            color: var(--cyber-text);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <h1>DATA ANGGOTA</h1>
    
    <a href="{{ url('anggota/add') }}">
        <i class="fas fa-user-plus" style="margin-right: 5px;"></i> Tambah Anggota
    </a>
    <br/>
    
    <div class="container-table">
        <table class='anggota-table'>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nim</th>
                    <th>Nama</th>
                    <th>Progdi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $no = 0;
                @endphp
                @foreach($query as $row)
                    @php
                        $no++;
                    @endphp
                    <tr>
                        <td>{{ $no }}</td>
                        <td>{{ $row['nim'] }}</td>
                        <td>{{ $row['nama'] }}</td>
                        <td>{{ $row['progdi'] }}</td>
                        <td>
                            <a href={{ url('anggota/edit/'.$row['ID_Anggota']) }}>[EDIT]</a>
                            <a href={{ url('anggota/delete/'.$row['ID_Anggota']) }}
                               onclick="return confirm('INITIATE DELETION PROTOCOL? Yakin?')">[DELETE]</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <br/>
    <a href="{{ url('perpus') }}" class="back-link">
        <i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Kembali
    </a>
    
    <p class="pagination-info">{{ $query->links('vendor.pagination.mypage') }}</p>
</body>
</html>