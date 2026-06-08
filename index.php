
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MyLibrary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo" aria-label="MyLibrary logo" tabindex="0">SJA</div>
        <nav>
            <a href="#" tabindex="0">Help</a>
        </nav>
    </header>

    <main class="container" role="main">
        <div class="form-box active" id="login-form">
            <form action="login.php" method="post">
                <h2>LOGIN</h2>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
                <p class="form-switch">Don't have an account? <a href="#" onclick="showForm('register-form')">Register</a></p>
            </form>
        </div>

        <div class="form-box" id="register-form">
            <form action="register.php" method="post">
                <h2>REGISTER</h2>
                <input type="text" name="fname" placeholder="First Name" required>
                <input type="text" name="lname" placeholder="Last Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role" required>
                    <option value="">--Select Role--</option>
                    <option value="user">USER</option> <!-- fixed here -->
                    <option value="teacher">TEACHER</option>
                    <option value="admin">ADMIN</option>
                </select>
                <button type="submit" name="register">Register</button>
                <p class="form-switch">Already have an account? <a href="#" onclick="showForm('login-form')">LOGIN</a></p>
            </form>
        </div>
    </main>

    <script>
        function showForm(formId) {
            document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
            document.getElementById(formId).classList.add("active");
        }
    </script>
</body>
</html>
