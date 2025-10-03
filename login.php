<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body { background: #f4f6f8; }
        .login-container {
            max-width: 350px;
            margin: 80px auto;
            padding: 30px 25px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .login-container h2 { margin-bottom: 20px; }
        .login-container label { display: block; margin-bottom: 5px; text-align: left; }
        .login-container input {
            width: 100%; padding: 8px; margin-bottom: 15px;
            border: 1px solid #ccc; border-radius: 4px;
        }
        .login-container button {
            width: 100%; padding: 10px; background: #007bff;
            color: #fff; border: none; border-radius: 4px;
            font-size: 16px; cursor: pointer;
        }
        .login-container button:hover { background: #0056b3; }
        #message { margin-top: 10px; min-height: 20px; }
        .toggle-password {
            position: absolute; right: 35px; top: 185px; cursor: pointer;
        }
    </style>
    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            pwd.type = pwd.type === 'password' ? 'text' : 'password';
        }
        async function login(event) {
            event.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            document.getElementById('message').textContent = 'Logging in...';
            const response = await fetch('../apiRoute/loginRoute.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username, password })
            });
            const result = await response.json();
            const messageDiv = document.getElementById('message');
            if (result.status === 'success') {
                messageDiv.style.color = 'green';
                messageDiv.textContent = result.message;
                window.location.href = 'dashboard.php';
            } else {
                messageDiv.style.color = 'red';
                messageDiv.textContent = result.message;
            }
        }
    </script>
</head>
<body>
    <div class="login-container">
        <img src="logo.png" alt="CRM Logo" style="width:60px; margin-bottom:10px;">
        <h2>Login</h2>
        <form onsubmit="login(event)">
            <div>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div style="position:relative;">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <span class="toggle-password" onclick="togglePassword()">👁️</span>
            </div>
            <button type="submit">Login</button>
        </form>
        <div id="message"></div>
    </div>
</body>
</html>