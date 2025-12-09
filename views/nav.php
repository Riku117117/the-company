<?php session_start();?>

<div class="navbar navbar-expand navbar-dark bg-dark mb-5">
    <div class="container">
        <a href="dashboard.php" class="navbar-brand">
            <h1 class="h4">The Company</h1>
        </a>

        <div class="navbar-nav">
            <a href="Profile.php" class="navbar-text"> <?= $_SESSION['username']?></a>
            <form action="../actions/user-logout.php" method="post" class = "d-flex ms-2">
                <button class="submit" class = "bg-transparent p-0 border-0 text-danger">Log out</button>
            </form>
        </div>
    </div>

</div>