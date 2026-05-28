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
                    <h5 class="page-title"><i class=" yyestate-text-primary la la-cloud-upload"></i> <span>Import Wizard</span></h5>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">    
                        <h4 class="card-title">Step 1: Upload Files</h4>       
                        <h6 class="card-title text-wrap fw-nomral fs-6">
                           Import assets using an Excel spreadsheet. Download our template, fill it in, and upload. Also download 'Field Limits Info' to make sure your data is within character limits for all fields. There is no limit on the number of assets you can have. But you can import up to 5,000 records in one spreadsheet.
                        </h6>             
                        <p class="text">
                            If you need assistance in uploading your assets, please feel free to email your spreadsheet to <a href="">inofo@yyestate.com</a>. We’ll take care of the rest.
                        </p>
                        <form  id="form_import" >
                            <div class="form-section">
                                
                                <div class="px-lg-5">

                                    <div class="row">
                                        <!-- Left Column -->
                                        <div class="col-12 col-lg-4 mb-3 mb-lg-0">

                                            <div class="form-group">
                                                <label for="import_select_table">Import in to</label>
                                                <select name="import_select_table" id="import_select_table" class="form-select form-control"></select>
                                            </div>

                                        </div>

                                        <!-- Right Column -->
                                        <div class="col-12 col-lg-4">
                                            <div class="form-group">
                                                <label for="">Select File</label>
                                                <input type="file" name="asset_pur_date" id="asset_pur_date" class="form-control">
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

    const import_menu = document.getElementById('import_menu');
    import_menu.classList.add('active');

    console.log("import tools view")

</script>