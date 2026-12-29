<?php
session_start();
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    // Password disimpan sebagai hash, bukan teks asli
    if ($user === 'atha' && password_verify($pass, '$2y$10$AZAeDuQ1pdIbj3QOyOHSpeKxzEirYJKj4UadE0ncffmXhUNRKv3TG')) {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        header("Location: index.php");
        exit;
    }
    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - My Daily Journal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-danger-subtle">
  <form method="post" class="card card-body mx-auto mt-5 vstack gap-3" style="max-width: 360px">
    <h1 class="h4 text-center">Login</h1>
    <?php if ($error) { echo '<div class="alert alert-danger mb-0">' . $error . '</div>'; } ?>
    <input class="form-control" name="username" placeholder="Username" required autofocus>
    <input class="form-control" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-danger" type="submit">Masuk</button>
  </form>
</body>
</html>
