<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit User</title>

        <!-- CDN CSS Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

        <!-- CDN Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
    <body>
        <header>
            <nav class="navbar navbar-expand-md navbar-dark bg-dark">
                <div class="container">
                    <!-- navbar-brand -->
                    <a href="dashboard.php" class="navbar-brand">The Company</a>

                    <!-- mobile icon/botton -->
                    <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#naruto"><span class="navbar-toggler-icon"></span></button>

                    <!-- menu list -->
                    <div class="collapse navbar-collapse" id="naruto">
                        <ul class="navbar-nav ms-auto">
                            <?php
                                require_once '../classes/User.php';
                                $user =new User;
                                session_start();
                                $id = $_SESSION['user_id'];
                                foreach($user->displayUSers() as $row){
                                    if($row['id'] == $_GET['id']){
                            ?>

                            <li class="nav-item">
                                <a href="#" class="nav-link"><?php echo $row['first_name']." ".$row['last_name'] ?></a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link text-danger">Log Out</a>
                            </li>

                            <?php
                                //     }
                                // }
                            ?>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <main>
            <div class="container w-50">
                <div class="mt-5 text-center">
                    <h3>EDIT USER</h3>

                    <?php
                    // require_once '../classes/User.php';
                    // $user =new User;
                    // session_start();
                    // $id = $_SESSION['user_id'];
                    //  foreach($user->displayUSers() as $row){
                    //     if($row['id'] == $_GET['id']){
                            // print_r($row);
                            // echo $row['first_name'];
                            if($row['photo'] == null){
                                 echo "<i class='fa-solid fa-user display-1 text-secondary'></i>";

                            }else{
                            ?>
                            <img src="../assets/images/<?= $row['photo']?>" alt="<?= $row['photo']?>"  class="img-fluid">   
                    <?php                             
                            }
                    ?>

                   
                </div>
                

                <form action="../actions/edit-user.php" method="post" enctype="multipart/form-data">
                    
                    
                    <div class="text-center">
                        <input type="file" name="photo" class="form-control w-50 d-inline-block">
                    </div>
                    
                    <div class="mb-2 mt-5">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" name="first_name" id="first_name" value="<?= $row['first_name']?>" class="form-control">
                        
                    </div>
                    <div class="mb-2">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" name="last_name" id="last_name" class="form-control" value="<?= $row['last_name']?>"> 
                    </div>
                    <div class="mb-2">
                        <label for="username" class="fw-bold form-label">Username</label>
                        <input type="text" name="username" id="username" class="fw-bold form-control"  value="<?= $row['username']?>">
                    </div>

                    <div class="row">
                        <div class="col-6">
                            
                        </div>
                        <div class="col-2">
                            <a href="" class="btn btn-secondary">Cancel</a>
                        </div>
                        <div class="col-4">
                            <button class="btn btn-warning w-100">Save</button>

                        </div>
                    </div>

                    <?php
                        }
                     }
                    ?>
                </form>


            </div>
            
        </main>

        

        <!-- CDN JS Bootstrap -->
         <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>