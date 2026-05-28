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
                    <h5 class="page-title"><i class=" yyestate-text-primary la la-arrows"></i> <span>Legal Matters</span></h5>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">
                        <h4 class="card-title"></h4>


                        <form id="form_asset_legal_matters">
                            <div class="table-responsive card-body" id="asset_datatable_wrapper">
                                <div class="mb-4">
                                    <div class="align-items-center d-flex gap-2">
                                        <h4 class="card-title mb-0 text-wrap">Keep track of your assets within your organization and create an even more detailed history of them.</h4>
                                    
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <button type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_select_assets" name="btn_select_assets"> <i class="la la-plus"></i> Select Assets</button>
                                </div>

                                <hr>

                                <!-- TABLE LIST ITEM -->

                                <div class="table-responsive d-none" id="asset_legal_matters_wrapper">
                                    <div class="d-flex justify-content-between">
                                        <div class="align-items-center d-flex">
                                            <h4 class="card-title mb-0">Asset Pending Legal Matters</h4>
                                        </div>
                                        <button type="button" id="btn_remove_from_list" name="btn_remove_from_list" class="btn btn-sm btn-outline-danger d-none"><i class="la la-times"></i> Remove From List</button>
                                    </div>                    
                                
                                    <hr>
                                    <!-- TABLE LIST ITEM legal_matters -->
                                    <table id="asset_table_legal_matters" class="yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped">
                                        <thead>
                                            <tr>
                                                <th class="text-center"><input type="checkbox" id="assets_select_all" name="assets_select_all" class="yyestate-checkbox"></th>
                                                <th>Asset Image</th>
                                                <th>Asset Tag ID</th>
                                                <th>Description</th>
                                                <th>Brand</th>
                                                <th>Purchase Date</th>
                                                <th>Cost</th>
                                                <th>Status</th>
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
                                                        <button type="button" class="btn btn-sm yyestate-hover border"><i class="las la-eye"></i>View</button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>

                                    <hr>
                                    <!-- FORM SECTION NEW legal_matters -->
                                    <div class="form-section">
                                        <div class="px-lg-5">

                                            <div class="row">
                                                <!-- Left Column -->
                                                <div class="col-12 col-lg-6 mb-3 mb-lg-0">

                                                    <div class="row align-items-center form-group mb-3">
                                                        <label for="legal_matters_site" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                           Schedule <span class="text-danger">*</span>
                                                        </label>
                                                        <div class="col-12 col-sm-8 col-lg-8">
                                                            <?php
                                                                require('../components/template/date_range.php')
                                                            ?>
                                                        </div>
                                                    </div>



                                                    <div class="row align-items-center form-group mb-3">
                                                        <label for="asset_desc" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                        Reserve for
                                                        </label>
                                                        <div class="col-12 col-sm-8 col-lg-8 d-flex gap-2">
                                                            <input type="radio" class="yyestate-check-radio mr- 10"><span class="m-r-10">Person</span>
                                                            <input type="radio" class="yyestate-check-radio mr- 10"><span class="m-r-10">Site / Location</span>
                                                            <input type="radio" class="yyestate-check-radio"><span class="m-r-10">Customer</span>
                                                        </div>
                                                    </div>
                                                                                 
                                                    <!-- SITE AND LOCATION -->
                                                    <div id="asset_reserve_location" >
                                                        <div class="row align-items-center form-group mb-3">
                                                            <label for="" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">Site <span class="text-danger">*</span></label>
                                                            <div class="col-12 col-sm-8 col-lg-8 d-flex gap-2">
                                                                <select name="reseve_site" id="reseve_site" class="form-select form-control">
                                                                    <option value="">Select Site</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="row align-items-center form-group mb-3">
                                                            <label for="" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">Location <span class="text-danger">*</span></label>
                                                            <div class="col-12 col-sm-8 col-lg-8 d-flex gap-2">
                                                                <select name="reseve_location" id="reseve_location" class="form-select form-control">
                                                                    <option value="">Select Location</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>



                                                    <!-- RESERVE PERSON -->
                                                    <div id="asset_reserve_person">

                                                        <div class="row align-items-center form-group mb-3">
                                                            <label for="reserve_persons" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">Persons <span class="text-danger">*</span></label>
                                                            <div class="col-12 col-sm-8 col-lg-8 d-flex gap-2">
                                                                <div class="input-group align-items-center d-flex  justify-content-center">
                                                                    <input list="list_asset_person" class="form-control" name="reserve_persons" id="reserve_persons" placeholder="Select Person">
                                                                    <datalist id="list_asset_person">
                                                                    </datalist>
                                                                    <a class="border btn btn-sm m-1 p-2 yyestate-hover yyestate-w-sm" id="btn_new_persons"><i class="las la-plus" aria-hidden="true"></i>New</a>
                                                                </div>
                                                            </div>

                                                        </div>       
                                                    </div>


                                                    <!-- RESERVE CUSTOMER -->
                                                    <div id="asset_reserve_customer" >

                                                        <div class="row align-items-center form-group mb-3">
                                                            <label for="reserve_customer" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">Customer <span class="text-danger">*</span></label>
                                                            <div class="col-12 col-sm-8 col-lg-8 d-flex gap-2">
                                                                <div class="input-group align-items-center d-flex  justify-content-center">
                                                                    <input list="list_asset_person" class="form-control" name="reserve_customer" id="reserve_customer" placeholder="Select Person">
                                                                    <datalist id="list_asset_person">
                                                                    </datalist>
                                                                    <a class="border btn btn-sm m-1 p-2 yyestate-hover yyestate-w-sm" id="btn_new_customer"><i class="las la-plus" aria-hidden="true"></i>New</a>
                                                                </div>
                                                            </div>

                                                        </div>    

                                                    </div>


                                                    
                                                </div>

                                                <!-- Right Column -->
                                                <div class="col-12 col-lg-6">

                                                    <div class="row align-items-center form-group mb-3">
                                                        <label for="lease_notes" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                            Notes Notes
                                                        </label>
                                                        <div class="col-md-6 col-lg-8 col-sm-6 d-flex align-items-center ">
                                                            <textarea name="lease_notes" id="lease_notes" class="form-control yyestate-textarea" cols="30" rows="10">
                                                            </textarea>
                                                        </div>
                                                    </div>

                                                    <div class="row align-items-center form-group mb-3">
                                                        <label for="asset_department" class="col-12 col-form-label col-lg-4 col-sm-4 d-flex justify-content-end pos-relative text-sm-end">
                                                        <span><input type="checkbox" id="asset_checkbox_email" class="m-r-5 yyestate-checkbox"></span>  Send Confirmation Email
                                                        </label>
                                                        <div class="col-md-6 col-lg-8 col-sm-6 d-flex align-items-center">
                                                            <input type="text" name="asset_legal_matters_email" id="asset_legal_matters_email" class="form-control" placeholder="Email" disabled="disabled">
                                                        </div>
                                                    </div>

                                                    <!-- REMINDERS -->
                                                     <div id="asset_legal_reminders" class="d-none">

                                                        <div class="row align-items-center form-group mb-3">
                                                            <label for="asset_department" class="col-12 col-form-label col-lg-4 col-sm-4 d-flex justify-content-end pos-relative text-sm-end">
                                                            <span><input type="checkbox" id="asset_email_1"  class="m-r-5 yyestate-checkbox"></span>  Reminder Email #1
                                                            </label>
                                                            <div class="col-md-6 col-lg-8 col-sm-6 d-flex align-items-center">
                                                                <input type="number" name="asset_legal_maater_email1" id="asset_legal_maater_email1" class="form-control"disabled="disabled"> Days before Event
                                                            </div>
                                                        </div>


                                                        <div class="row align-items-center form-group mb-3">
                                                            <label for="asset_department" class="col-12 col-form-label col-lg-4 col-sm-4 d-flex justify-content-end pos-relative number-sm-end">
                                                            <span><input type="checkbox" id="asset_email_2" class="m-r-5 yyestate-checkbox"></span>  Reminder Email #2
                                                            </label>
                                                            <div class="col-md-6 col-lg-8 col-sm-6 d-flex align-items-center">
                                                                <input type="number" name="asset_legal_maater_email2" id="asset_legal_maater_email2" class="form-control"disabled="disabled"> Days before Event
                                                            </div>
                                                        </div>

                                                     </div>

                                                </div>
                                            </div>

                                            <hr>

                                            <div class="form-group float-end">
                                                <button type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_save_item_legal_matters" name="btn_save_item_legal_matters">Reserve</button>
                                                <button type="button" class="btn btn-sm yyestate-hover border" id="btn_cancel_item_legal_matters" name="btn_cancel_item_legal_matters">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                        
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

                        
    </div>
    <!-- /Page Content -->

    <!-- MODALS ASSET ITEMS -->
    <div class="modal fade" id="legal_matters-yyestate-modal" data-bs-keyboard="false" data-bs-backdrop="static"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="modal-title">Select Assets</h5>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class="border-0 card mb-0">
                    <div class="border-0 card-body p-0">
                        <div class="modal-body p-0">
                            <div class="table-responsive card-body yyestate-table-max-height" id="asset_datatable_items_wrapper">

                                <form action="" id="form_assets_items">

                                    <table id="asset_datatable" class="yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped mb-5">
                                        <thead>
                                            <tr>
                                                <th class="text-center"><input type="checkbox" id="assets_select_all" name="assets_select_all" class="yyestate-checkbox"></th>
                                                <th>Asset Tag ID</th>
                                                <th>Description</th>
                                                <th>Status</th>
                                                <th>Assign To</th>
                                                <th>Site</th>
                                                <th>Location</th>
                                                <th>legal_matters To</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        <?php for ($i = 0; $i < 2; $i++) { ?>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" value="<?php echo $i;?>"  id="assets_select_item_<?php echo $i;?>" name="assets_select_item[]" class="yyestate-checkbox">
                                                </td>
                                                <td>
                                                    <a href="javascript:void(0);" class="btn_asset_item" id="btn_asset_item" data-asset-id="ASSET-001" data-asset-name="Lenovo ThinkPad">ASSET-001</a>    
                                                </td>
                                                <td>
                                                    <a href="javascript:void(0);" class="btn_asset_desc" id="btn_asset_desc" data-asset-id="ASSET-001" data-asset-desc="Asset Description">Asset Description</a>
                                                </td>
                                                <td>Checked Out</td>
                                                <td>
                                                    <a href="javascript:void(0);" id="btn_asset_assign" data-asset-site="Balamban Farm" data-asset-site-details="Balamban Farm">
                                                        Balamban Farm / Office
                                                    </a>    
                                                </td>
                                                <td>
                                                    <a href="javascript:void(0);" id="btn_asset_site" data-asset-site="Balamban Farm" data-asset-site-details="Balamban Farm">Balamban Farm</a>
                                                </td>
                                                <td>Office</td>
                                                <td></td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                    <hr>
                                    <div class="form-group float-end">
                                        <button type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_add_to_list" name="btn_add_to_list" disabled>Add to List</button>
                                        <button type="button" class="btn btn-sm yyestate-hover border btn-close-modal" id="btn_cancel_assets" name="btn_cancel_assets" data-bs-dismiss="modal">Cancel</button>

                                    </div>

                                </form>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /MODAL -->

    <!-- MODALS ASSET DETAILS -->
    <div class="modal fade" id="legal_matters-yyestate-items-modal" data-bs-keyboard="false" data-bs-backdrop="static"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="modal-title-items">Select Assets</h5>
                    <button type="button" class="btn-close close" id="btn-close-modal-item" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class="border-0 card mb-0">
                    <div class="border-0 card-body p-0">
                        <div class="modal-body p-0">
                            <div class="table-responsive card-body yyestate-table-max-height" id="asset_item_details">

                                <div class="form-section">
                                    <form  id="form_item_details">

                                        <div class="align-items-center row">
                                            <div class="col-md-3">
                                                <img src=" https://www.assettiger.com/xp2/mat/content/images/217423540_i_256.jpg" alt="">
                                            </div>
                                            <div class="col-md-9">
                                                <table class="asset-item-table yyestate-table-odd-color table table-bordered yyestate-table-fs-normal">
                                                    <tr>
                                                        <td class="label">Purchase Date</td>
                                                        <td class="value">05/12/2023</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Purchased from</td>
                                                        <td class="value">TTI</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Cost</td>
                                                        <td class="value">₱35,000.00</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Brand</td>
                                                        <td class="value">Lenovo</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Model</td>
                                                        <td class="value">ThinkPad</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Serial No</td>
                                                        <td class="value">0123456789</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Site</td>
                                                        <td class="value link">Balamban Farm</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Location</td>
                                                        <td class="value">Office</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Category</td>
                                                        <td class="value">Computer equipment</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Sub Category</td>
                                                        <td class="value">&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Department</td>
                                                        <td class="value">Collections</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Assigned to</td>
                                                        <td class="value">Site / Location</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Status</td>
                                                        <td class="value">Checked out</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                        
                                        <hr>
                                        <div class="form-group float-end">
                                            <a type="button" onclick="more_details()" class="btn btn-sm yyestate-text-white yyestate-bg-primary" class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_asset_more_details" name="btn_asset_more_details">More Details</a>
                                            <button type="button" class="btn btn-sm yyestate-hover border btn-close-modal" id="btn_cancel_assets" name="btn_cancel_assets">Cancel</button>

                                        </div>

                                    </form>
                                </div>


                            </div>

                            <div class="table-responsive card-body d-none" id="asset_site_details">

                                <div class="form-section">
                                    <form id="form_site_details">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <table class="table-site-details yyestate-table-odd-color yyestate-data-table table table-bordered yyestate-table-fs-normal">
                                                    <tr>
                                                        <td class="label">Address</td>
                                                        <td class="value">Brgy: Singsing</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Apt./Suite</td>
                                                        <td class="value"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">City</td>
                                                        <td class="value">Balamban</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">State</td>
                                                        <td class="value">Cebu</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Postal Code</td>
                                                        <td class="value">6041</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Country</td>
                                                        <td class="value">Philippines</td>
                                                    </tr>

                                                </table>
                                            </div>
                                        </div>
                                        
                                        <hr>

                                        <div class="form-group float-end mb-0">
                                            <button type="button" class="btn btn-sm yyestate-hover border btn-close-modal" data-bs-dismiss="modal"  data-bs-target="#legal_matters-yyestate-items-modal">Close</button>

                                        </div>

                                    </form>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /MODAL -->


    <!-- MODALS NEW customers -->
    <div class="modal fade" id="legal_matters-new-customer-modal" data-bs-keyboard="false" data-bs-backdrop="static"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="modal-title">Add a Customer</h5>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class="border-0 card mb-0">
                    <div class="border-0 card-body">
                        <div class="modal-body">

                            <form id="form_legal_matters_new_customer">
                                <div class="form-group mb-3">
                                    <label for="person_fullname" >
                                        Fullname <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="person_fullname" id="person_fullname" class="form-control req" >
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="company" >
                                       Company
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="company" id="company" class="form-control" >
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-3">

                                        <div class="form-group mb-3">
                                            <label for="legal_matters_primary_address" >
                                                Primary Address
                                            </label>
                                            <div class="input-group">
                                                <input type="text" name="legal_matters_primary_address" id="legal_matters_primary_address" class="form-control ">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-3">

                                        <div class="form-group mb-3">
                                            <label for="legal_matters_secondary_address" >
                                                Address Secondary
                                            </label>
                                            <div class="input-group">
                                                <input type="text" name="legal_matters_secondary_address" id="legal_matters_secondary_address" class="form-control">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mb-3">
                                            <label for="legal_matters_zip" >
                                                Zip
                                            </label>
                                            <div class="input-group">
                                                <input name="legal_matters_zip" id="legal_matters_zip" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mb-3">
                                            <label for="legal_matters_country" >
                                            Country
                                            </label>
                                            <div class="input-group">
                                                <select name="legal_matters_country" id="legal_matters_country" class="form-control form-select">
                                                <option value="">Select Country</option>
                                            </select>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="legal_matters_phone_no" >
                                                Phone 
                                            </label>
                                            <select name="legal_matters_phone_no" id="legal_matters_phone_no" class="form-control form-select">
                                                <option value="">Select Site</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="legal_matters_cell" >
                                                Cell 
                                            </label>
                                            <input type="text" class="form-control" name="legal_matters_cell" id="legal_matters_cell">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="legal_matters_city" >
                                                City
                                            </label>
                                            <div class="input-group">
                                                <textarea name="legal_matters_city" id="legal_matters_city" class="form-control yyestate-textarea" rows="3" cols="10"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="legal_matters_state" >
                                                State
                                            </label>
                                            <div class="input-group">
                                                <textarea name="legal_matters_state" id="legal_matters_state" class="form-control yyestate-textarea" rows="3" cols="10"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="person_notes" >
                                        Notes 
                                    </label>
                                    <div class="input-group">
                                        <textarea name="person_notes" id="person_notes" class="form-control yyestate-textarea" rows="10" cols="30"></textarea>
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
<script src="/yyestate/assets/js/yyestate_custom_daterange.js"></script>

<script>
    const assets_menu = document.getElementById('assets_menu');
    assets_menu.querySelector('a').classList.add( 'active-subdrop');

    const legal_matters_menu = document.getElementById('legal_matters_menu');
    legal_matters_menu.classList.add('active');
    

    //OPEN DYNAMIC MODAL FORM
    openDynamicModal('btn_select_assets', 'form_assets_items', 'legal_matters-yyestate-modal');
    openDynamicModal('btn_select_assets', 'form_assets_items', 'legal_matters-yyestate-modal');
    openDynamicModal('btn_new_person', 'form_legal_matters_new_customer', 'legal_matters-new-customer-modal');

    

    //CLOSE WITH RESET FORM
    closeDynamicModal('btn-close', 'form_assets_items', 'legal_matters-yyestate-modal');
    closeDynamicModal('btn-close-modal', 'form_assets_items', 'legal_matters-yyestate-modal');
    closeDynamicModal('btn-close', 'form_item_details', 'legal_matters-yyestate-items-modal');


    var $table = $('table#asset_datatable').dataTable();
    var $tablelegal_matters = $('table#asset_table_legal_matters').dataTable();


    // ITEM DETAILS
    $(document).on('click', 'a#btn_asset_item, a#btn_asset_desc', function(){
        let $formAssets = $('form#form_item_details');
        let asset_id = $(this).attr('data-asset-id');
        let asset_name =$(this).attr('data-asset-name');


        $('h5#modal-title-items').empty().text(`${asset_id} - [ ${asset_name} ]`);

        $formAssets.find('#btn_asset_more_details').attr('data-asset-id', asset_id);
        $formAssets.find('#btn_asset_more_details').attr('data-asset-more-details', 'sampleEncryptedData');

        $('div#legal_matters-yyestate-items-modal').modal('show');
    });

    // MORE DETAILS
    $(document).on('click', 'button#btn_asset_more_details', function(){
        let asset_id = $(this).attr('data-asset-id');
        let asset_more_details = $(this).attr('data-asset-more-details');
    });


    let asset_item_id = [];
    let asset_item_id_legal_matters = [];

    handleSelection(
        asset_item_id_legal_matters,
        $tablelegal_matters,
        $tablelegal_matters.find('#assets_select_all'),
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
             $(document).find('#btn_add_to_list').attr('disabled', false);
        }else{
            $(document).find('#btn_add_to_list').attr('disabled', true);
        }
    });

    $tablelegal_matters.find('input[type="checkbox"]').on('change', function() {
        if($(this).is(':checked')) {
             $(document).find('#btn_remove_from_list').removeClass('d-none');
        }else{
            $(document).find('#btn_remove_from_list').addClass('d-none');
        }
    });


    disabledInputTagOnChekced('asset_email_1', 'asset_legal_maater_email1');
    disabledInputTagOnChekced('asset_email_2', 'asset_legal_maater_email2');

    $(document).find('input#asset_checkbox_email').on('change', function() {
        if($(this).is(':checked')) {
            $(document).find('input#asset_legal_matters_email').attr('disabled' , false);
             $(document).find('#asset_legal_reminders').removeClass('d-none').addClass('d-block');

        }else{
            $(document).find('input#asset_legal_matters_email').attr('disabled', true);
             $(document).find('#asset_legal_reminders').removeClass('d-block').addClass('d-none');

        }

    });

    // table remove ITEM FROM THE LIST
    $(document).on('click', '#btn_remove_from_list', function () {
        $tablelegal_matters.find('input[type="checkbox"]:checked').closest('tr').remove();
    });

    // ADD ITEM TO LIST
    $(document).on('click', '#btn_add_to_list', function () {
        console.log(asset_item_id);
        $(document).find('#asset_legal_matters_wrapper').removeClass('d-none').fadeIn();
        $(document).find('#legal_matters-yyestate-modal').modal('hide');
    });


    // SITE DETAILS
    $(document).on('click', 'a#btn_asset_site, a#btn_asset_assign', function(){
        let site_name = $(this).attr('data-asset-site');
        let site_more_details = $(this).attr('data-asset-site-details');
        $('h5#modal-title-items').empty().text(`${site_name}`);
        
        $('div#asset_item_details').addClass('d-none');
        $('div#asset_site_details').relegal_mattersClass('d-none');
        
        $('div#legal_matters-yyestate-items-modal').modal('show');
    });

    // SAVE ITEM legal_matters
    $(document).on('click', 'button#btn_save_item_legal_matters', function(){
        console.log(asset_item_id_legal_matters)
        
    });

    $(document).on('click', 'button#btn_cancel_item_legal_matters', function(){
        const $form_asset_legal_matters = $('form#form_asset_legal_matters');
        $form_asset_legal_matters.trigger('reset');
    })

    function more_details($encryptedData){
        window.location.href = `../pages/detail.php?encryptedData=${$encryptedData}`;
    }
    // CLOSE MODAL
    $(document).on('click', 'button#btn-close-modal-item', function(){

        $('div#asset_site_details').addClass('d-none');
        $('div#asset_item_details').relegal_mattersClass('d-none');

        $('div#legal_matters-yyestate-modal').modal('show');
        $('div#legal_matters-yyestate-items-modal').modal('hide');



    });


// const input       = document.getElementById('dateRange');
// const popup       = document.getElementById('calendarPopup');
// const fromDisplay = document.getElementById('fromDisplay');
// const toDisplay   = document.getElementById('toDisplay');
// const clearBtn    = document.getElementById('clearBtn');
// const applyBtn    = document.getElementById('applyBtn');

// let start    = null;
// let end      = null;
// let baseDate = new Date(2026, 1, 1); // February 2026

// const months = ["January","February","March","April","May","June","July","August","September","October","November","December"];

// function formatDate(d, withYear = true) {
//     if (!d) return '—';
//     const opt = withYear 
//         ? { month: 'short', day: 'numeric', year: 'numeric' }
//         : { month: 'short', day: 'numeric' };
//     return d.toLocaleDateString('en-US', opt);
// }

// function updateDisplays() {
//     fromDisplay.textContent = formatDate(start);
//     toDisplay.textContent   = formatDate(end);
// }

// function createCalendar(container, offsetMonth) {
//     container.innerHTML = '';

//     const date = new Date(baseDate);
//     date.setMonth(date.getMonth() + offsetMonth);

//     const header = document.createElement('div');
//     header.className = 'calendar-header';
//     header.innerHTML = `
//         <span class="month-nav" data-dir="-1">&#10094;</span>
//         <span>${months[date.getMonth()]} ${date.getFullYear()}</span>
//         <span class="month-nav" data-dir="1">&#10095;</span>
//     `;
//     container.appendChild(header);

//     const grid = document.createElement('div');
//     grid.className = 'calendar-grid';
//     container.appendChild(grid);

//     ['Su','Mo','Tu','We','Th','Fr','Sa'].forEach(d => {
//         const el = document.createElement('div');
//         el.className = 'day-name';
//         el.textContent = d;
//         grid.appendChild(el);
//     });

//     const first = new Date(date.getFullYear(), date.getMonth(), 1);
//     const last  = new Date(date.getFullYear(), date.getMonth() + 1, 0);
//     let weekday = first.getDay();

//     for (let i = 0; i < weekday; i++) {
//         grid.appendChild(document.createElement('div'));
//     }

//     const today = new Date();

//     for (let d = 1; d <= last.getDate(); d++) {
//         const dayEl = document.createElement('div');
//         dayEl.classList.add('day');
//         dayEl.textContent = d;

//         const thisDate = new Date(date.getFullYear(), date.getMonth(), d);

//         if (thisDate.toDateString() === today.toDateString()) {
//             dayEl.classList.add('today');
//         }

//         if (start && end && thisDate >= start && thisDate <= end) {
//             dayEl.classList.add('in-range');
//         }
//         if (start && thisDate.toDateString() === start.toDateString()) {
//             dayEl.classList.add('start');
//         }
//         if (end && thisDate.toDateString() === end.toDateString()) {
//             dayEl.classList.add('end');
//         }

//         dayEl.addEventListener('click', () => {
//             if (!start || end) {
//                 start = thisDate;
//                 end = null;
//             } else {
//                 end = thisDate;
//                 if (end < start) [start, end] = [end, start];
//             }
//             renderBothCalendars();   // DO NOT CLOSE
//         });

//         grid.appendChild(dayEl);
//     }

//     header.querySelectorAll('.month-nav').forEach(nav => {
//         nav.addEventListener('click', () => {
//             const dir = parseInt(nav.dataset.dir);
//             baseDate.setMonth(baseDate.getMonth() + dir);
//             renderBothCalendars();
//         });
//     });
// }

// function renderBothCalendars() {
//     createCalendar(document.getElementById('cal1'), 0);
//     createCalendar(document.getElementById('cal2'), 1);
//     updateDisplays();
// }

// function saveAndClose() {
//     if (start && end) {
//         const fmt = d => d.toLocaleDateString('en-US', {
//             month: '2-digit',
//             day: '2-digit',
//             year: 'numeric'
//         });
//         input.value = `${fmt(start)} - ${fmt(end)}`;
//     } else {
//         input.value = '';
//     }
//     popup.style.display = 'none';
// }

// /* ------------------- BEHAVIOR CONTROL ------------------- */

// // open popup
// input.addEventListener('click', (e) => {
//     e.stopPropagation();
//     popup.style.display = 'block';
//     renderBothCalendars();
// });

// // IMPORTANT — prevent date clicks from closing popup
// popup.addEventListener('click', e => e.stopPropagation());

// // click outside closes
// document.addEventListener('click', () => {
//     popup.style.display = 'none';
// });

// // clear button
// clearBtn.onclick = () => {
//     start = null;
//     end   = null;
//     input.value = '';
//     renderBothCalendars();
// };

// // apply button
// applyBtn.onclick = saveAndClose;








</script>