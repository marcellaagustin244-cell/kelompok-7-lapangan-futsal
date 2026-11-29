<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - FutsalZone OOP</title>
</head>
<body>
    <h2>Login Akun</h2>
    <p><a href="index.php">&larr; Kembali ke Katalog & Daftar Reservasi</a></p>

    <?php if (!empty($loginError)): ?>
        <p style="color: red;"><?= htmlspecialchars($loginError) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?action=login">
        <div>
            <label>Email</label><br>
            <input type="email" name="email" required>
        </div><br>
        <div>
            <label>Password</label><br>
            <input type="password" name="password" required>
        </div><br>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>