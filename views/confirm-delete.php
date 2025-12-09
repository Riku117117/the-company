<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Deletion</title>
     <!--Bootstrap CDN-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css" class="">
</head>
<body>
    <?php
    require "../classes/User.php";
    $obj = new User;
    $user = $obj->findUser($_GET['id']);
    ?>
    <div class="text-center my-5">
        <i class="fa-solid fa-triangle-exclamation text-warning display-1 mb-3"></i>
        <h1 class="text-danger h3 mb-5">DELETE USER</h1>
        <p>Are you sure want to delete user <strong><?=$user['username']?></strong>?</p>
            <form action="../actions/user-delete.php?id=<?= $user['id']?>" method="post" >
                <a href="dashboard.php" class="btn btn-secondary me-3">Cancel</a>
                <button type="submit" class="btn btn-outline-danger">Delete</button>
            </form>
    </div>
    
</body>
</html>