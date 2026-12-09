
<?php
$error = $_GET['error'] ?? '';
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

    <link rel="stylesheet" href="login.css">
</head>

<body>

    <div class="finisher-header">

        <a href="../index.php" class="credit">© BY MARZA</a>

        <div class="login-container">

            <div class="login-header">
                <h1>PESONA INDONESIA</h1>
                <p>Welcome back. Please sign in.</p>
            </div>

            <?php if ($error === 'invalid'): ?>
                <div class="error">
                    Email atau password salah.
                </div>
            <?php elseif ($error === 'empty'): ?>
                <div class="error">
                    Email dan password wajib diisi.
                </div>
            <?php endif; ?>

            <form action="../controller/AuthController.php" method="POST">

                <div class="form-group">
                    <label for="email">EMAIL</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">PASSWORD</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <button type="submit" class="login-btn">
                    SIGN IN
                </button>

            </form>

            <a href="../index.php" class="back-link">
                ← BACK TO WEBSITE
            </a>

        </div>

    </div>

    <script src="../finisher-header.es5.min.js"></script>

    <script>
        new FinisherHeader({
            "count": 100,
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
                "particles": ["#ffffff"]
            },
            "blending": "overlay",
            "opacity": {
                "center": 1,
                "edge": 0
            },
            "skew": -2,
            "shapes": ["c"]
        });
    </script>

</body>
</html>
