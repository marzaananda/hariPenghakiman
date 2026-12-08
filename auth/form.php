<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Contoh validasi login
    if ($username === "admin" && $password === "12345") {
        $_SESSION["username"] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Pesona Indonesia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #000;
            color: #fff;
            font-family: "Inter", Arial, sans-serif;
            min-height: 100vh;
        }

        .finisher-header {
            position: relative;
            width: 100%;
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 380px;
            padding: 35px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            background: rgba(0, 0, 0, 0.65);
        }

        .login-header {
            margin-bottom: 35px;
        }

        .login-header h1 {
            font-size: 26px;
            font-weight: 400;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #aaa;
            font-size: 12px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 1px solid #555;
            color: #fff;
            outline: none;
            font-size: 13px;
        }

        .form-group input:focus {
            border-color: #fff;
        }

        .login-btn {
            width: 100%;
            padding: 13px;
            background: #fff;
            color: #000;
            border: 1px solid #fff;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: transparent;
            color: #fff;
        }

        .error {
            color: #fff;
            border: 1px solid #777;
            padding: 10px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .back-link {
            display: block;
            margin-top: 25px;
            color: #aaa;
            text-decoration: none;
            font-size: 11px;
            text-align: center;
        }

        .back-link:hover {
            color: #fff;
        }

        .credit {
            position: absolute;
            right: 10px;
            top: 50%;
            writing-mode: vertical-rl;
            transform: translateY(-50%);
            font-size: 9px;
            letter-spacing: 1px;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 25px;
            }

            .login-header h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="finisher-header">

        <div class="login-container">

            <div class="login-header">
                <h1>PESONA INDONESIA</h1>
                <p>Welcome back. Please sign in.</p>
            </div>

            <?php if ($error): ?>
                <div class="error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">USERNAME</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username"
                        required>
                </div>

                <div class="form-group">
                    <label for="password">PASSWORD</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required>
                </div>

                <button type="submit" class="login-btn">
                    SIGN IN
                </button>
            </form>

            <a href="index.php" class="back-link">
                ← BACK TO WEBSITE
            </a>

        </div>

        <p class="credit">© BY MARZA</p>

    </div>

    <script src="finisher-header.es5.min.js"></script>
    <script type="text/javascript">
        new FinisherHeader({
            "count": 200,
            "size": {
                "min": 2,
                "max": 8,
                "pulse": 0
            },
            "speed": {
                "x": {
                    "min": 0,
                    "max": 0.4
                },
                "y": {
                    "min": 0,
                    "max": 0.6
                }
            },
            "colors": {
                "background": "#000000",
                "particles": [
                    "#ffffff"
                ]
            },
            "blending": "overlay",
            "opacity": {
                "center": 1,
                "edge": 0
            },
            "skew": -2,
            "shapes": [
                "c"
            ]
        });
    </script>

</body>

</html>