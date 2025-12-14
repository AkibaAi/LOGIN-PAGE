<?php
// register.php - Halaman Pendaftaran
require_once "config.php";

$username = $email = $password = $confirm_password = $full_name = "";
$username_err = $email_err = $password_err = $confirm_password_err = $full_name_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // Validasi username
    if(empty(trim($_POST["username"]))){
        $username_err = "Username tidak boleh kosong.";
    } elseif(!preg_match('/^[a-zA-Z0-9_]+$/', trim($_POST["username"]))){
        $username_err = "Username hanya boleh huruf, angka, dan underscore.";
    } else{
        // Cek apakah username sudah ada
        $sql = "SELECT id FROM users WHERE username = ?";
        
        if($stmt = mysqli_prepare($conn, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = trim($_POST["username"]);
            
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){
                    $username_err = "Username sudah digunakan.";
                } else{
                    $username = trim($_POST["username"]);
                }
            } else{
                echo "Oops! Ada yang salah. Coba lagi nanti.";
            }
            mysqli_stmt_close($stmt);
        }
    }
    
    // Validasi email
    if(empty(trim($_POST["email"]))){
        $email_err = "Email tidak boleh kosong.";
    } elseif(!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)){
        $email_err = "Format email tidak valid.";
    } else{
        // Cek apakah email sudah ada
        $sql = "SELECT id FROM users WHERE email = ?";
        
        if($stmt = mysqli_prepare($conn, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = trim($_POST["email"]);
            
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){
                    $email_err = "Email sudah terdaftar.";
                } else{
                    $email = trim($_POST["email"]);
                }
            } else{
                echo "Oops! Ada yang salah. Coba lagi nanti.";
            }
            mysqli_stmt_close($stmt);
        }
    }
    
    // Validasi nama lengkap
    if(empty(trim($_POST["full_name"]))){
        $full_name_err = "Nama lengkap tidak boleh kosong.";
    } else{
        $full_name = trim($_POST["full_name"]);
    }
    
    // Validasi password
    if(empty(trim($_POST["password"]))){
        $password_err = "Password tidak boleh kosong.";     
    } elseif(strlen(trim($_POST["password"])) < 6){
        $password_err = "Password minimal 6 karakter.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Validasi confirm password
    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Konfirmasi password tidak boleh kosong.";     
    } else{
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($password_err) && ($password != $confirm_password)){
            $confirm_password_err = "Password tidak sama.";
        }
    }
    
    // Jika tidak ada error, insert ke database
    if(empty($username_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err) && empty($full_name_err)){
        
        $sql = "INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)";
         
        if($stmt = mysqli_prepare($conn, $sql)){
            mysqli_stmt_bind_param($stmt, "ssss", $param_username, $param_email, $param_password, $param_full_name);
            
            $param_username = $username;
            $param_email = $email;
            $param_password = password_hash($password, PASSWORD_DEFAULT);
            $param_full_name = $full_name;
            
            if(mysqli_stmt_execute($stmt)){
                // Redirect ke login page dengan pesan sukses
                header("location: login.php?registered=success");
            } else{
                echo "Oops! Ada yang salah. Coba lagi nanti.";
            }

            mysqli_stmt_close($stmt);
        }
    }
    
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .register-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
        }
        
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .help-text {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Daftar Akun Baru</h2>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?php echo $username; ?>">
                <span class="help-text">Hanya huruf, angka, dan underscore</span>
                <?php if(!empty($username_err)): ?>
                    <span class="error"><?php echo $username_err; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $email; ?>">
                <?php if(!empty($email_err)): ?>
                    <span class="error"><?php echo $email_err; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="full_name" value="<?php echo $full_name; ?>">
                <?php if(!empty($full_name_err)): ?>
                    <span class="error"><?php echo $full_name_err; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password">
                <span class="help-text">Minimal 6 karakter</span>
                <?php if(!empty($password_err)): ?>
                    <span class="error"><?php echo $password_err; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="confirm_password">
                <?php if(!empty($confirm_password_err)): ?>
                    <span class="error"><?php echo $confirm_password_err; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <button type="submit">Daftar</button>
            </div>
            
            <div class="login-link">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
        </form>
    </div>
</body>
</html>