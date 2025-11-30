<?php
require_once __DIR__ . '/../../includes/auth_helpers.php';
auth_start();
if (is_logged_in()) {
    header("Location: index.php?page=home");
    exit();
}
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']) ?? '';
    $password = $_POST['password'] ?? '';

    $usr_name = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' LIMIT 1");
    
    if($usr_name && $row = mysqli_fetch_assoc($usr_name)) {
        $verified = false;
        if (password_verify($password, $row['password'])) {
            $verified = true;
        } elseif ($password === $row['password']) {
            $verified = true;
        }
        if($verified) {
            auth_login_user($row);
            header("Location: index.php?page=home");
            exit();
        }
        $error = "Username atau password salah.";
    } else {
        $error = "Username atau password salah.";
    }
}
?>

<h2>Login</h2>
<form method="POST">
<table>
    <tr>
        <td>Username</td>
        <td><input type="text" name="username" required></td>
    </tr>
    <tr>
        <td>Password</td>
        <td><input type="password" name="password" required></td>
    </tr>
    <tr>
        <td colspan="2"><button type="submit">Login</button></td>
    </tr>
</table>
</form>

<?php
    if(isset($error)) {
        echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>";
    }
?>