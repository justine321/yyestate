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
                        <i class="yyestate-text-primary la la-map-marker"></i> 
                        <span>Sites</span></h5>
                    </div>
                    <div>
                        <button type="button" id="btn_new_sites" name="btn_new_sites"  class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto "> <i class="la la-plus"></i> Add New Sites</button>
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
                                    <h4 class="card-title mb-0"><i class=" yyestate-text-primary la la-list"></i> List of Sites</h4>
                                </div>

                                <div class="d-flex gap-1">

                                    <div class="align-items-center d-flex gap-2">
                                         <button type="button" id="btn_remove_from_list" class="btn btn-sm btn-outline-danger d-none"><i class="la la-times"></i> Remove From List</button>
                                        <button type="button" id="btn_import_sites" onclick="location.href='../pages/import.php?ref=customers'" class="btn btn-sm yyestate-hover border"><i class="la la-cloud-upload"></i></i> Import Sites</button>
                                    </div>

                                </div>
                            </div>                    
                        
                            <hr>

                            <h6 class="card-title text-wrap fw-nomral fs-6">AssetTiger allows you to enter multiple Sites. For example, the Site may be a building or address. This means that you can better track each asset that is assigned to a given Site. A detailed Site makes it easy to find and count each asset.</h6>
                            <table id="asset_datatable" class="yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped">
                                        <thead>
                                            <tr>
                                                <th>Site</th>
                                                <th>Description</th>
                                                <th>Address</th>
                                                <th>Apt. / Suite</th>
                                                <th>City</th>
                                                <th>State</th>
                                                <th>Zip</th>
                                                <th>Country</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        <?php for ($i = 0; $i < 2; $i++) { ?>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" value="<?php echo $i;?>" id="assets_select_item_<?php echo $i;?>" name="assets_select_item[]" class="yyestate-checkbox">
                                                </td>
                                                <td><img src="" alt="Asset Image"></td>
                                                <td>ASSET-001</td>
                                                <td>Asset Description</td>
                                                <td>Brand</td>
                                                <td>2023-01-01</td>
                                                <td>1000.00</td>
                                                <td>Available</td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <button type="button" class="btn btn-sm btn-outline-warning border"><i class="las la-edit"></i></button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger border"><i class="las la-trash"></i></button>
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

    <!-- MODALS NEW PERSONS -->
    <div class="modal fade" id="new-sites-modal" data-bs-keyboard="false" data-bs-backdrop="static"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="modal-title">Add a Sites</h5>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class="border-0 card mb-0">
                    <div class="border-0 card-body">
                        <div class="modal-body">

                            <p class="text">Enter the data about your new site in the fields below and we will add it to your list.</p>

                            <form id="form_new_sites">
                                <div class="form-group mb-3">
                                    <label for="company_sites" >
                                        Sites <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="company_sites" id="company_sites" class="form-control req" >
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="sites_description" >
                                        Description
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="sites_description" id="sites_description" class="form-control" >
                                    </div>
                                </div>


                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label for="site_address" >
                                                Adress
                                            </label>
                                            <div class="input-group">
                                                <textarea rows="30" cols="10" name="site_address" id="site_address" class="form-control yyestate-textarea" > </textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="site_suites" >
                                               Apt. / Suite
                                            </label>
                                            <div class="input-group">
                                                <input type="text" name="site_suites" id="site_suites" class="form-control">
                                            </div>
                                        </div>


                                        <div class="form-group mb-3">
                                            <label for="customer_city" >
                                                City
                                            </label>
                                            <div class="input-group">
                                                <input type="text" name="customer_city" id="customer_city" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="customer_state" >
                                                State
                                            </label>
                                            <div class="input-group">
                                                <input type="text" name="customer_state" id="customer_state" class="form-control">
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-md-6">
                                        
                                        <div class="form-group mb-3">
                                            <label for="customer_country" >
                                                Country 
                                            </label>
                                            <select name="customer_country" id="customer_country" class="form-control form-select">
                                                <option value="">Select Location</option>
                                            </select>
                                        </div>


                                        <div class="form-group mb-3">
                                            <label for="customer_zipcode" >
                                                Postal Code
                                            </label>
                                            <div class="input-group">
                                                <input type="text" name="customer_zipcode" id="customer_zipcode" class="form-control">
                                            </div>
                                        </div>
                                       
                                    </div>
                                </div>

                                <p class="text-muted">
                                    <strong>Note:</strong> <span class="text-danger">*</span> is a
                                    required field.
                                </p>

                                <div class="form-group float-end">
                                    <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btm_save_new_person"> Save</button>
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

    const site_menu = document.getElementById('site_menu');
    site_menu.classList.add('active');
    
    var $table = $('table#asset_datatable').dataTable();


    openDynamicModal('btn_new_sites', 'form_new_sites', 'new-sites-modal');

    let asset_item_id = [];
    let asset_item_id_checkout = [];

    handleSelection(
        asset_item_id_checkout,
        $table,
        $table.find('#assets_select_all'),
        'input[name="assets_select_item[]"]'
    );

    handleSelection(
        asset_item_id,
        $table,
        $table.find('#assets_select_all'),
        'input[name="assets_select_item[]"]'
    );

    // CHECKBOX
    $table.find('input[type="checkbox"]').on('change', function() {
        if($(this).is(':checked')) {
             $(document).find('#btn_remove_from_list').removeClass('d-none');
        }else{
            $(document).find('#btn_remove_from_list').addClass('d-none');
        }
    });
    // REMOVE ITEM FROM THE LIST
    $(document).on('click', '#btn_remove_from_list', function () {
        $table.find('input[type="checkbox"]:checked').closest('tr').remove();
    });





</script>