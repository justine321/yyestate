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
                        <i class="yyestate-text-primary las la-tasks"></i> 
                        <span>Sub Categories</span></h5>
                    </div>
                    <div>
                        <button type="button" id="btn_new_categories" name="btn_new_categories"  class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto "> <i class="la la-plus"></i> Add New Sub Category</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">

                        <div class="table-responsive card-body" id="asset_datatable_wrapper">
                            <div class="mb-4 d-flex justify-content-between">
                                <div class="align-items-center d-flex gap-2">
                                    <h4 class="card-title mb-0"><i class=" yyestate-text-primary la la-list"></i> List of Sub Categories</h4>
                                </div>

                                <div class="d-flex gap-1">

                                    <div class="align-items-center d-flex gap-2">
                                        <button type="button" id="btn_import_location" onclick="location.href='../pages/import.php?ref=customers'" class="btn btn-sm yyestate-hover border"><i class="la la-cloud-upload"></i></i> Import Locations</button>
                                    </div>

                                </div>
                            </div>                    
                        
                            <hr>



                            <h6 class="card-title text-wrap fw-nomral fs-6">You may also add Sub Categories. Sub Categories are a subset of Categories. For example, the Sub Categories may be different types of Categories. The Sub Category may be a specific type or name within the Category. Select a Category and add your list of Sub Categories here.</h6>
                            
                            <div class="form-group row align-items-center">
                                <div class="col-md-1">
                                    <label for="site_location" class="form-label">Select a Site</label>
                                </div>
                                <div class="col-md-3">
                                    <select name="site_location" id="site_location" class="form-select form-control">
                                        <option value="">Select Site</option>
                                    </select>
                                </div>
                            </div>



                        </div>

                    </div>
                </div>
            </div>
        </div>

                        
    </div>
    <!-- /Page Content -->

    <!-- MODALS NEW Location -->
    <div class="modal fade" id="new-categories-modal" data-bs-keyboard="false" data-bs-backdrop="static"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="modal-title">Add a Category</h5>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class="border-0 card mb-0">
                    <div class="border-0 card-body">
                        <div class="modal-body">

                            <p class="text">If you want to add a new category of assets, you’re in the right spot. Add a category for computer equipment, wireless keyboards, or any assets you’re working with.</p>

                            <form id="form_new_customer">
                                <div class="form-group mb-3">
                                    <label for="categories" >
                                        Category <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <select name="categories" id="categories" class="form-control form-select"></select>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="sub-categories" >
                                        Sub-Category <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="sub-categories" id="sub-categories" class="form-control" >
                                    </div>
                                </div>

                                <p class="text-muted">
                                    <strong>Note:</strong> <span class="text-danger">*</span> is a
                                    required field.
                                </p>

                                <div class="form-group float-end">
                                    <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_new_location"> Save</button>
                                    <button class="btn btn-sm yyestate-hover border" type="button" id="btm_cancel_new_person" data-bs-dismiss="modal"> Cancel</button>                                                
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
    const setup_menu = document.getElementById('setup_menu');
    setup_menu.querySelector('a').classList.add( 'active-subdrop');

    const sub_category_menu = document.getElementById('sub_category_menu');
    sub_category_menu.classList.add('active');
    


    openDynamicModal('btn_new_categories', 'form_new_categories', 'new-categories-modal');





</script>