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
    <link rel="stylesheet" href="../assets/css/style.css" class="">
</head>
<body>
    <?php
    require "../classes/User.php";

    include_once "nav.php";

    $obj = new User;php
    $all_users = $obj->all();
    ?>
    <div class="w-50 mx-auto">

    
    <h2 class="h3">User List</h2>
    <table class="table bg-white">
        <thead class="table-secondary">
            <tr>
                <th></th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Username</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php while($user = $all_users-> fetch_assoc()){?>
            <tr>
                <!-- icon/photo -->
                <td>
                    <?php if ($user['photo']){?>
                        <img src="../?assets/images/<? = $user['photo'] ?>" alt="" class="list-img">
                    <?php }else {?>
                        <i class="fa-solid fa-user text-secondary list-icon"></i>
                    <?php } ?>
                </td>
                <!-- first name,last name, username -->
                 <td><?= $user['first_name']?></td>
                 <td><?= $user['last_name']?></td>
                 <td><?= $user['username']?></td>

                 <!-- buttons -->
                  <td>
                    <!-- edit -->
                     <a href="edit.php?id=<?= $user['id']?>" class="btn btn-sm btn-outline-warning">
                        <i class="fa-solid fa-pen"></i>
                     </a>
                     <!-- delete -->
                      <?php if($user['id'] != $_SESSION['user_id']){?>
                        <a href="confirm-delete.php?id=<?= $user['id']?>" class="btn btn-sm btn-outline-danger">
                             <i class="fa-solid fa-trash"></i>
                        </a>
                   <?php } ?>
                  </td>
                 
            </tr>
            <?php } ?>
        </tbody>
    </table>

    </div>
</body>
</html>