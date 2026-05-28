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
                        <i class="yyestate-text-primary la la-briefcase"></i>   
                        <span>Company Information</span></h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">  

                        <form  id="form_company_info" >
                            <div class="form-section">

                                <!-- COMPANY LOGO -->
                                <div class="container-fluid">
                                    <h4 class="card-title"> <i class="yyestate-text-primary la la-image"></i>  Company Logo</h4> 

                                    <div class="form-group text-center">
                                        <label class="upload-avatar">
                                            <input type="file" id="file" name="file">

                                            <!-- Image preview -->
                                            <img class="preview" />

                                            <!-- Upload indicator -->
                                            <div class="overlay">
                                                <img id="preview" src="https://cdn-icons-png.flaticon.com/512/685/685686.png" alt="Upload">
                                                <span>Upload Photo</span>
                                            </div>
                                        </label>
                                        <span class="d-block">Only (JPG, GIF, PNG) are allowed</span>
                                    </div>
                                </div>

                                <hr>
                                <div class="container-fluid">
                                    <div class="row">

                                        <!-- COMPANY DETAILS -->
                                        <div class="col-lg-6">
                                            <h4 class="card-title mb-4">
                                                <i class="yyestate-text-primary la la-briefcase"></i> Company Details
                                            </h4>

                                            

                                            <div class="form-group row align-items-center">
                                                <label class="col-sm-4 col-form-label text-right text-muted">Company</label>
                                                <div class="col-sm-8">
                                                    <p class="mb-0 fw-bold">Relaf</p>
                                                </div>
                                            </div>

                                            <div class="form-group row align-items-center">
                                                <label class="col-sm-4 col-form-label text-right text-muted">Address</label>
                                                <div class="col-sm-8">
                                                    <p class="mb-0 fw-bold">Singsing, Balamban</p>
                                                </div>
                                            </div>

                                            <div class="form-group row align-items-center">
                                                <label class="col-sm-4 col-form-label text-right text-muted">Apt./Suite</label>
                                                <div class="col-sm-8">
                                                    <p class="mb-0 fw-bold"></p>
                                                </div>
                                            </div>

                                            <div class="form-group row align-items-center">
                                                <label class="col-sm-4 col-form-label text-right text-muted">City</label>
                                                <div class="col-sm-8">
                                                    <p class="mb-0 fw-bold">Balamban</p>
                                                </div>
                                            </div>

                                            <div class="form-group row align-items-center">
                                                <label class="col-sm-4 col-form-label text-right text-muted">State</label>
                                                <div class="col-sm-8">
                                                    <p class="mb-0 fw-bold">Cebu</p>
                                                </div>
                                            </div>

                                            <div class="form-group row align-items-center">
                                                <label class="col-sm-4 col-form-label text-right text-muted">Postal Code</label>
                                                <div class="col-sm-8">
                                                    <p class="mb-0 fw-bold">6041</p>
                                                </div>
                                            </div>

                                            <div class="form-group row align-items-center">
                                                <label class="col-sm-4 col-form-label text-right text-muted">Country</label>
                                                <div class="col-sm-8">
                                                    <p class="mb-0 fw-bold">Philippines</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- TIMEZONE & CURRENCY -->
                                        <div class="col-lg-6">
                                            <h4 class="card-title mb-4">
                                                <i class="yyestate-text-primary la la-clock"></i> Timezone & Currency
                                            </h4>

                                            <div class="form-group row align-items-center">
                                                <label class="col-sm-4 col-form-label text-right text-muted">Timezone</label>
                                                <div class="col-sm-8">
                                                    <p class="mb-0 fw-bold">(GMT +8:00) Taipei</p>
                                                </div>
                                            </div>

                                            <div class="form-group row align-items-center">
                                                <label class="col-sm-4 col-form-label text-right text-muted">Currency</label>
                                                <div class="col-sm-8">
                                                    <p class="mb-0 fw-bold">Philippines Peso (PHP ₱)</p>
                                                </div>
                                            </div>

                                            <div class="form-group row align-items-center">
                                                <label class="col-sm-4 col-form-label text-right text-muted">Date Format</label>
                                                <div class="col-sm-8">
                                                    <p class="mb-0 fw-bold">MM/dd/yyyy</p>
                                                </div>
                                            </div>

                                            <div class="form-group row align-items-center">
                                                <label class="col-sm-4 col-form-label text-right text-muted">Financial Year begins</label>
                                                <div class="col-sm-8">
                                                    <p class="mb-0 fw-bold">January 1</p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <hr>


                            </div>

                        
                      

                            <div class="form-group float-end d-none">
                                <button type="submit" class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_save_upload" name="btn_save_upload">Add to List</button>
                                <button type="button" id="btn_new_audit" class="btn btn-sm yyestate-hover border"><i class="las la-plus"></i>New Audit</button>
                                <button type="button" id="btn_manage_audit" class="btn btn-sm yyestate-hover border"><i class="las la-cog"></i> Manage Audit</button>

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
        const advanced_menu = document.getElementById('advanced_menu');
    advanced_menu.querySelector('a').classList.add( 'active-subdrop');

    const company_menu = document.getElementById('company_menu');
    company_menu.classList.add('active');
    
    var $table = $('table#asset_docs_datatable').dataTable();


     openDynamicModal('btn_new_audit', 'form_company_info', 'audit-modal');

     $(document).on('click', '#btn_new_audit', function(){
        $('#set_manage_audit').addClass('d-none');
        $('#set_audit_name').removeClass('d-none');

        $('h5#modal-title').empty().text('Add an Audit');
     });

    $(document).on('click', '#btn_manage_audit', function(){
        $('#set_manage_audit').removeClass('d-none');
        $('#set_audit_name').addClass('d-none');
        $('h5#modal-title').empty().text('Manage Audits');

        $('#audit-modal').modal('show');

     });

</script>