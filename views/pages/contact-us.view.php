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
                        <i class="yyestate-text-primary la la-phone"></i>   
                        <span>Contact Us</span></h5>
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
                            <span><i class="yyestate-text-primary fa fa-life-ring pe-3"></i>  Technical Support</span>    
                            <p class="text-justify text-wrap"> 
                                 We love hearing from our customers. If you have any questions about AssetTiger, please call or email us. <br>
                                 Please include your AssetTiger account number-it lets us resolve your request faster and more accurately.
                            </p>
                        </div>


                        <div class="row pb-5">

                            <div class="col-md-4">
                                <div class="border-0 card iconbox iconbox--animate shadow-sm">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-2">
                                                <i class="yyestate-text-primary display-4 las la-map-marker-alt"></i>
                                            </div>
                                            <div class="col-md-10">
                                                <p class="text row align-items-center">  
                                                    <span>Address</span>                                       
                                                    <span>203 Jay St, Suite 800</span>                                          
                                                    <span>Brooklyn, NY 11201, USA</span> 
                                                </p>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border-0 card iconbox iconbox--animate shadow-sm">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-2">
                                                <i class="yyestate-text-primary display-4 las la-phone"></i>
                                            </div>
                                            <div class="col-md-10">
                                                <p class="text row align-items-center">  
                                                    <span>Contact Support</span>                                       
                                                    <span>+1 888-290-7750</span>                                          
                                                    <span>+1 718-797-1900</span> 
                                                </p>
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border-0 card iconbox iconbox--animate shadow-sm">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-2">
                                                <i class="yyestate-text-primary display-4 las la-envelope"></i>
                                            </div>
                                            <div class="col-md-10">
                                                <p class="text row align-items-center">  
                                                    <span>Email</span>                                       
                                                    <span>info@yyestate.com</span>   
                                                </p>
                                            </div>
                                        </div> 

                                    </div>
                                </div>
                            </div>

                        </div>


                        <div class="row">

                            <div class="col-md-12">
                                <div class="border-0 card shadow-sm">
                                    <div class="card-body">
                                        <iframe id="contact_maps" src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d39127.41656567014!2d123.9366!3d10.3413!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sen!2sph!4v1771397817118!5m2!1sen!2sph"  style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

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

    const contact_us_menu = document.getElementById('contact_us_menu');
    contact_us_menu.classList.add('active');
    
    var $table = $('table#asset_docs_datatable').dataTable();





</script>