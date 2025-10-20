<?php

session_start();

$error = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];

$activeform = $_SESSION['active_from'] ?? 'login';

session_unset();

function showerror($error){
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formname, $activeform){
    return $formname === $activeform ? 'active' : '';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    
    <div class="container">
        <div class="form-box <?php echo isActiveForm('login',$activeform); ?>" id="login-form">
            <form action="login_register.php" method="post">
                <h2>Login</h2>
                <?php showerror($error['login']); ?>

                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
                <p>Don't have an account? <a href="#" onclick="showForm('Register-form')">Register</a></p>
            </form>
        </div>

        <div class="form-box <?php echo isActiveForm('register',$activeform); ?>" id="Register-form">
            <form action="login_register.php" method="post">
                <h2>Register</h2>
                <?php showerror($error['register']); ?>
                <input type="text" name="name" placeholder="Name" required>

                <input type="email" name="email" placeholder="Email" required>

                <input type="password" name="password" placeholder="Password" required>
                <select name="role" required>
                    <option value="" disabled selected>----Select Role----</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>

                <button type="submit" name="Register">Register</button>

                <p>Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>

    </div>

  <script src="scrip.js"> </script>  

</body>
</html>