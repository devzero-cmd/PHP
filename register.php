<html>
<head>
    <title>Register</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f0f2f5;
        }

        .register-card {
            background: #fff;
            padding: 50px 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 360px;
            text-align: center;
        }

        .register-card h2 {
            color: #333;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .register-card input[type="text"],
        .register-card input[type="email"],
        .register-card input[type="password"] {
            width: 100%;
            padding: 14px;
            margin: 10px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
        }

        .register-card input[type="text"]:focus,
        .register-card input[type="email"]:focus,
        .register-card input[type="password"]:focus {
            border-color: #6c63ff;
            outline: none;
            box-shadow: 0 0 5px rgba(108,99,255,0.5);
        }

        .register-card input[type="submit"] {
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

        .register-card input[type="submit"]:hover {
            background-color: #5349d3;
        }

        .register-card .link {
            display: block;
            margin-top: 15px;
            color: #6c63ff;
            font-size: 14px;
            text-decoration: none;
        }

        .register-card .link:hover {
            text-decoration: underline;
        }

        .register-card .error,
        .register-card .success {
            margin-bottom: 15px;
            font-size: 14px;
        }

        .register-card .error { color: red; }
        .register-card .success { color: green; }
    </style>
</head>

<body>
<div class="register-card">
    <h2>Register</h2>
    <a href="index.php" class="link">Home</a>
    <div id="msg">
        <?php
        include("connection.php");

        if(isset($_POST['submit'])) {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $user = trim($_POST['username']);
            $pass = trim($_POST['password']);

            if($user == "" || $pass == "" || $name == "" || $email == "") {
                echo "<div class='error'>All fields should be filled. Some fields are empty.</div>";
            } else {
                $insert = mysqli_query($mysqli, "INSERT INTO login(name, email, username, password) VALUES('$name', '$email', '$user', md5('$pass'))");

                if($insert) {
                    echo "<div class='success'>Registration successful.</div>";
                    echo "<a href='login.php' class='link'>Go to Login</a>";
                } else {
                    echo "<div class='error'>Could not register. Try again.</div>";
                }
            }
        }
        ?>
    </div>

    <form id="registerForm" method="post" action="">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="submit" value="Register">
    </form>
</div>

<script>
    // Optional front-end validation
    const form = document.getElementById('registerForm');
    const msgDiv = document.getElementById('msg');

    form.addEventListener('submit', function(e) {
        const name = form.name.value.trim();
        const email = form.email.value.trim();
        const username = form.username.value.trim();
        const password = form.password.value.trim();

        if(!name || !email || !username || !password) {
            e.preventDefault();
            msgDiv.innerHTML = "<div class='error'>All fields must be filled.</div>";
        }
    });
</script>
</body>
</html>
