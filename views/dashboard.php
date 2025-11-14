<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard</title>

        <!-- CDN CSS Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

        <!-- CDN Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- Custom CSS -->
        <link rel="stylesheet" href="../assets/css/style.css"></head>
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-expand navbar-dark bg-dark" style="margin-bottom: 80px;">
            <div class="container">
                <a href="dashboard.php" class="navbar-brand">
                    <h1 class="h3">The Company</h1>
                </a>
                <div class="navbar-nav">
                    <span class="navbar-text"><?= $_SESSION['full_name'] ?></span>
                    <form action="../actions/logout.php" method="post" class="d-flex ms-2">
                        <button type="submit" class="text-danger bg-transparent border-0">Logout</button>
                    </form>
                </div>
            </div>
        </nav>

        <div class="row justify-content-center">
            <div class="col-6">
                <h2 class="text-center">USER LIST</h2>
                <table class="table table-hovor align-middle">
                    <thead>
                        <th></th>
                        <th>ID</th>
                        <th>FIRST NAME</th>
                        <th>LAST NAME</th>
                        <th>USERNAME</th>
                        <th></th>
                    </thead>
                    <tbody>
                        <?php 
                        require_once '../classes/User.php';
                        $user =new User;
                        foreach($user->displayUSers() as $row): ?>
                            <tr>
                                <td class="text-center">
                                    <?php if($row['photo']){ ?>
                                        <img src="../assets/images/<?= $row['photo'] ?>" alt="<?= $row['photo'] ?>" class="dashboard-photo">

                                    <?php }else{ ?>
                                        <i class="fa-solid fa-user text-secondary dashboard-icon"></i>


                                    <?php } ?>
                                </td>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['first_name']; ?></td>
                                <td><?php echo $row['last_name']; ?></td>
                                <td><?php echo $row['username']; ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="../actions/delete.php" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $row['id']?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div>


        <!-- CDN JS Bootstrap -->
         <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>