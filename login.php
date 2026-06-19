<?php
// 1. بدء الجلسة (Session) عشان نقدر نخزن إن المستخدم سجل دخول
session_start();

// إذا كان المستخدم مسجل دخول بالفعل، ينقله تلقائياً للداشبورد مش لازم يسجل تاني
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

$error_message = "";

// 2. فحص هل المستخدم ضغط على زرار الدخول وأرسل البيانات؟
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // اسم المستخدم وكلمة المرور الصحيحة
    $correct_username = "admin";
    $correct_password = "123";

    if ($username === $correct_username && $password === $correct_password) {
        // إنشاء كارت التعريف (Session) للمستخدم
        $_SESSION['user_logged_in'] = true;
        
        // الانتقال للداشبورد بأمان
        header("Location: dashboard.php");
        exit;
    } else {
        $error_message = "خطأ! اسم المستخدم أو كلمة المرور غير صحيحة.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول إلى لوحة التحكم</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); width: 100%; max-width: 400px; }
        .login-container h2 { text-align: center; margin-bottom: 25px; color: #333; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #666; font-size: 14px; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; box-sizing: border-box; }
        .btn-login { width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; font-weight: bold; }
        .btn-login:hover { background-color: #0056b3; }
        .error { color: red; text-align: center; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>تسجيل الدخول</h2>
    
    <?php if(!empty($error_message)): ?>
        <div class="error"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <form action="login.php" method="POST">
        <div class="form-group">
            <label>اسم المستخدم</label>
            <input type="text" name="username" required placeholder="أدخل اسم المستخدم">
        </div>
        
        <div class="form-group">
            <label>كلمة المرور</label>
            <input type="password" name="password" required placeholder="أدخل كلمة المرور">
        </div>
        
        <button type="submit" class="btn-login">دخول</button>
    </form>
</div>

</body>
</html>