<?php

require '../../app/app.php';
session_start();



if($_SERVER['REQUEST_METHOD'] === 'POST'){


    $response = array();

    $first_name = sanitize_input($_POST['first_name']);
    $last_name = sanitize_input($_POST['last_name']);
    $title = sanitize_input($_POST['title']);
    $phone_no = $_POST['phone_no'];
    $email = $_POST['email'];
    $confirm_email = $_POST['confirm_email'];
    $timezones = $_POST['timezones'];
    $date_format = $_POST['date_format'];
    $time_format = $_POST['time_format'];

    
    $target_dir = '../../../yyestate/uploads/pictures/';

    $target_file = $target_dir . basename($_FILES["image_file"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["image_file"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $uploadOk = 0;
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["image_file"]["size"] > 5000000) {
        $uploadOk = 0;
    }

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $response['success'] = false;
        $response['message'] = "Sorry, your file was not uploaded.";
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file)) {
            $response['success'] = true;
            $response['message'] = "The file ". htmlspecialchars( basename( $_FILES["image_file"]["name"])). " has been uploaded.";
        } else {
            $response['success'] = false;
            $response['message'] = "Sorry, there was an error uploading your file.";
        }
    }

    if ($result['success'] == false) {

        $response['success'] = false;
        $response['message'] = $result['error'];
    } else {
        $response['success'] = true;
        $response['message'] = 'File uploaded successfully.' . $result['filename'];

    }

    echo json_encode($response);
    exit();
 

}
?>