
<?php
// Set headers to prevent caching
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

date_default_timezone_set('Asia/Manila');


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="Smarthr - Bootstrap Admin Template">
    <meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, management, minimal, modern, accounts, invoice, html5, responsive, CRM, Projects">
    <meta name="author" content="Dreamguys - Bootstrap Admin Template">
    <meta name="robots" content="noindex, nofollow">
    <title> Dashboard - YYESTATE</title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="../assetss/yyestatelogo/yyestate-logo.png">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    
    <!-- Lineawesome CSS -->
    <link rel="stylesheet" href="../assets/css/line-awesome.min.css">
    <!-- Datatable CSS -->
    <link rel="stylesheet" href="../assets/css/dataTables.bootstrap4.min.css">
    <!-- <link rel="stylesheet" href="../assets/css/dataTable.css"> -->
    
    <!-- Chart CSS -->
    <link rel="stylesheet" href="../assets/plugins/morris/morris.css">
    
    <!-- FullCalendar CDN -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../assets/css/yyestate_custom_fcalendar.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/yyestate_custom.css">
    <link rel="stylesheet" href="../assets/css/yyestate_custom_daterange.css">
    
</head>

<body >

<!-- Header -->
<div class="header yyestate-header">

    <!-- Logo -->
    <div class="header-left">
        <a href="javascript:void(0)" class="logo">
            <img src="../assetss/yyestatelogo/yyestate-logo-1.png" width="50" alt="yyestate-logo">
        </a>
    </div>
        
    <!-- Header Title -->
    <div class="page-title-box">
        <h3 class="fw-bold">YY Estate<span class="yyestate-text-primary"> Assets</span></h3>
    </div>
    
    <a id="mobile_btn" class="mobile_btn" href="#sidebar"><i class="fa fa-bars"></i></a>
    
    <!-- Header Menu -->
    <ul class="nav user-menu">
        <li class="nav-item ">
            <div class="m-2">
                <a href="../pages/change-log.php?ref=changelog" class=" border-0 dropdown-toggle yyestate-a-navlink yyestate-hover nav-link d-flex" >
                    <i class="la la-clock-o fs-5"></i>  Change Log <span class="yyestate-badge bg-danger text-white">Sep 15</span>
                </a>
            </div>
        </li>


        <li class="nav-item dropdown has-arrow main-drop">
            <a href="#" class="dropdown-toggle yyestate-dropwdown-toggle yyestate-hover nav-link" data-bs-toggle="dropdown">
                <span class="user-img"><img src="<?php echo uiAvatatars('juandelacruz') ;?>" alt="">
                <span class="status online"></span></span>
                <span>Admin</span>
            </a>
            <div class="dropdown-menu yyestate-dropdown-profile border-0">

                <div class="align-items-center row gap-4 p-3">
                    <div class="col col-md-1 cols-sm-1 col-xl-1">
                        <span class="user-img"><img style="width: 3pc;" src="<?php echo uiAvatatars('juandelacruz') ;?>" alt="">
                        <span class="status online"></span></span>
                    </div>
                    <div class="col fs-6 m-l-15 fw-bold">
                        Juan Dela Cruz
                    </div>
                </div>
                <hr class="m-0">
                <div class="profile-menu  p-1">
                    <ul class="list-unstyled">
                        <li class="p-3 pb-1 pt-1 submenu">
                            <a href="/yyestate/pages/profile.php">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <i class="la fs-2 la-user yyestate-text-primary"></i>
                                    </div>
                                    <div class="col">
                                        <span>
                                            My Profile
                                        </span>
                                        </br>
                                        <span class="text-black-50">Account Settings and more</span>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="p-3 pb-1 pt-1 submenu">
                            <a href="/yyestate/pages/changepassword.php">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <i class="fs-2 la la-key yyestate-text-primary" ></i>
                                    </div>
                                    <div class="col">
                                        <span>
                                            Change Password
                                        </span>
                                        </br>
                                        <span class="text-black-50">Password Settings</span>
                                    </div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
                <hr class="m-0">
                <div class="form-group mb-2 p-2 pb-0 text-white">
                    <button href="" type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary">Log Out</button>
                </div>
            </div>
        </li>

    </ul>

    <ul class="nav user-menu yyestate-user-menu">
        <li class="nav-item ">
            <div class="m-2">
                <a href="../pages/add_asset.php" class=" border-0  yyestate-a-navlink yyestate-hover nav-link d-flex">
                    <i class="las fs-5 la-plus-circle"></i>  Add Assets
                </a>
            </div>
        </li>

        <li class="nav-item dropdown">
            <div class="m-2">
                <a href="javascript:void(0);" class="yyestate-search-dropdown border-0 dropdown-toggle yyestate-a-navlink nav-link" data-bs-toggle="dropdown">
                    Search <i class="fa fa-search"></i>
                </a>
                <div class="border-0 dropdown-menu notifications yyestate-dropdown-notif h-100">
                    <div class="noti-content h-auto">
                        <ul class="notification-list">
                            <li class="notification-message">
                                <form id="search_form_control">
                                    <div class="align-items-center d-flex form-group mb-0 pos-relative">
                                        <input class="form-control border-0 w-auto" type="text" placeholder="Search Keyword...">
                                        
                                        <select name="" id="" class="form-select form-control">
                                            <option value="">Assets</option>
                                            <option value="">Maintenance</option>
                                            <option value="">Waranties</option>
                                            <option value="">Contracts</option>
                                            <option value="">Insurance</option>
                                            <option value="">Funding</option>
                                            <option value="">Persons</option>
                                            <option value="">Customers</option>
                                        </select>
                                        <button type="submit" class="border yyestate-hover yyestate-a-navlink btn p-2 rounded-1 w-25"><i class="fs-5 fa fa-search"></i></button>
                                    </div>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            
            </div>
        </li>
    </ul>
    <!-- /Header Menu -->
    
    <!-- Mobile Menu -->
    <div class="dropdown mobile-user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
        <div class="dropdown-menu dropdown-menu-right">
            <a class="dropdown-item" href="../pages/profile.php">My Profile</a>
            <a class="dropdown-item" href="../pages/changepassword.php">Settings</a>
            <a class="dropdown-item" href="index.html">Logout</a>
        </div>
    </div>
    <!-- /Mobile Menu -->
    
</div>
<!-- /Header -->