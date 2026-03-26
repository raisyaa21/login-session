<?php 
session_start();

// CEK LOGIN
if (!isset($_SESSION["login"]) || $_SESSION["login"] != true) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION["username"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<style>
body{
  margin:0;
  background:#f1f5ff;
  font-family:Arial;
}

.topbar{
  background:linear-gradient(135deg,#2b6cff,#4f8cff);
  color:#fff;
  padding:16px 20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  font-weight:bold;
}

.logo{font-size:20px}

.user-area{
  display:flex;
  align-items:center;
  gap:10px;
}

.btn-logout{
  background:#ff4d4f;
  color:#fff;
  padding:6px 12px;
  border-radius:10px;
  text-decoration:none;
  font-size:13px;
}

.header-card{
  margin:20px;
  padding:20px;
  border-radius:18px;
  background:linear-gradient(135deg,#2b6cff,#7aa2ff);
  color:#fff;
  box-shadow:0 12px 30px rgba(43,108,255,.35);
}

.header-card button{
  margin-top:10px;
  padding:10px 16px;
  border:none;
  border-radius:10px;
  background:#fff;
  color:#2b6cff;
  font-weight:bold;
  cursor:pointer;
}

.search-wrap{
  margin:0 20px;
}

.search-wrap input{
  width:100%;
  padding:14px;
  border:none;
  border-radius:14px;
  box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.container{padding:20px}

.menu-grid{
  display:grid;
  grid-template-columns:repeat(4,1fr);
  gap:16px;
  text-align:center;
}

.menu-item{
  background:#fff;
  padding:16px;
  border-radius:18px;
  box-shadow:0 8px 20px rgba(0,0,0,.08);
  font-size:14px;
  transition:.2s;
}

.menu-item:hover{
  transform:translateY(-5px);
}

.icon{
  font-size:26px;
  margin-bottom:6px;
}

.promo-card{
  background:#fff;
  padding:18px;
  border-radius:18px;
  box-shadow:0 8px 20px rgba(0,0,0,.08);
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.promo-card button{
  background:#2b6cff;
  color:#fff;
  border:none;
  padding:10px 14px;
  border-radius:10px;
  font-weight:bold;
}
</style>
</head>
<body>
<!-- TOPBAR -->
<div class="topbar">
  <div class="logo">Halosehat</div>

  <div class="user-area">
    Halo, <?php echo $username; ?>
    <a href="logout.php" class="btn-logout">Logout</a>
  </div>
</div>

<!-- HEADER CARD -->
<div class="header-card">
  <h2>Butuh bantuan kesehatan?</h2>
  <p>Konsultasi dokter kapan saja</p>
  <button>Mulai Chat</button>
</div>

<!-- SEARCH -->
<div class="search-wrap">
  <input type="text" placeholder="Cari dokter, obat, layanan...">
</div>

<div class="container">

<h3>Layanan Utama</h3>

<div class="menu-grid">

  <div class="menu-item">
    <div class="icon">💬</div>
    Chat Dokter
  </div>

  <div class="menu-item">
    <div class="icon">💊</div>
    Beli Obat
  </div>

  <div class="menu-item">
    <div class="icon">🏥</div>
    Buat Janji
  </div>

  <div class="menu-item">
    <div class="icon">🧾</div>
    Riwayat
  </div>

</div>

<h3>Promo</h3>

<div class="promo-card">
  <div>
    <h4>Diskon Konsultasi 50%</h4>
    <p>Mulai dari 10 ribu saja</p>
  </div>
  <button>Coba</button>
</div>

</div>

<!-- CONTENT -->
<div class="container">

<h3>Layanan</h3>

<div class="menu-grid">
  <div class="menu-item">💬 Chat Dokter</div>
  <div class="menu-item">💊 Beli Obat</div>
  <div class="menu-item">🏥 Buat Janji</div>
  <div class="menu-item">🧾 Riwayat</div>
</div>

<div class="promo">
  <h3>Promo Konsultasi</h3>
  <p>Mulai dari 10 ribu</p>
</div>

</div>

</body>
</html>