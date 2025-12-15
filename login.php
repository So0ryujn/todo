<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="log-reg.css">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <form action="proses_login.php" method="post">
            <h2 class="form-title">LOGIN</h2>

            <div class="form-inp">
                <label for="">Email: </label><br>
                <input type="email" name="email" id=""><br><br>
    
                <label for="">Password: </label><br>
                <input type="password" name="password" id=""><br>

                <button type="submit">Login</button>
            </div>
        </form>
    </div>
</body>
</html>