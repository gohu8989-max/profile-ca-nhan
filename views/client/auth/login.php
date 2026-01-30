<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
</head>
<body>

<h2>Đăng nhập</h2>

<?php if (isset($_GET['error'])): ?>
    <p style="color:red">Sai email hoặc mật khẩu</p>
<?php endif; ?>

<form method="POST" action="<?= BASE_URL ?>/login">

    <div>
        <label>Email</label><br>
        <input type="email" name="email" required>
    </div>

    <div>
        <label>Mật khẩu</label><br>
        <input type="password" name="password" required>
    </div>

    <button>Đăng nhập</button>
</form>

</body>
</html>
