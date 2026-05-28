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
                <div class="col-sm-12">
                    <h5 class="page-title"><i class=" yyestate-text-primary la la-cloud-upload"></i> <span>Export Tables</span></h5>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">    
                        <h4 class="card-title">Step 1: Select Table</h4>       
                        <form  id="form_user_auth_info" >
                            <div class="form-section">
                                <div class="px-lg-5">

                                    <div class="row">
                                        <!-- Left Column -->
                                        <div class="col-12 col-lg-4 mb-3 mb-lg-0">
                                            <div class="form-group">
                                                <label for="export_select_table">Export Table</label>
                                                <select name="export_select_table" id="export_select_table" class="form-select form-control"></select>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>                        
                            <hr>
                      

                            <div class="form-group float-end">
                                <button type="submit" class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_save_upload" name="btn_save_upload">Upload File</button>
                                <button type="button" id="btn_download_template" class="btn btn-sm yyestate-hover border"><i class="las la-cloud-download-alt"></i> Download Template</button>
                                <button type="button" id="btn_download_template_field_limit" class="btn btn-sm yyestate-hover border"><i class="las la-cloud-download-alt"></i> Download Field Limits</button>

                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>

                        
    </div>
    <!-- /Page Content -->

</div>
<!-- /Page Wrapper -->
 


<?php require(APP_PATH . 'components/cdns.php') ?>

<script>
    
    const tools_menu = document.getElementById('tools_menu');
    tools_menu.querySelector('a').classList.add( 'active-subdrop');

    const export_menu = document.getElementById('export_menu');
    export_menu.classList.add('active');

    console.log("import tools view")

</script>