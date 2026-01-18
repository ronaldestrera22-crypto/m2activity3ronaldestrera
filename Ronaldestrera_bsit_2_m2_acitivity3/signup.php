<?php
include "db.php";

$message = "";

if (isset($_POST['signup'])) {
    $username = trim($_POST['username']);
    $password = hash("sha256", $_POST['password']);

    if (empty($username) || strlen($username) < 3) {
        $message = "Username must be at least 3 characters long!";
    } else {
        $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $password);

        if ($stmt->execute()) {
            $message = "Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $message = "Username already exists! Please choose another.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Student Grading System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f172a;           /* same dark navy as login photo */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #e2e8f0;
        }

        .container {
            background: #1e293b;           /* slightly lighter dark card */
            width: 100%;
            max-width: 380px;              /* similar width to photo */
            padding: 40px 32px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);
            border: 1px solid #334155;
            text-align: center;
        }

        h2 {
            color: #06b6d4;                /* bright cyan title */
            font-size: 1.9rem;
            font-weight: 700;
            margin-bottom: 36px;
            letter-spacing: -0.4px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .input-group {
            position: relative;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            background: #0f172a;
            border: 1px solid #475569;
            border-radius: 8px;
            color: #e2e8f0;
            font-size: 1rem;
            transition: all 0.2s;
        }

        input::placeholder {
            color: #94a3b8;
        }

        input:focus {
            outline: none;
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.25);
        }

        .btn-primary {
            background: #06b6d4;           /* cyan button like in photo */
            color: #0f172a;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 12px;
        }

        .btn-primary:hover {
            background: #0891b2;
            box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
        }

        .message {
            margin: 16px 0;
            font-size: 0.95rem;
            line-height: 1.4;
            min-height: 20px;
        }

        .success { color: #34d399; }
        .error   { color: #f87171; }

        .message a {
            color: #06b6d4;
            text-decoration: none;
            font-weight: 500;
        }

        .message a:hover {
            text-decoration: underline;
        }

        .footer-link {
            margin-top: 24px;
            font-size: 0.95rem;
            color: #94a3b8;
        }

        .footer-link a {
            color: #06b6d4;
            text-decoration: none;
            font-weight: 500;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Sign Up</h2>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required autofocus>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="signup" class="btn-primary">Register</button>
    </form>

    <div class="message <?php echo strpos($message, 'successful') !== false ? 'success' : 'error'; ?>">
        <?php if ($message) echo $message; ?>
    </div>

    <div class="footer-link">
        <a href="login.php">Back to Login</a>
    </div>
</div>

</body>
</html>