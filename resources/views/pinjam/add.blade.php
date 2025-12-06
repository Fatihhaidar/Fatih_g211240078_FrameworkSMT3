<!DOCTYPE html>
<html>
<head>
    <title>Pinjam Buku - [INITIATE TRANSACTION]</title>
    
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
            --cyber-error: #ff5757;
        }

        body {
            background-color: var(--cyber-dark); 
            font-family: 'Consolas', 'Courier New', monospace;
            color: var(--cyber-text);
            padding: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        h2 {
            color: var(--cyber-neon-cyan);
            text-shadow: 0 0 5px var(--cyber-neon-cyan);
            text-transform: uppercase;
            margin-bottom: 25px;
            letter-spacing: 2px;
            font-size: 1.8rem;
        }

        .error-container {
            width: 100%;
            max-width: 550px;
            background-color: #3b0000;
            border: 1px solid var(--cyber-error);
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 4px;
            box-shadow: 0 0 8px rgba(255, 0, 0, 0.5);
        }

        .error-container ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .error-container li {
            color: #ff8080;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        form {
            background-color: var(--cyber-background);
            padding: 40px;
            border-radius: 4px;
            width: 100%;
            max-width: 550px;
            border: 2px solid var(--cyber-neon-pink);
            box-shadow: 
                0 0 10px rgba(255, 0, 255, 0.4),
                0 0 5px rgba(0, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        form label {
            display: block;
            color: var(--cyber-neon-cyan);
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        form > label:first-of-type {
             margin-top: 0;
        }

        form input[type="date"],
        form select {
            width: 100%;
            padding: 12px 15px;
            font-size: 1rem;
            color: var(--cyber-neon-cyan);
            background-color: var(--cyber-input-bg);
            border: 1px solid var(--cyber-border-dark);
            border-radius: 0;
            appearance: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            margin-bottom: 15px;
            box-sizing: border-box; 
        }

        form select option {
            background-color: var(--cyber-input-bg);
            color: var(--cyber-text);
        }

        form input[type="date"]:focus,
        form select:focus {
            border-color: var(--cyber-neon-pink);
            outline: none;
            box-shadow: 0 0 8px rgba(255, 0, 255, 0.7);
            background-color: var(--cyber-input-bg);
        }

        /* Grouping input baris */
        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
        }

        /* Tombol Simpan */
        input[type="submit"] {
            padding: 12px 25px;
            margin-top: 25px;
            font-size: 1rem;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 4px;
            
            color: var(--cyber-dark); 
            background-color: var(--cyber-neon-pink); 
            border: 2px solid var(--cyber-neon-pink);
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            width: 50%; 
            float: left;
        }

        input[type="submit"]:hover {
            color: var(--cyber-neon-cyan); 
            background-color: var(--cyber-background);
            border-color: var(--cyber-neon-cyan);
            box-shadow: 0 0 15px var(--cyber-neon-cyan);
        }

        /* Tombol Batal */
        input[type="reset"] {
            padding: 12px 25px;
            margin-top: 25px;
            font-size: 1rem;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 4px;
            
            color: var(--cyber-error); 
            background-color: transparent; 
            border: 2px solid var(--cyber-error);
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            width: 50%;
            float: left;
        }

        input[type="reset"]:hover {
            color: var(--cyber-dark);
            background-color: var(--cyber-error);
            box-shadow: 0 0 10px var(--cyber-error);
        }
        
        /* Clearfix untuk tombol float */
        .button-group::after {
            content: "";
            display: table;
            clear: both;
        }

        .back-link {
            display: inline-block;
            padding: 10px 15px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: bold;
            border-radius: 2px;
            transition: all 0.2s ease-in-out;
            text-transform: uppercase;
            letter-spacing: 1px;

            color: var(--cyber-neon-pink);
            background-color: transparent;
            border: 1px solid var(--cyber-neon-pink);
        }

        .back-link:hover {
            box-shadow: 0 0 10px var(--cyber-neon-pink);
            background-color: var(--cyber-neon-pink);
            color: var(--cyber-dark);
        }
    </style>
</head>
<body>
    <h2>FORM TRANSAKSI PINJAM</h2>

    @if ($errors->any())
        <div class="error-container">
            <ul>
                @foreach ($errors->all() as $error)
                    <li><i class="fas fa-exclamation-triangle" style="margin-right: 5px;"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div> 
    @endif

    <form action="{{ url('pinjam/save') }}" method="post" accept-charset="utf-8">
    @csrf
        <label for="ID_Anggota">ANGGOTA</label>
        <select name="ID_Anggota" id="ID_Anggota">
            <option value="">-- PILIH ANGGOTA --</option>
            @foreach ($optanggota as $key => $value)
                @if (old('ID_Anggota') == $key)
                <option value="{{ $key }}" selected>{{ $value }}</option>
                @else
                <option value="{{ $key }}">{{ $value }}</option>
                @endif
            @endforeach
        </select>

        <label for="ID_Buku">BUKU</label>
        <select name="ID_Buku" id="ID_Buku">
            <option value="">-- PILIH BUKU --</option>
            @foreach ($optbuku as $key => $value)
                @if (old('ID_Buku') == $key)
                <option value="{{ $key }}" selected>{{ $value }}</option>
                @else
                <option value="{{ $key }}">{{ $value }}</option>
                @endif
            @endforeach
        </select>

        <label for="tgl_pinjam">TGL. PINJAM</label>
        <input type="date" id="tgl_pinjam" name="tgl_pinjam" value="{{ old('tgl_pinjam') }}" />
        
        <label for="tgl_kembali">TGL. KEMBALI</label>
        <input type="date" id="tgl_kembali" name="tgl_kembali" value="{{ old('tgl_kembali') }}" />
        
        <div class="button-group">
            <input type="submit" name="btn_simpan" value="Simpan Transaksi" />
            <input type="reset" name="btn_batal" value="Batal" />
        </div>
    </form>
    
    <a href="{{ url('perpus') }}" class="back-link">
        <i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Kembali
    </a>
</body>
</html>