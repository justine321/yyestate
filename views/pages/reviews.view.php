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
                        <i class="yyestate-text-primary la la-star-o"></i>   
                        <span>Reviews</span></h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->


        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="border-0 card-body d-flex flex-column gap-2 p-4 yyestate-height-100vh">

                        <?php for ($i = 0; $i < 10; $i++) { ?>
                        <!-- Card 1 -->
                        <div class="review-card">
                            <div class="top-row">
                            <div class="user-info">
                                <div class="avatar">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                                </svg>
                                </div>
                                <div>
                                <div class="user-name">Emanuel</div>
                                <div class="user-location">Cluj, Romania</div>
                                </div>
                            </div>
                            <div class="meta-right">
                                <div class="stars">
                                <svg class="star" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                <svg class="star" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                <svg class="star" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                <svg class="star" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                <svg class="star" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                </div>
                                <div class="review-date">Oct. 1, 2024</div>
                            </div>
                            </div>

                            <hr>

                            <div class="review-title">Excellent app</div>
                            <p class="review-text">It is one of the best asset management platforms. I changed about 10 management platforms until I got in touch with Asset Tiger. It is excellent.</p>
                        </div>
                        <!-- /Card 1 -->
                        <?php } ?>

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

    const reviews_menu = document.getElementById('reviews_menu');
    reviews_menu.classList.add('active');
    
    var $table = $('table#asset_docs_datatable').dataTable();





</script>