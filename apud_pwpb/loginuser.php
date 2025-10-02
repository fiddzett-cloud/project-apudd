<!DOCTYPE html>
<html>
<head>
    <title>Surgere Incipere - Landing Page Sepatu</title>
</head>
<body>
<style>
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background: linear-gradient(135deg, #007CF0, #58aeff, #ffffff);
    color: rgb(0, 0, 0);
    min-height: 100vh;
}

/* Navbar */
.navbar {
    background-color: rgb(255, 255, 255);
    color: rgb(0, 0, 0);
    font-family: 'Times New Roman', Times, serif;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 50px;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 5px rgba(0,0,0,0.3);
}

.navbar-logo {
    display: flex;
    align-items: center;
    font-weight: bold;
    font-size: 1.4rem;
    letter-spacing: 2px;
}

.navbar-logo img {
   
    margin-right: 12px;
    width: 50px;
}

.navbar-links a {
    color: rgb(0, 0, 0);
    text-decoration: none;
    margin-left: 25px;
    font-weight: 600;
    transition: color 0.3s ease;
}

.navbar-links a:hover {
    color: #ff6600;
}

/* Kotak login (form) */
.kotak_login {
    background: white;
    width: 450px;
    margin: 80px auto;
    padding: 20px 30px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    border-radius: 12px;
}

.tulisan_login {
    font-size: 24px;
    font-weight: 700;
    text-align: center;
    margin-bottom: 25px;
    color: #222;
}

label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
    color: #555;
}

.form_login {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: 1.8px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    transition: border-color 0.3s ease;
}

.form_login:focus {
    border-color: #000000;
    outline: none;
}

.tombol_login {
    width: 100%;
    background: #007cf0;
    border: none;
    padding: 14px;
    border-radius: 8px;
    font-weight: 700;
    color: white;
    font-size: 18px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.tombol_login:hover {
    background: #000000;
}

/* Link di bawah */
.link {
    color: #777;
    text-decoration: none;
    font-size: 14px;
    display: inline-block;
    margin-top: 10px;
    transition: color 0.3s ease;
}

.link:hover {
    color: #ff6600;
}

/* Responsive */
@media(max-width: 420px) {
    .kotak_login {
        width: 120px;
        margin: 40px auto;
        padding: 30px 20px;
    }
    .navbar {
        padding: px 20px;
    }
    .navbar-links a {
        margin-left: 15px;
        font-size: 14px;
    }
    .navbar-logo span {
        font-size: 1.1rem;
    }
}

    </style>
    <div class="navbar">
        <div class="navbar-logo">
            <img src="img/logobrandsurgere.png" alt="Logo Instansi">
            <span>SURGERE INCIPERE</span>
        </div>
        <div class="navbar-links">
            <a href="landingpage.php">Beranda</a>
            <a href="profil.php">Profil</a>
            <a href="layanan.php">Layanan</a>
            <a href="kontak.php">Kontak</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
 
    <div class="kotak_login">
        <p class="tulisan_login">Silahkan login</p>
 
        <form action="cek_login.php" method="post">

            <label>Email</label>
            <input type="text" name="Email" class="form_login" placeholder="Email" required="required">

            <label>Username</label>
            <input type="text" name="username" class="form_login" placeholder="Username .." required="required">
 
            <label>Password</label>
            <input type="password" name="password" class="form_login" placeholder="Password .." required="required">
            

            <input type="submit" class="tombol_login" value="LOGIN">
 
            <br/>
            <br/>
            <center>
                <a class="link" href="">kembali</a>
                <br>
                <a class="link" href="loginadmin.php">Masuk sebagai admin?</a>
            </center>
        </form>
    </div>
 
</body>
</html>
