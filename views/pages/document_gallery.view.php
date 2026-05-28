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
                        <i class="yyestate-text-primary la la-inbox"></i>   
                        <span>Documents Galery</span></h5>
                    </div>
                </div>




            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">

                        <div class="table-responsive card-body" id="asset_document_wrapper">
                            <div class="mb-4 align-items-center d-flex justify-content-between">
                                    <h4 class="card-title mb-0"><i class=" yyestate-text-primary la la-inbox"></i>Manage Documents</h4>
                                    <div>
                                        <button type="button" id="btn_add_document" name="btn_add_document" class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto "> <i class="las la-upload"></i>Upload Document</button>
                                    </div>
                            </div>                    
                        
                            <hr>

                            <h6 class="card-title text-wrap fw-nomral fs-6">Easily keep your documents accessible. Assign documents to specific assets by viewing the details of the individual documents and attaching them.</h6>
                            <table id="asset_docs_datatable" class="yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped">
                                <thead>
                                    <tr>
                                        <th class="text-center">Active</th>
                                        <th>Title</th>
                                        <th>Vendor</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php for ($i = 0; $i < 2; $i++) { ?>
                                    <tr>
                                        <td class="text-center"><i class="las la-check-circle text-success"></i></td>
                                        <td>ASSET-001</td>
                                        <td>Asset Description</td>
                                        <td>Brand</td>
                                        <td>2023-01-01</td>
                                        <td class="text-center">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button type="button" class="btn btn-sm yyestate-hover border"><i class="las la-edit"></i>Edit</button>
                                                <button type="button" class="btn btn-sm yyestate-hover border"><i class="las la-eye"></i>View</button>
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
    <!-- /Page Content -->


    <!-- MODALS -->
    <div class="modal fade" id="document-modal" data-bs-keyboard="false" data-bs-backdrop="static"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="modal-title">Upload Document</h5>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class="border-0 card mb-0">
                    <div class="border-0 card-body">
                        <div class="modal-body">

                            <form id="form_document">
                                <div class="form-group mb-3">
                                    <label for="docs_description" >
                                        Description <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="docs_description" id="docs_description" class="form-control req" >
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="company" >
                                       Document <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="file" name="docs_file" id="docs_file" class="form-control" >
                                    </div>
                                </div>

                                <p class="text-muted">
                                    <strong>Note:</strong> <span class="text-danger">*</span> is a
                                    required field.
                                </p>

                                <div class="form-group float-end">
                                    <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_upload"> Upload</button>
                                    <button class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_upload" data-bs-dismiss="modal"> Cancel</button>                                                
                                </div>
                            </form>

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
<script src="../assets/js/yyestate_custom_daterange.js"></script>

<script>
    const tools_menu = document.getElementById('tools_menu');
    tools_menu.querySelector('a').classList.add( 'active-subdrop');

    const document_menu = document.getElementById('document_menu');
    document_menu.classList.add('active');
    
    var $table = $('table#asset_docs_datatable').dataTable();
     openDynamicModal('btn_add_document', 'form_document', 'document-modal');


</script>