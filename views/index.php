<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
     <!--Bootstrap CDN-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
   <form action="../actions/user-login.php" method="post" class="border rounded-2 pc-3 py-4 mx-auto my-5 w-25">
    <h1 class="text-center display-6 mb-3">LOGIN</h1>
    <input type="text" name="username" id="username" required placeholder = "USERNAME" class="form-control mb-3">
    <input type="password" name="password" id="password" required placeholder = "PASSWORD" class="form-control mb-3">

    <button type="submit" class="btn btn-primary w-100 mb-3"> Log in</button>
    <p class="text-center">
        <a href="register.php" class="text-decoration-none">Create account</a>
    </p>
   </form>
</body>
</html>