<?php
require '../components/sidebar/nav_sidebar.php';
?>

<!-- Page Wrapper -->
<div class="page-wrapper">

    <!-- Page Content -->
    <div class="content container-fluid">
    
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12 d-flex justify-content-between">

                    <div>
                        <h5 class="page-title">
                        <i class="yyestate-text-primary la la-info-circle"></i>   
                        <span>About</span></h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body px-5 py-5">

                        <div class="row pb-5">
                            <div class="col-md-5">
                                <img src="https://www.assettiger.com/content/img/img1-medium.jpg" alt="AssetTiger Platform" class="img-fluid center-block asset_img">
                            </div>

                            <div class="col-md-7">
                                <p class="text-justify text-wrap">                                        
                                    AssetTiger is a cloud-based asset management tool. Our system is created and managed by the same great team at MyAssetTag.com, a top 500 ecommerce company and the largest online retailer for asset tags.<br><br>
                                    AssetTiger allows you to use your existing asset tags or you can buy tags from myassettag.com and benefit from our design technology, easy-to-customize system, and friendly customer service team. You can count on us for secure, affordable, and user-friendly service. We're continually improving our quality products, so you can experience a better way to organize your assets.
                                    <br><br> Read AssetTiger user reviews at Capterra.com:
                                </p>

                            </div>
                        </div>

                        <!-- Team Section -->

                        <div class="yyestate-section-title">
                            <h2>Leadership Team</h2>
                            <p>Meet the visionaries behind AssetTiger</p>
                        </div>

                        <div class="row justify-content-center">
                            <!-- Blair Brewster -->
                            <div class="col-lg-4 col-md-6">
                                <div class="team-card">
                                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=600" alt="Blair Brewster" class="team-card-img">
                                    <div class="team-card-body">
                                        <h3 class="team-name">Blair Brewster</h3>
                                        <p class="team-role">President</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Chris McClain -->
                            <div class="col-lg-4 col-md-6">
                                <div class="team-card">
                                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=600" alt="Chris McClain" class="team-card-img">
                                    <div class="team-card-body">
                                        <h3 class="team-name">Chris McClain</h3>
                                        <p class="team-role">Chief Executive Officer</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Niall Murphy -->
                            <div class="col-lg-4 col-md-6">
                                <div class="team-card">
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600" alt="Niall Murphy" class="team-card-img">
                                    <div class="team-card-body">
                                        <h3 class="team-name">Niall Murphy</h3>
                                        <p class="team-role">Chief Growth Officer</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                        
    </div>
    <!-- /Page Content -->

    <?php

    require('../views/pages/detail-modals/photos_modal.php')
    ?>




</div>
<!-- /Page Wrapper -->
 


<?php require(APP_PATH . 'components/cdns.php') ?>

<script>
    const help_support_menu = document.getElementById('help_support_menu');
    help_support_menu.querySelector('a').classList.add( 'active-subdrop');

    const about_menu = document.getElementById('about_menu');
    about_menu.classList.add('active');
    
    var $table = $('table#asset_docs_datatable').dataTable();





</script>