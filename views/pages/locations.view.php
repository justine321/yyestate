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
                        <i class="yyestate-text-primary la la-map-signs"></i> 
                        <span>Locations</span></h5>
                    </div>
                    <div>
                        <button type="button" id="tbn_new_locations" name="tbn_new_locations"  class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto "> <i class="la la-plus"></i> Add New Location</button>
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
                                    <h4 class="card-title mb-0"><i class=" yyestate-text-primary la la-list"></i> List of Locations</h4>
                                </div>

                                <div class="d-flex gap-1">

                                    <div class="align-items-center d-flex gap-2">
                                         <button type="button" id="btn_remove_from_list" class="btn btn-sm btn-outline-danger d-none"><i class="la la-times"></i> Remove From List</button>
                                        <button type="button" id="btn_import_location" onclick="location.href='../pages/import.php?ref=customers'" class="btn btn-sm yyestate-hover border"><i class="la la-cloud-upload"></i></i> Import Locations</button>
                                    </div>

                                </div>
                            </div>                    
                        
                            <hr>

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

                            <h6 class="card-title text-wrap fw-nomral fs-6">You may also add Locations. Locations are a subset of Sites. For example, the Site may be a building or address. The Location may be a specific room, office or floor within the Site. Select a Site and add your list of Locations here.</h6>
                            <table id="asset_datatable" class="yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <input type="checkbox" id="assets_select_all" name="assets_select_all" class="yyestate-checkbox">
                                                </th>
                                                <th class="w-100">Location</th>
                                                <th >Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        <?php for ($i = 0; $i < 2; $i++) { ?>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" value="<?php echo $i;?>" id="assets_select_item_<?php echo $i;?>" name="assets_select_item[]" class="yyestate-checkbox">
                                                </td>
                                                <td><img src="" alt="Asset Image"></td>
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

    <!-- MODALS NEW Location -->
    <div class="modal fade" id="new-locations-modal" data-bs-keyboard="false" data-bs-backdrop="static"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="modal-title">Add an Location</h5>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class="border-0 card mb-0">
                    <div class="border-0 card-body">
                        <div class="modal-body">

                            <p class="text">Enter the data about your new location in the fields below and we will add it to your list.</p>

                            <form id="form_new_customer">
                                <div class="form-group mb-3">
                                    <label for="sites" >
                                        Site <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <select name="sites" id="sites" class="form-control form-select"></select>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="locations" >
                                        Location <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="locations" id="locations" class="form-control" >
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

    const location_menu = document.getElementById('location_menu');
    location_menu.classList.add('active');
    
    var $table = $('table#asset_datatable').dataTable();

    // SETUP COLUMNS
    $(document).on('click', 'button#btn_setup_columns', function(){
        $('div#setup_column').removeClass('d-none').addClass('d-block');
        $('div#asset_datatable_wrapper').removeClass('d-block').addClass('d-none');
    });
    $(document).on('click', 'button#btn_cancel_setup', function(){
        $('div#setup_column').removeClass('d-block').addClass('d-none');
        $('div#asset_datatable_wrapper').removeClass('d-none').addClass('d-block');


    });

    openDynamicModal('tbn_new_locations', 'form_new_customer', 'new-locations-modal');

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