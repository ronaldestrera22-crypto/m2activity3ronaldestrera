<?php
session_start();
include "db.php";

$message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = hash("sha256", $_POST['password']);

    $sql = "SELECT * FROM users WHERE username=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
    } else {
        $message = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Grading System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f172a;          /* deep navy / slate background matching dashboard */
            color: #e2e8f0;               /* light gray-white text */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: #1e293b;          /* darker panel like table/sections in dashboard */
            padding: 40px 36px;
            border-radius: 12px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.45);
            width: 100%;
            max-width: 400px;
            border: 1px solid #334155;    /* subtle border for depth */
        }

        h2 {
            text-align: center;
            color: #06b6d4;               /* bright cyan/teal matching title & accents */
            margin-bottom: 36px;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        input[type="text"],
        input[type="password"] {
            padding: 14px 16px;
            border: 1px solid #475569;
            border-radius: 8px;
            font-size: 1rem;
            background: #0f172a;
            color: #e2e8f0;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input::placeholder {
            color: #94a3b8;
        }

        input:focus {
            outline: none;
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.3);
        }

        button[name="login"] {
            background: #06b6d4;          /* cyan button like Add/Search buttons */
            color: #0f172a;               /* dark text for contrast */
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 10px;
        }

        button[name="login"]:hover {
            background: #0891b2;          /* darker cyan on hover */
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(6, 182, 212, 0.35);
        }

        .message {
            text-align: center;
            color: #f87171;               /* red for error, consistent with common UI */
            margin-top: 12px;
            font-size: 0.95rem;
            min-height: 20px;
        }

        .signup-link {
            text-align: center;
            margin-top: 28px;
            font-size: 0.95rem;
            color: #cbd5e1;
        }

        .signup-link a {
            color: #06b6d4;
            text-decoration: none;
            font-weight: 500;
        }

        .signup-link a:hover {
            text-decoration: underline;
            color: #0891b2;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Login</h2>
    
    <form method="post">
        <input type="text" name="username" placeholder="Username" required autofocus>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="signup-link">
        <a href="signup.php">Create an account</a>
    </div>
</div>

</body>
</html>