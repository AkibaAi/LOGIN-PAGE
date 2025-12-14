<?php
// test_login.php - Debug tool untuk cek kenapa login gagal
require_once "config.php";

echo "<h2>🔍 Debug Login System</h2>";

// Cek koneksi database
if($conn){
    echo "✅ Koneksi database OK<br><br>";
} else {
    echo "❌ Koneksi database GAGAL<br><br>";
    die();
}

// Ambil data user admin
$sql = "SELECT id, username, password, full_name, is_active FROM users WHERE username = 'admin'";
$result = mysqli_query($conn, $sql);

if($result && mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
    
    echo "<strong>Data User Admin:</strong><br>";
    echo "- ID: " . $row['id'] . "<br>";
    echo "- Username: " . $row['username'] . "<br>";
    echo "- Password Hash: " . substr($row['password'], 0, 30) . "...<br>";
    echo "- Full Name: " . $row['full_name'] . "<br>";
    echo "- Is Active: " . $row['is_active'] . "<br><br>";
    
    // Test password verify
    $test_password = "password123";
    
    echo "<strong>Test Password Verify:</strong><br>";
    echo "Password yang dicoba: <code>$test_password</code><br>";
    
    if(password_verify($test_password, $row['password'])){
        echo "✅ <strong style='color:green'>PASSWORD MATCH! Login seharusnya berhasil</strong><br><br>";
        echo "Coba login lagi sekarang!";
    } else {
        echo "❌ <strong style='color:red'>PASSWORD TIDAK MATCH!</strong><br><br>";
        echo "Solusi: Jalankan generate_password.php lagi<br>";
        echo "Atau buat user baru lewat register.php";
    }
    
    // Cek is_active
    if($row['is_active'] != 1){
        echo "<br><br>⚠️ User tidak aktif! (is_active = 0)";
    }
    
} else {
    echo "❌ User 'admin' tidak ditemukan di database!<br>";
    echo "Jalankan SQL database lagi atau daftar lewat register.php";
}

mysqli_close($conn);

echo "<br><br><hr>";
echo "<a href='login.php'>← Kembali ke Login</a>";
?>