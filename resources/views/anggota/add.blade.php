<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota - [DATA ENTRY]</title>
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

        /* <body> Styling */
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

        /* Judul Halaman */
        h1 {
            color: var(--cyber-neon-cyan);
            text-shadow: 0 0 5px var(--cyber-neon-cyan);
            text-transform: uppercase;
            margin-bottom: 25px;
            letter-spacing: 2px;
            font-size: 1.8rem;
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

        form input[type="text"],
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
        }

        ::placeholder {
            color: #4a3e68;
            opacity: 1; 
        }

        form input[type="text"]:focus,
        form select:focus {
            border-color: var(--cyber-neon-pink);
            outline: none;
            box-shadow: 0 0 8px rgba(255, 0, 255, 0.7);
            background-color: var(--cyber-input-bg);
        }

        input[type="hidden"] {
            display: none;
        }

        input[type="submit"] {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 25px;
            font-size: 1.1rem;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 4px;
            
            color: var(--cyber-dark); 
            background-color: var(--cyber-neon-pink); 
            border: 2px solid var(--cyber-neon-pink);
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }

        input[type="submit"]:hover {
            color: var(--cyber-neon-cyan); 
            background-color: var(--cyber-background);
            border-color: var(--cyber-neon-cyan);
            box-shadow: 0 0 15px var(--cyber-neon-cyan);
        }

        .error-container {
            width: 100%;
            max-width: 550px;
            background-color: #3b0000;
            border: 1px solid #ff0000;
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
    <h1>MASUKKAN DATA ANGGOTA</h1>

    @if ($errors->any())
        <div class="error-container">
            <ul>
                @foreach ($errors->all() as $error)
                    <li><i class="fas fa-exclamation-triangle" style="margin-right: 5px;"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div> 
    @endif

    <form action="{{ url('anggota/save') }}" method="post" accept-charset="utf-8">
        @csrf
        <input type="hidden" name="id" value="" />
        <input type="hidden" name="is_update" value="{{ $is_update }}" />

        <label for="nim">NIM</label>
        <input type="text" id="nim" name="nim" value="{{ old('nim') }}" size="50" maxlength="30" placeholder="MASUKKAN NOMOR INDUK MAHASISWA" />

        <label for="nama">NAMA</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" size="50" maxlength="150" placeholder="MASUKKAN NAMA LENGKAP" />

        <label for="progdi">PROGDI</label>
        <select name="progdi" id="progdi">
            @foreach ($optkategori as $key => $value)
                @if (old('progdi') == $key)
                    <option value="{{ $key }}" selected>{{ $value }}</option>
                @else
                    <option value="{{ $key }}">{{ $value }}</option>
                @endif
            @endforeach
        </select>

        <input type="submit" name="btn_simpan" value="Simpan" />
    </form>

    <a href="{{ url('anggota') }}" class="back-link">
        <i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Kembali ke Daftar
    </a>
</body>
</html>