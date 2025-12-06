<!DOCTYPE html>
<html lang="en">
<head>
    <title>Aplikasi Perpustakaan - [NETRUNNER ACCESS]</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
   
    <style>
        /* ======================================= */
/* TEMA CYBERPUNK PERPUSTAKAAN */
/* ======================================= */

/* Warna-warna Cyberpunk */
:root {
    --cyber-dark: #0f0a1c;       /* Ungu gelap/hampir hitam */
    --cyber-background: #1e133c; /* Ungu gelap untuk kartu */
    --cyber-neon-cyan: #00ffff;  /* Cyan elektrik */
    --cyber-neon-pink: #ff00ff;  /* Magenta/pink neon */
    --cyber-text: #e0e0e0;       /* Teks abu-abu terang */
    --cyber-border: #3a2e5c;     /* Border ungu gelap */
}

/* Styling untuk keseluruhan body dan wrapper */
body {
    background-color: var(--cyber-dark); /* Latar belakang ungu sangat gelap */
    font-family: 'Consolas', 'Courier New', monospace; /* Font monospasi untuk kesan digital */
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    color: var(--cyber-text);
}

.wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    padding: 20px;
}

/* Styling untuk form login (login-card) */
.login-card {
    background-color: var(--cyber-background); /* Latar belakang kartu ungu gelap */
    padding: 3rem; 
    border-radius: 4px; /* Sudut tajam atau sedikit tumpul untuk kesan futuristik */
    width: 100%;
    max-width: 420px; 
    border: 2px solid var(--cyber-neon-cyan); /* Border Cyan Neon */
    /* Efek Glow Cyberpunk */
    box-shadow: 
        0 0 10px rgba(0, 255, 255, 0.5), /* Glow Cyan */
        0 0 20px rgba(255, 0, 255, 0.3); /* Glow Magenta */
}

/* Styling untuk judul */
.login-card h1 {
    text-align: center;
    margin-bottom: 2rem;
    color: var(--cyber-neon-pink); /* Judul Magenta Neon */
    font-weight: bold;
    text-shadow: 0 0 5px var(--cyber-neon-pink); /* Efek glow ringan pada teks */
    letter-spacing: 2px;
}

/* Styling untuk label */
.login-card label {
    display: block;
    margin-top: 1.5rem; 
    font-weight: 500;
    color: var(--cyber-neon-cyan); /* Label Cyan Neon */
    text-transform: uppercase;
}

/* Styling untuk input text/password */
.login-card input[type="text"],
.login-card input[type="password"] {
    display: block;
    width: 100%;
    padding: 0.8rem 1rem;
    font-size: 1rem;
    line-height: 1.5;
    color: var(--cyber-neon-cyan); /* Teks input Cyan */
    background-color: #0b0616; /* Latar belakang input yang lebih gelap */
    border: 1px solid var(--cyber-border);
    border-radius: 0; /* Sudut persegi */
}

/* Efek saat input difokuskan */
.login-card input:focus {
    border-color: var(--cyber-neon-pink); /* Border fokus Magenta Neon */
    outline: none;
    box-shadow: 0 0 10px rgba(255, 0, 255, 0.7); /* Efek glow saat fokus */
    background-color: #0b0616;
}

/* Styling untuk tombol Login */
.login-card button[type="submit"] {
    display: block;
    width: 100%;
    margin-top: 2.5rem;
    padding: 1rem 1rem;
    font-size: 1.1rem;
    border-radius: 4px;
    font-weight: bold;
    text-transform: uppercase;
    
    /* Tombol warna Magenta Neon */
    color: var(--cyber-dark); /* Teks gelap pada tombol terang */
    background-color: var(--cyber-neon-pink); 
    border: 2px solid var(--cyber-neon-pink);
    cursor: pointer;
    transition: all 0.2s ease-in-out;
}

/* Efek hover pada tombol */
.login-card button[type="submit"]:hover {
    /* Efek glow dan warna berubah ke Cyan saat hover */
    color: var(--cyber-neon-cyan); 
    background-color: var(--cyber-background);
    border-color: var(--cyber-neon-cyan);
    box-shadow: 0 0 15px var(--cyber-neon-cyan);
}
    </style>
</head>

<body> 
<div class="wrapper">
    <form class="login-card" action="{{ url('login') }}" method="post">
        @csrf
        <h1>[SILAHKAN LOGIN]</h1>

        <label>Username</label>
        <input type="text" name="username" placeholder="            USERNAME">

        <label>Password</label>
        <input type="password" name="password" placeholder="            PASSWORD">

        <button type="submit">LOGIN</button>
    </form>
</div>

</body>
</html>