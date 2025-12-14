<?php
// dashboard.php - Halaman setelah login berhasil
session_start();

// Cek apakah user sudah login
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar h1 {
            font-size: 24px;
        }
        
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .navbar a:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .welcome-card {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .welcome-card h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 32px;
        }
        
        .welcome-card p {
            color: #666;
            font-size: 18px;
            line-height: 1.6;
        }
        
        .user-info {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            display: inline-block;
        }
        
        .user-info p {
            margin: 10px 0;
            text-align: left;
        }
        
        .user-info strong {
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Dashboard</h1>
        <a href="logout.php">Logout</a>
    </div>
    
    <div class="container">
        <div class="welcome-card">
            <h2>Selamat Datang! 🎉</h2>
            <p>Anda berhasil login ke sistem</p>
            
            <div class="user-info">
                <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION["username"]); ?></p>
                <p><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($_SESSION["full_name"]); ?></p>
                <p><strong>User ID:</strong> <?php echo htmlspecialchars($_SESSION["id"]); ?></p>
            </div>
        </div>
    </div>
</body>
</html>