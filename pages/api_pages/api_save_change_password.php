<?php

require '../../app/app.php';
session_start();



if($_SERVER['REQUEST_METHOD'] === 'POST'){


    $response = array();

    $current_pass = $_POST['current_pass'];
    $con_password = $_POST['con_password'];

    $response = array();

    $response['data'] = array(
        'current_pass' => $current_pass,
        'con_password' => $con_password
    );

    echo json_encode($response);
    exit();
 
}
?>