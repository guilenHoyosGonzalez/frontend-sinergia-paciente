<?php

include_once '../model/users/userModel.php';

class usersController{

    function login(){
        $user = $_POST['email'];
        $password = $_POST['password'];
 
    
        $userModel = new UserModel();
        $userModel->login($user, $password);
    }
    
}

?>
