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
                        <i class="yyestate-text-primary la la-edit"></i>   
                        <span>Funding Audit</span></h5>
                    </div>
                </div>




            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">         

                        <form  id="form_Funding " >
                            
                            <h4 class="card-title">Step 1: Set Audit Name</h4>  
                            <div class="form-section">
                                
                                <div class="px-lg-5">

                                    <div class="row">
                                        <!-- Left Column -->
                                        <div class="col-12 col-lg-4 mb-3 mb-lg-0">

                                            <div class="form-group">
                                                <label for="import_select_table">Audit Name <span class="text-danger">*</span></label>
                                                <select name="import_select_table" id="import_select_table" class="form-select form-control"></select>
                                                <p class="text text-sm">Start a new audit or update an ongoing audit.</p>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <hr>
                            </div>


                            <h4 class="card-title">Step 2: Audit Site and Location</h4>
                            <p class="text">Select the desired audit Site and Location</p>  

                            <div class="px-lg-5">

                                <div class="row">
                                    <!-- Left Column -->
                                    <div class="col-12 col-lg-4 mb-3 mb-lg-0">
                                        <div class="form-group">
                                            <label for="import_select_table">Audit Site <span class="text-danger">*</span></label>
                                            <select name="import_select_table" id="import_select_table" class="form-select form-control"></select>
                                            <p class="text text-sm">Start a new audit or update an ongoing audit.</p>
                                        </div>

                                    </div>

                                    <!-- Right Column -->
                                    <div class="col-12 col-lg-4">
                                        <div class="form-group">
                                            <label for="import_select_table">Audit Location <span class="text-danger">*</span></label>
                                            <select name="import_select_table" id="import_select_table" class="form-select form-control"></select>
                                            <p class="text text-sm">Start a new audit or update an ongoing audit.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <h4 class="card-title">Step 3: Add Assets to List</h4> 
                            <p class="text">Add assets to the list for the above selected Audit Site and Location.</p>

                            <div class="px-lg-5">

                                <div class="row">
                                    <!-- Left Column -->
                                    <div class="col-12 col-lg-12 mb-3 mb-lg-0">
                                        <div class="form-group">
                                            <label for="import_select_table">Category<span class="text-danger">*</span></label>
                                            <select name="import_select_table" id="import_select_table" class="form-select form-control w-50"></select>
                                            <p class="text text-sm">Optionally you can filter the results by selecting a category.</p>
                                        </div>

                                    </div>

                                    <!-- Right Column -->
                                    <div class="col-12 col-lg-12">
                                        <div class="form-group">
                                            <label for="import_select_table">If you have a list of assets to audit, enter Asset IDs comma separated or one entry in each line.</label>
                                            <textarea name="audit_notes" id="audit_notes" class="form-control yyestate-textarea"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>
                      

                            <div class="form-group float-end">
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

    <!-- MODALS NEW customers -->
    <div class="modal fade" id="audit-modal" data-bs-keyboard="false" data-bs-backdrop="static"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="modal-title">Add an Audit</h5>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class="border-0 card mb-0">
                    <div class="border-0 card-body">
                        <div class="modal-body">

                        <div id="set_audit_name">
                            <form id="form_document">
                                <div class="form-group mb-3">
                                    <label for="docs_description" >
                                        Audit Name 
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="docs_description" id="docs_description" class="form-control req" >
                                    </div>
                                </div>


                                <div class="form-group float-end">
                                    <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_audit"> Add</button>
                                    <button class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_audit" data-bs-dismiss="modal"> Cancel</button>                                                
                                </div>
                            </form>
                        </div>

                        <div id="set_manage_audit" class="d-none table-responsive">

                            <table id="asset_docs_datatable" class="yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped">
                                <thead>
                                    <tr>
                                        <th>Audit Name</th>
                                        <th>Asset</th>
                                        <th>Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php for ($i = 0; $i < 2; $i++) { ?>
                                    <tr>
                                        <td >Sample name</td>
                                        <td>ASSET-001</td>
                                        <td>Asset Description</td>
                                        <td class="text-center">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button type="button" class="btn btn-sm yyestate-hover border"><i class="las la-edit" id="btn_edit_audit"></i>Edit</button>
                                                <button type="button" class="btn btn-sm yyestate-hover border"><i class="las la-eye" id="btn_view_audit"></i>View</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                            
                        </div>



                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /MODAL -->





</div>
<!-- /Page Wrapper -->
 


<?php require(APP_PATH . 'components/cdns.php') ?>

<script>
        const tools_menu = document.getElementById('tools_menu');
    tools_menu.querySelector('a').classList.add( 'active-subdrop');

    const funding_audit_menu = document.getElementById('funding_audit_menu');
    funding_audit_menu.classList.add('active');
    
    var $table = $('table#asset_docs_datatable').dataTable();


     openDynamicModal('btn_new_audit', 'form_audit', 'audit-modal');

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