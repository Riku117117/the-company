<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit user</title>

    <!--Bootstrap CDN-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css" class="">
</head>
<body>
    <?php
    require "../classes/User.php";

    include_once "nav.php";

    $obj = new User;
    $user = $obj-> findUser($_GET['id']);
    ?>
    <div class="w-50 mx-auto">
        <form action="../actions/user-update.php?id=<?= $user['id']?>" method="post">
        <h2 class="display-6 text-center">EDIT USER</h2>

            <!-- first name -->
            <label for="first-name" class="form-label mt-2">First Name</label>
            <input type="text" name="first_name" value = "<?=$user['first_name']?>" id="first-name" required class="form-control">

            <!-- last name -->
            <label for="last-name" class="form-label mt-2">Last Name</label>
            <input type="text" name="last_name" value ="<?=$user['last_name']?>" id="last-name" required class="form-control">

            <!-- username -->
            <label for="username" class="form-label mt-2">Username</label>
            <input type="text" name="username" id="username" value ="<?=$user['username']?>" required class="form-control">
        <button type="submit" class="mt-3 btn btn-warning">Save</button>
        <a href="dashboard.php" class="btn btn-secondary mt-3 ms-2">Cancel</a>    
    </form>
    </div>
</body>
</html>