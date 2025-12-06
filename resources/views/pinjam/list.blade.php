<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Pinjam - [LOG INDEX]</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        
        :root {
            --cyber-dark: #0f0a1c;
            --cyber-background: #1e133c;
            --cyber-neon-cyan: #00ffff;
            --cyber-neon-pink: #ff00ff;
            --cyber-text: #e0e0e0;
            --cyber-border-dark: #3a2e5c;
            --cyber-input-bg: #0b0616;
        }

        body {
            background-color: var(--cyber-dark); 
            font-family: 'Consolas', 'Courier New', monospace;
            color: var(--cyber-text);
            padding: 30px;
            min-height: 100vh;
        }

        h1 {
            color: var(--cyber-neon-cyan);
            text-shadow: 0 0 5px var(--cyber-neon-cyan);
            text-transform: uppercase;
            margin-bottom: 25px;
            letter-spacing: 2px;
            font-size: 1.8rem;
        }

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

        a[href*="pinjam/add"] {
            color: var(--cyber-dark);
            background-color: var(--cyber-neon-cyan);
            border: 1px solid var(--cyber-neon-cyan);
        }

        a[href*="pinjam/add"]:hover {
            box-shadow: 0 0 10px var(--cyber-neon-cyan);
            background-color: #00e5e5;
        }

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

        table td {
            padding: 12px 10px;
            border-bottom: 1px solid var(--cyber-border-dark);
            color: var(--cyber-text);
        }

        table tr:hover {
            background-color: #2c1a52; 
        }

        table td:last-child {
            white-space: nowrap;
        }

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

        table td a[href*="delete"] {
            color: #ff5757; 
            text-decoration: none;
            transition: color 0.2s;
        }

        table td a[href*="delete"]:hover {
            color: #ff9999;
            text-shadow: 0 0 5px #ff5757;
        }

    </style>
</head>
<body>
    <h1>TRANSAKSI PINJAM</h1>
    
    <a href="{{ url('pinjam/add') }}">
        <i class="fas fa-handshake" style="margin-right: 5px;"></i> Tambah Pinjaman
    </a>
    <br/>
    
    <div class="container-table">
        <table class='pinjam-table'>
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID_Buku</th>
                    <th>ID_Anggota</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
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
                        <td>{{ $row['ID_Buku'] }}</td>
                        <td>{{ $row['ID_Anggota'] }}</td>
                        <td>{{ $row['tgl_pinjam'] }}</td>
                        <td>{{ $row['tgl_kembali'] }}</td>
                        <td>
                            <a href="{{ url('pinjam/edit/'.$row['ID_Pinjam']) }}">[EDIT]</a>
                            <a href="{{ url('pinjam/delete/'.$row['ID_Pinjam']) }}" onclick="return confirm('INITIATE DELETION PROTOCOL? Yakin?')">[DELETE]</a>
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
</body>
</html>