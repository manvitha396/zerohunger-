<?php
session_start();

require_once '../config/db.php';
require_once '../config/constants.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = "Please fill all fields";
    } else {

        try {
            $stmt = $pdo->prepare("
                SELECT * FROM users 
                WHERE (username = :username OR email = :username) 
                AND status = 'active'
                LIMIT 1
            ");
            
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {

                if (password_verify($password, $user['password'])) {

                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['username']  = $user['username'];
                    $_SESSION['user_type'] = $user['user_type'];
                    $_SESSION['full_name'] = $user['full_name'];

                    header('Location: ' . SITE_URL . 'modules/' . $user['user_type'] . '/dashboard.php');
                    exit();

                } else {
                    $error = "Invalid password";
                }

            } else {
                $error = "Account not found or not approved yet";
            }

        } catch (PDOException $e) {
            $error = "Database error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
    <h2>Login</h2>

    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Username or Email</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p>
        Don't have an account? 
        <a href="register.php">Register here</a>
    </p>
</div>

</body>
</html>