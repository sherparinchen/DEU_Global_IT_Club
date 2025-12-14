<?php
require_once '../functions.php';
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $conn = db_connect();
    $stmt = $conn->prepare('SELECT id,username,password,role FROM users WHERE username=? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($user = $res->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role']
            ];
            header('Location: /deu_global_it_club/admin/');
            exit;
        } else {
            $err = 'Invalid credentials';
        }
    } else {
        $err = 'Invalid credentials';
    }
    $stmt->close();
    $conn->close();
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="/deu_global_it_club/assets/images/logo.svg">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: url('../assets/images/background_login.jpg') 
                    no-repeat center center/cover;
        height: 100vh;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Dark overlay */
    .overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.55);
        z-index: 1;
    }

    .login-card {
        z-index: 2;
        width: 100%;
        max-width: 420px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
        animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-card h3 {
        font-weight: 700;
        margin-bottom: 20px;
        text-align: center;
    }

    button {
        transition: 0.3s;
        font-weight: bold;
    }

    button:hover {
        transform: scale(1.02);
    }
</style>

</head>
<body>

<div class="overlay"></div>

<div class="login-card">
    <h3>Admin Login</h3>

    <?php if (!empty($err)): ?>
    <div class="alert alert-danger py-2 text-center">
        <?php echo htmlspecialchars($err); ?>
    </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <input class="form-control form-control-lg" name="username" placeholder="Username" required>
        </div>

        <div class="mb-3">
            <input class="form-control form-control-lg" type="password" name="password" placeholder="Password" required>
        </div>

        <button class="btn btn-primary btn-lg w-100">Login</button>
        <a href="/deu_global_it_club/index.php" class="btn btn-outline-secondary w-100 mt-3">
    Return to Home Page
</a>
    </form>
</div>

</body>
</html>
