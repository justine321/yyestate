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
                        <i class="yyestate-text-primary la la-youtube-play"></i>   
                        <span>Videos</span></h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->


        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="border-0 card-body p-3">
                        <h4 class="card-tile">
                            <i class="yyestate-text-primary la la-youtube-play pe-3"></i>   
                            <span>YYESTATES VIDEOS</span>
                        </h4>              
                        



                        <div class="video-card p-2">

                            <!-- Video Section -->
                            <div class="video-wrapper">

                                <video controls poster="thumbnail.jpg">
                                <source src="your-video.mp4" type="video/mp4">
                                </video>
                            

                            </div>

                            <!-- Description Section -->
                            <div class="card-body">
                            <span class="card-tag">Design · Tutorial</span>
                            <h2 class="card-title">The Art of Minimal Interfaces</h2>
                            <p class="card-description">
                                Explore the principles behind restrained, purposeful design — where every element earns its place and silence speaks as loudly as form.
                            </p>

                            <div class="card-footer-row">
                                <div class="author-info">
                                <div class="author-avatar">AK</div>
                                <div>
                                    <div class="author-name">A. Kimura</div>
                                    <div class="author-date">Feb 18, 2026</div>
                                </div>
                                </div>
                                <a class="watch-btn" href="#">Watch</a>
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

    const videos_menu = document.getElementById('videos_menu');
    videos_menu.classList.add('active');
    
    var $table = $('table#asset_docs_datatable').dataTable();





</script>