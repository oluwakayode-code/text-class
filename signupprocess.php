<?php
session_start();
if (isset($_POST['submit'])) 
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $fullname = $_POST['fullname'];
    $id = $_POST['id']; 
    

    ?>