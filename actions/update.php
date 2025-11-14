<?php
    include "../classes/User.php";

    $user = new User;
    $user->update($_POST,$_FILES);

    //$_post = first_name last_name username
    //$_file = photo


?>