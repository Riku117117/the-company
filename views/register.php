<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!--Bootstrap CDN-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <form action="../actions/user-register.php" method="post" class="pose border rounded-2 p-4 my-5 mx-auto w-25">
        <h1 class="text-center display-6 mb-3">REGISTER</h1>

        <!-- first name -->
        <label for="first-name" class="form-label mt-2">First Name</label>
        <input type="text" name="first_name" id="first-name" required class="form-control">

        <!-- last name -->
        <label for="last-name" class="form-label mt-2">Last Name</label>
        <input type="text" name="last_name" id="last-name" required class="form-control">

        <!-- username -->
        <label for="username" class="form-label mt-2">Username</label>
        <input type="text" name="username" id="username" required class="form-control">


        <!-- password -->
        <label for="password" class="form-label mt-2">Password</label>
        <input type="password" name="password" id="password" required minlength="8" class="form-control">

        
        
        <button type="submit" class="btn btn-success w-100 mt-4">Register</button>
        <p class="text-center mt-2">
            Registered already? <a href="index.php">Log in</a>.
        </p>
    </form>

</body>
</html>
