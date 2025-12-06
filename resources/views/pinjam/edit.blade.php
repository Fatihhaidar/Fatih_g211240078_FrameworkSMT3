<!DOCTYPE html>
<html>
<head>
    <title>Edit Pinjaman</title>
    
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
            --cyber-success: #00ff80; 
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
            color: var(--cyber-neon-pink);
            text-shadow: 0 0 5px var(--cyber-neon-pink);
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

        input[type="submit"] {
            padding: 12px 25px;
            margin-top: 25px;
            font-size: 1rem;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 4px;
            
            color: var(--cyber-dark); 
            background-color: var(--cyber-neon-cyan); 
            border: 2px solid var(--cyber-neon-cyan);
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            width: 50%;
            float: left;
        }

        input[type="submit"]:hover {
            color: var(--cyber-dark); 
            background-color: #00e5e5; 
            border-color: #00e5e5;
            box-shadow: 0 0 15px var(--cyber-neon-cyan);
        }

        .back-link {
            display: block;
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
            text-align: center;
            text-decoration: none;
            box-sizing: border-box;
        }

        .back-link:hover {
            color: var(--cyber-dark);
            background-color: var(--cyber-error);
            box-shadow: 0 0 10px var(--cyber-error);
        }
        
        .button-group::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>

@if ($errors->any())
    <div class="error-container">
        <ul>
            @foreach ($errors->all() as $error)
                <li><i class="fas fa-exclamation-triangle" style="margin-right: 5px;"></i> {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<h2>EDIT DATA PINJAMAN</h2>

<form action="{{ url('pinjam/save') }}" method="post">
    @csrf
    
    <input type="hidden" name="id" value="{{ $row->ID_Pinjam }}" />
    <input type="hidden" name="is_update" value="1" />

    <label for="ID_Anggota">ANGGOTA</label>
    <select name="ID_Anggota" id="ID_Anggota">
        <option value="">-- PILIH ANGGOTA --</option>
        @foreach ($optanggota as $key => $value)
            <option value="{{ $key }}" {{ (old('ID_Anggota', $row->ID_Anggota) == $key) ? 'selected' : '' }}>{{ $value }}</option>
        @endforeach
    </select>

    <label for="ID_Buku">BUKU</label>
    <select name="ID_Buku" id="ID_Buku">
        <option value="">-- PILIH BUKU --</option>
        @foreach ($optbuku as $key => $value)
            <option value="{{ $key }}" {{ (old('ID_Buku', $row->ID_Buku) == $key) ? 'selected' : '' }}>{{ $value }}</option>
        @endforeach
    </select>

    <label for="tgl_pinjam">TGL. PINJAM</label>
    <input type="date" id="tgl_pinjam" name="tgl_pinjam" value="{{ old('tgl_pinjam', $row->tgl_pinjam) }}">

    <label for="tgl_kembali">TGL. KEMBALI</label>
    <input type="date" id="tgl_kembali" name="tgl_kembali" value="{{ old('tgl_kembali', $row->tgl_kembali) }}">

    <div class="button-group">
        <input type="submit" value="UPDATE DATA">
        <a href="{{ url('pinjam') }}" class="back-link">BATAL</a>
    </div>
</form>

</body>
</html>