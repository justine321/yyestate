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
                        <i class="yyestate-text-primary la la-cog"></i>   
                        <span>Manage Dashboard</span></h5>
                    </div>
                </div>




            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">

                            <div class="row" >
                                <div class="col-md-12">
                                    <!-- <div class="card ">
                                        <div class="card-body"> -->
                                            <div class="row mb-2">
                                                <div class="col-md-8 yyestate-p-r-0">
                                                    <ul class="nav nav-tabs nav-tabs-top">
                                                        <li class="nav-item"><a class="nav-link active" id="btn_tab_widgets" name="btn_tab_widgets" href="#widgets_tab_content" data-bs-toggle="tab">Widgets</a></li>
                                                        <li class="nav-item"><a class="nav-link" id="btn_tab_charts" name="btn_tab_charts" href="#chart_tab_contents" data-bs-toggle="tab">Charts</a></li>
                                                    </ul>
                                                </div>
                                                <div class="border-bottom col-md-4 yyestate-p-l-0">
                                                    <div class="text-end">
                                                        <a href="#" class="btn btn-sm yyestate-text-white yyestate-bg-primary">Save Changes</a>
                                                        <a href="#" class="btn btn-sm yyestate-hover border" ><i class="las la-play"></i> How it Works?</a>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-0 pt-1 tab-content yyestate-list-tab-content">
                                                
                                                <div class="tab-pane show active p-2" id="widgets_tab_content">
                                                    <p class="text">To activate a widget drag it to the 'Selected Widget' section. To deactivate, drag it back.</p>
                                                    <div class="row hide-scroll yyestate-modal-max-height">
                                                        <div class="col-md-4">
                                                            <div class="card">
                                                                <div class="card-body">
                                                                    <p class="text">Available Widgets</p>
                                                                    <div class="container">

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="card">
                                                                <div class="card-body">
                                                                    <p class="text">Selected Widgets</p>
                                                                    <div class="container">

                                                                    </div>


                                                                </div>
                                                            </div>
                                                       


                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- STOCK IMAGES CONTENT -->
                                                <div class="tab-pane show p-2" id="chart_tab_contents">
                                                    <p class="text">To activate a chart drag it to the 'Selected Charts' section. To deactivate, drag it back.</p>
                                                    <div class="row hide-scroll yyestate-modal-max-height">
                                                        <div class="col-md-4">
                                                            <div class="card">
                                                                <div class="card-body">
                                                                     <p class="text">Available Charts</p>
                                                                     <div class="container">

                                                                     </div>


                                                                </div>
                                                            </div>
                                                       


                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="card">
                                                                <div class="card-body">
                                                                     <p class="text">Selected Charts</p>
                                                                    <div class="container">
                                                                        
                                                                     </div>


                                                                </div>
                                                            </div>
                                                       


                                                        </div>
                                                    </div>
                                                </div>
                                            <!-- </div>
                                        </div> -->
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
    const setup_menu = document.getElementById('setup_menu');
    setup_menu.querySelector('a').classList.add( 'active-subdrop');

    const manage_dashboard_menu = document.getElementById('manage_dashboard_menu');
    manage_dashboard_menu.classList.add('active');
    
    var $table = $('table#asset_docs_datatable').dataTable();





</script>