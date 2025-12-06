<!DOCTYPE html>
<html>
<head>
    <title>DATA BUKU</title>
    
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

        a[href*="buku/add"] {
            color: var(--cyber-dark);
            background-color: var(--cyber-neon-cyan);
            border: 1px solid var(--cyber-neon-cyan);
        }

        a[href*="buku/add"]:hover {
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

        .pagination-container {
            display: flex;
            justify-content: center;
            padding: 20px 0;
        }

        .pagination {
            display: flex;
            padding-left: 0;
            list-style: none;
            border-radius: 0;
            background-color: var(--cyber-background);
            border: 1px solid var(--cyber-neon-pink);
        }

        .page-link {
            display: block;
            padding: 0.75rem 1rem;
            text-decoration: none;
            line-height: 1.25;
            background-color: var(--cyber-background);
            border: 1px solid transparent; 
            color: var(--cyber-neon-cyan);
            font-size: 0.9rem;
            font-weight: bold;
            transition: all 0.2s;
        }

        .page-item:not(.active):not(.disabled) .page-link:hover {
            color: var(--cyber-dark);
            background-color: var(--cyber-neon-cyan);
            border-color: var(--cyber-neon-cyan);
            box-shadow: 0 0 8px rgba(0, 255, 255, 0.7);
        }

        .page-item.active .page-link {
            color: var(--cyber-dark);
            background-color: var(--cyber-neon-pink); 
            border-color: var(--cyber-neon-pink);
            z-index: 1; 
            box-shadow: 0 0 10px rgba(255, 0, 255, 0.7);
        }

        .page-item.disabled .page-link {
            color: #4a3e68; 
            pointer-events: none;
            cursor: default;
            background-color: var(--cyber-input-bg);
        }

        .page-item:not(:first-child) .page-link {
            border-left-width: 0;
        }
    </style>
</head>
<body>
    <h1>DATA BUKU</h1>
    
    <a href="{{ url('buku/add') }}">
        <i class="fas fa-plus-circle" style="margin-right: 5px;"></i> Tambah Buku
    </a>
    <br/>
    
    <div class="container-table">
        <table class='buku-table'>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Kategori</th>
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
                        <td>{{ $row['Judul'] }}</td>
                        <td>{{ $row['Pengarang'] }}</td>
                        <td>{{ $optkategori[$row['Kategori']] ?? $row['Kategori'] }}</td>
                        <td>
                            <a href={{ url('buku/edit/'.$row['ID_Buku']) }}>[EDIT]</a>
                            <a href={{ url('buku/delete/'.$row['ID_Buku']) }}
                               onclick="return confirm('INITIATE DELETION PROTOCOL? Yakin?')">[DELETE]</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="pagination-container">
        {{ $query->links('vendor.pagination.mypage') }}
    </div>
    
    <br/>
    <a href="{{ url('perpus') }}" class="back-link">
        <i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Kembali
    </a>
    
</body>
</html>