<?php
// generate_password.php - Tool untuk generate password hash
// Jalankan file ini SEKALI saja untuk update password

require_once "config.php";

// Password yang ingin digunakan
$new_password = "password123";

// Generate hash
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update password untuk user admin
$sql = "UPDATE users SET password = ? WHERE username = 'admin'";

if($stmt = mysqli_prepare($conn, $sql)){
    mysqli_stmt_bind_param($stmt, "s", $hashed_password);
    
    if(mysqli_stmt_execute($stmt)){
        echo "✅ Password berhasil diupdate!<br>";
        echo "Username: admin<br>";
        echo "Password: password123<br><br>";
        echo "Silakan login di: <a href='login.php'>login.php</a><br><br>";
        echo "⚠️ HAPUS file ini setelah selesai untuk keamanan!";
    } else{
        echo "❌ Error: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
}

// Update password untuk user1 juga
$sql2 = "UPDATE users SET password = ? WHERE username = 'user1'";

if($stmt2 = mysqli_prepare($conn, $sql2)){
    mysqli_stmt_bind_param($stmt2, "s", $hashed_password);
    mysqli_stmt_execute($stmt2);
    mysqli_stmt_close($stmt2);
    echo "<br>✅ Password user1 juga sudah diupdate!";
}

mysqli_close($conn);
?>