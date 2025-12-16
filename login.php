<?php session_start(); ?>
<html>
<head>
    <title>Login</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f0f2f5;
        }

        .login-card {
            background: #fff;
            padding: 50px 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 360px;
            text-align: center;
        }

        .login-card h2 {
            color: #333;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .login-card input[type="text"],
        .login-card input[type="password"] {
            width: 100%;
            padding: 14px;
            margin: 10px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
        }

        .login-card input[type="text"]:focus,
        .login-card input[type="password"]:focus {
            border-color: #6c63ff;
            outline: none;
            box-shadow: 0 0 5px rgba(108,99,255,0.5);
        }

        .login-card input[type="submit"] {
            width: 100%;
            padding: 14px;
            background-color: #6c63ff;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-card input[type="submit"]:hover {
            background-color: #5349d3;
        }

        .login-card .link {
            display: block;
            margin-top: 15px;
            color: #6c63ff;
            font-size: 14px;
            text-decoration: none;
        }

        .login-card .link:hover {
            text-decoration: underline;
        }

        .login-card .error {
            color: red;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>

<body>
<div class="login-card">
    <h2>Login</h2>
    <a href="index.php" class="link">Home</a>
    <div id="errorMsg" class="error">
        <?php
        include("connection.php");

        if(isset($_POST['submit'])) {
            $user = mysqli_real_escape_string($mysqli, $_POST['username']);
            $pass = mysqli_real_escape_string($mysqli, $_POST['password']);

            if($user == "" || $pass == "") {
                echo "Either username or password field is empty.";
            } else {
                $result = mysqli_query($mysqli, "SELECT * FROM login WHERE username='$user' AND password=md5('$pass')")
                            or die("Could not execute the select query.");
                
                $row = mysqli_fetch_assoc($result);
                
                if(is_array($row) && !empty($row)) {
                    $validuser = $row['username'];
                    $_SESSION['valid'] = $validuser;
                    $_SESSION['name'] = $row['name'];
                    $_SESSION['id'] = $row['id'];
                    header('Location: index.php');
                    exit();
                } else {
                    echo "Invalid username or password.";
                }
            }
        }
        ?>
    </div>

    <form id="loginForm" method="post" action="">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="submit" value="Login">
    </form>
</div>

<script>
    const form = document.getElementById('loginForm');
    const errorMsg = document.getElementById('errorMsg');

    form.addEventListener('submit', function(e) {
        const username = form.username.value.trim();
        const password = form.password.value.trim();

        if(username === '' || password === '') {
            e.preventDefault();
            errorMsg.textContent = "Username and password cannot be empty.";
        }
    });
</script>
</body>
</html>
