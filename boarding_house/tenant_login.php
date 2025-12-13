<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="tenant/tenant-style/tenant_login.css">
    <title>Tenant Portal - Login</title>
    <style>
        a {
            text-decoration: none;
            color: #2c5aa0;
            font-weight: 500;
        }

        h1 {
            color: #2c5aa0;
            margin-bottom: 10px;
            font-size: 28px;
            text-align: center;
            font-weight: 700;
            font-family: cursive;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Lily Luxury</h1>
        <p class="subtitle">Access your boarding house account</p>
        
        <form action="login_account.php" method="POST">
            <div class="section">
                <div class="section-title">Email</div>
                <input type="email" name="email" class="input-field" placeholder="Enter your email">
            </div>
            
            <div class="section">
                <div class="section-title">Password</div>
                <input type="password" name="password" class="input-field" placeholder="Enter your password">
            </div>
            
            <button class="btn" type="submit" name="login">Sign In</button>

            <div class="divider"></div>
        </form>

        <p>You dont have an account? <a href="tenant_register.php">Register here</a></p>
    </div>
</body>
</html>