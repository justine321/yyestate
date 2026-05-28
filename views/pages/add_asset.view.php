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
                    <h5 class="page-title"><i class=" yyestate-text-primary la la-puzzle-piece"></i> <span>Add an Asset</span></h5>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">    
                        <h4 class="card-title"><i class=" yyestate-text-primary la la-puzzle-piece"></i> Asset Details.</h4>                    
                        <form  id="form_user_auth_info" >
                            <div class="form-section">
                                <div class="px-lg-5">
                                    <!-- Description Field - Full Width -->
                                    <div class="row align-items-center form-group mb-3">
                                        <label for="asset_desc" class="col-12 col-sm-3 col-md-2 text-sm-end col-form-label">
                                            Description <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-12 col-sm-9 col-md-10">
                                            <input type="text" class="form-control" id="asset_desc" name="asset_desc" placeholder="Enter Description">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- Left Column -->
                                        <div class="col-12 col-lg-6 mb-3 mb-lg-0">
                                            <!-- Asset Tag ID -->
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_tag_id" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Asset Tag ID <span class="text-danger">*</span>
                                                </label>
                                                <div class="col-12 col-sm-8 col-lg-8">
                                                    <input type="text" class="form-control" id="asset_tag_id" name="asset_tag_id" placeholder="Asset Tag ID">
                                                </div>
                                            </div>
                                            
                                            <!-- Purchase Date -->
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_pur_date" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Purchase Date
                                                </label>
                                                <div class="col-12 col-sm-8 col-lg-8">
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i class="las la-calendar-alt"></i></span>
                                                        <input type="date" name="asset_pur_date" id="asset_pur_date" class="form-control req" placeholder="mm/dd/yyyy">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Cost -->
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_cost" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Cost
                                                </label>
                                                <div class="col-12 col-sm-8 col-lg-8">
                                                    <div class="input-group">
                                                        <span class="input-group-text">&#8369;</span>
                                                        <input type="text" name="asset_cost" id="asset_cost" class="form-control req" placeholder="Cost">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Purchase From -->
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_pur_from" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Purchase From
                                                </label>
                                                <div class="col-12 col-sm-8 col-lg-8">
                                                    <input type="text" class="form-control" id="asset_pur_from" name="asset_pur_from" placeholder="Purchase From">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Right Column -->
                                        <div class="col-12 col-lg-6">
                                            <!-- Brand -->
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_brand" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Brand
                                                </label>
                                                <div class="col-12 col-sm-8 col-lg-8">
                                                    <input list="list_asset_brand" class="form-control" name="asset_brand" id="asset_brand" placeholder="Select or type brand">
                                                    <datalist id="list_asset_brand">
                                                        <option value="Asus">
                                                        <option value="Logitech">
                                                        <option value="A4TECH">
                                                    </datalist>
                                                </div>
                                            </div>

                                            <!-- Model -->
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_model" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Model
                                                </label>
                                                <div class="col-12 col-sm-8 col-lg-8">
                                                    <input type="text" class="form-control" id="asset_model" name="asset_model" placeholder="Model">
                                                </div>
                                            </div>

                                            <!-- Serial Number -->
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_serial_no" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Serial Number
                                                </label>
                                                <div class="col-12 col-sm-8 col-lg-8">
                                                    <input type="text" class="form-control" id="asset_serial_no" name="asset_serial_no" placeholder="Serial Number">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>                        
                            <hr>
                            <!-- SITE, LOCATION, CATEGORY AND DEPARTMENT -->
                            <h4 class="card-title"><i class="yyestate-text-primary la la-globe"></i> Site, Location, Category and Department.</h4>                              
                            <div class="form-section">
                                <div class="px-lg-5">

                                    <div class="row">
                                        <!-- Left Column -->
                                        <div class="col-12 col-lg-6 mb-3 mb-lg-0">


                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_site" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Site
                                                </label>
                                                <div class="col-md-6 col-lg-8 col-sm-6 d-flex align-items-center">
                                                    <select class="form-control form-select valid" id="asset_site" name="asset_site">
                                                        <option value="">Select Site</option>
                                                    </select>
                                                    <a class="border btn btn-sm m-1 p-2 yyestate-hover yyestate-w-sm" id="btn_new_site"><i class="las la-plus" aria-hidden="true"></i>New</a>
                                                </div>
                                            </div>


                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_location" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Location
                                                </label>
                                                <div class="col-md-6 col-lg-8 col-sm-6 d-flex align-items-center">
                                                    <select class="form-control form-select valid" id="asset_location" name="asset_location">
                                                        <option value="">Select Location</option>
                                                    </select>
                                                    <a class="border btn btn-sm m-1 p-2 yyestate-hover yyestate-w-sm" id="btn_new_location"><i class="las la-plus" aria-hidden="true"></i>New</a>
                                                </div>


                                            </div>
                                            
                                        </div>

                                        <!-- Right Column -->
                                        <div class="col-12 col-lg-6">
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_category" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Category <span class="text-danger">*</span>
                                                </label>
                                                <div class="col-md-6 col-lg-8 col-sm-6 d-flex align-items-center">
                                                    <select name="asset_category" id="asset_category" class="form-select form-control">
                                                        <option value="1">Select Category</option>
                                                    </select>
                                                    <a class="border btn btn-sm m-1 p-2 yyestate-hover yyestate-w-sm" id="btn_new_category"><i class="las la-plus" aria-hidden="true"></i>New</a>

                                                </div>
                                            </div>
                                            
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_sub_category" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Sub Category
                                                </label>
                                                <div class="col-md-6 col-lg-8 col-sm-6 d-flex align-items-center">
                                                    <select name="asset_sub_category" id="asset_sub_category" class="form-select form-control">
                                                        <option value="1">Select Sub Category</option>
                                                    </select>
                                                    <a class="border btn btn-sm m-1 p-2 yyestate-hover yyestate-w-sm" id="btn_new_sub_category"><i class="las la-plus" aria-hidden="true"></i>New</a>

                                                </div>
                                            </div>
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_department" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Department
                                                </label>
                                                <div class="col-md-6 col-lg-8 col-sm-6 d-flex align-items-center">
                                                    <select name="asset_department" id="asset_department" class="form-select form-control">
                                                        <option value="1">Select Department</option>
                                                    </select>
                                                    <a class="border btn btn-sm m-1 p-2 yyestate-hover yyestate-w-sm" id="btn_new_department"><i class="las la-plus" aria-hidden="true"></i>New</a>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <!-- ASSET PHOTO -->
                            <h4 class="card-title"><i class="yyestate-text-primary la la-image"></i> Asset Photo</h4>  

                                <div class="form-section">
                                    <div class="px-lg-5">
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
                                </div>

                            <hr>
                            <!-- DEPRCIATION -->
                            <h4 class="card-title"><i class="yyestate-text-primary las la-chart-bar"></i> Deprciation</h4>  
                            <div class="form-section">
                                <div class="px-lg-5">

                                    <!-- Description Field - Full Width -->
                                    <div class="row align-items-center form-group mb-3">
                                        <label for="asset_desc" class="col-12 col-sm-3 col-md-2 text-sm-end col-form-label">
                                            Description Asset <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-12 col-sm-9 col-md-10 d-flex">
                                            <input type="radio" class="yyestate-check-radio mr- 10"><span class="m-r-10">Yes</span>
                                            <input type="radio" class="yyestate-check-radio"><span class="m-r-10">No</span>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- Left Column -->
                                        <div class="col-12 col-lg-6 mb-3 mb-lg-0">


                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_depr_cost" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                   Depreciable Cost
                                                </label>
                                                <div class="col-12 col-sm-8 col-lg-8">
                                                    <div class="input-group">
                                                        <span class="input-group-text">&#8369;</span>
                                                        <input type="number" name="asset_depr_cost" id="asset_depr_cost" class="form-control req" >
                                                    </div>
                                                    <span class="d-block yyestate-fs-small">including sales tax, freight and installation</span>
                                                </div>
                                            </div>

                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_salvage_value" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                   Salvage Value
                                                </label>
                                                <div class="col-12 col-sm-8 col-lg-8">
                                                    <div class="input-group">
                                                        <span class="input-group-text">&#8369;</span>
                                                        <input type="number" name="asset_salvage_value" id="asset_salvage_value" class="form-control req" >
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>

                                        <!-- Right Column -->
                                        <div class="col-12 col-lg-6">
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_life" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Asset Life (months)
                                                </label>
                                                <div class="col-12 col-sm-8 col-lg-8">
                                                    <input type="number" name="asset_life" id="asset_life" class="form-control req" >

                                                </div>
                                            </div>
                                            
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_depr_method" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Depreciation Method
                                                </label>
                                                <div class="col-12 col-sm-8 col-lg-8">
                                                    <select name="asset_depr_method" id="asset_depr_method" class="form-select form-control">
                                                        <option value="1">Select Depreciation Method</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row align-items-center form-group mb-3">
                                                <label for="asset_date_acquired" class="col-12 col-sm-4 col-lg-4 text-sm-end col-form-label">
                                                    Date Acquired
                                                </label>
                                                <div class="col-12 col-sm-8 col-lg-8">
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i class="las la-calendar-alt"></i></span>
                                                        <input type="date" name="asset_date_acquired" id="asset_date_acquired" class="form-control req" placeholder="mm/dd/yyyy">
                                                    </div>
                                                    <span class="d-block yyestate-fs-small">Depreciation begin date</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <!-- FUNDING -->
                            <h4 class="card-title"><i class="yyestate-text-primary las la-chart-area"></i> Funding</h4>  

                            <div class="form-section">
                                <div class="px-lg-5">
                                    <div class="row align-items-center form-group mb-3">
                                        <button type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto" id="btn_associate_funding">Associate</button>
                                    </div>
                                </div>
                            </div>

                            <hr>
                        

                            <div class="form-group float-end">
                                <button type="submit" class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_save_changepassword" name="btn_save_changepassword">Save</button>
                                <button type="submit" class="btn btn-sm yyestate-hover border" id="btn_cancel_changepassword" name="btn_cancel_changepassword">Cancel</button>

                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>

                        
    </div>
    <!-- /Page Content -->


        <!-- MODALS ASSOCIATE FUNDING -->
        <div class="modal fade" id="yyestate-modal" data-bs-keyboard="false" data-bs-backdrop="static"
            role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fs-5" id="modal-title">Associate Fund</h5>
                        <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                           >
                        </button>
                    </div>

                    <div class="card border-0">
                        <div class="card-body border-0">
                            <div class="modal-body">

                                <form id="form_associate_funding">
                                    <div class="form-group mb-3">
                                        <label for="asset_funding_source" >
                                            Funding Source
                                        </label>
                                        <select name="asset_funding_source" id="asset_funding_source" class="form-control form-select">
                                            <option value="">Select Fund</option>
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="asset_amount" >
                                            Amount
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">&#8369;</span>
                                            <input type="text" name="asset_amount" id="asset_amount" class="form-control req" placeholder="Philippine Peso">
                                        </div>
                                    </div>

                                    <p class="text-muted">
                                        <strong>Note:</strong> <span class="text-danger">*</span> is a
                                        required field.
                                    </p>

                                    <div class="form-group float-end">
                                        <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_funding"><i class="las la-save"></i> Save</button>
                                        <button class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_funding"><i class="las la-save"></i> Cancel</button>                                                
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /MODAL -->

        <!-- MODALS SITE -->
        <div class="modal fade" id="yyestate-new-site-modal" data-bs-keyboard="false" data-bs-backdrop="static"
            role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fs-5" id="modal-title">Add a Site</h5>
                        <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                           >
                        </button>
                    </div>

                    <div class="card border-0">
                        <div class="card-body border-0">
                            <div class="modal-body">
                                <p class="text">Enter the data about your new site in the fields below and we will add it to your list.</p>

                                <form id="form_asset_site">
                                    <div class="form-group mb-3">
                                        <label for="site_name" >
                                            Site <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="text" name="site_name" id="site_name" class="form-control req" placeholder="Enter Site">
                                        </div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="site_description" >
                                            Description
                                        </label>
                                        <div class="input-group">
                                            <input type="text" name="site_description" id="site_description" class="form-control req" placeholder="Site Description">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="site_address" >
                                            Address
                                        </label>
                                        <div class="input-group">
                                            <input type="text" name="site_address" id="site_address" class="form-control req" placeholder="Site Address">
                                        </div>
                                    </div>


                                    <div class="form-group mb-3">
                                        <label for="site_suit" >
                                           Apt. / Suite
                                        </label>
                                        <div class="input-group">
                                            <input type="text" name="site_suit" id="site_suit" class="form-control req" placeholder="Site Apt. / Suite">
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-md-6">

                                            <div class="form-group mb-3">
                                                <label for="site_city" >
                                                City
                                                </label>
                                                <div class="input-group">
                                                    <input type="text" name="site_city" id="site_city" class="form-control req" placeholder="Site City">
                                                </div>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="site_state" >
                                                State
                                                </label>
                                                <div class="input-group">
                                                    <input type="text" name="site_state" id="site_state" class="form-control req" placeholder="Site State">
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="col-md-6">

                                        
                                            <div class="form-group mb-3">
                                                <label for="site_postal_code" >
                                                Postal Code
                                                </label>
                                                <div class="input-group">
                                                    <input type="text" name="site_postal_code" id="site_postal_code" class="form-control req" placeholder="Site Postal Code">
                                                </div>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="site_country" >
                                                    Country 
                                                </label>
                                                <select name="site_country" id="site_country" class="form-control form-select">
                                                    <option value="">Select Country</option>
                                                </select>
                                            </div>
                                            
                                        </div>
                                    </div>

                                    <p class="text-muted">
                                        <strong>Note:</strong> <span class="text-danger">*</span> is a
                                        required field.
                                    </p>

                                    <div class="form-group float-end">
                                        <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_new_site"><i class="las la-save"></i> Save</button>
                                        <button class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_new_site"><i class="las la-save"></i> Cancel</button>                                                
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /MODAL -->

        <!-- MODALS LOCATION -->
        <div class="modal fade" id="yyestate-site-location-modal" data-bs-keyboard="false" data-bs-backdrop="static"
            role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fs-5" id="modal-title">Add a Location</h5>
                        <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                           >
                        </button>
                    </div>

                    <div class="card border-0">
                        <div class="card-body border-0">
                            <div class="modal-body">
                                <p class="text">Enter the data about your new location in the fields below and we will add it to your list.</p>

                                <form id="form_location_asset">
                                    <div class="form-group mb-3">
                                        <label for="location_site_name" >
                                            Site <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="text" name="location_site_name" id="location_site_name" class="form-control req" placeholder="Enter Site">
                                        </div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="main_site_location" >
                                            Location <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="text" name="main_site_location" id="main_site_location" class="form-control req" placeholder="Location">
                                        </div>
                                    </div>

                                    <p class="text-muted">
                                        <strong>Note:</strong> <span class="text-danger">*</span> is a
                                        required field.
                                    </p>

                                    <div class="form-group float-end">
                                        <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_new_location"><i class="las la-save"></i> Save</button>
                                        <button class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_new_location"><i class="las la-save"></i> Cancel</button>                                                
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /MODAL -->

        <!-- MODALS CATEGORY -->
        <div class="modal fade" id="yyestate-category-modal" data-bs-keyboard="false" data-bs-backdrop="static"
            role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fs-5" id="modal-title">Add a Category</h5>
                        <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                           >
                        </button>
                    </div>

                    <div class="card border-0">
                        <div class="card-body border-0">
                            <div class="modal-body">
                                <p class="text">If you want to add a new category of assets, you’re in the right spot. Add a category for <strong>computer equipment, wireless keyboards</strong> , or any assets you’re working with.</p>

                                <form id="form_asset_category">
                                    <div class="form-group mb-3">
                                        <label for="asset_category" >
                                            Category <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="text" name="asset_category" id="asset_category" class="form-control req" placeholder="Enter Category">
                                        </div>
                                    </div>


                                    <p class="text-muted">
                                        <strong>Note:</strong> <span class="text-danger">*</span> is a
                                        required field.
                                    </p>

                                    <div class="form-group float-end">
                                        <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_new_category"><i class="las la-save"></i> Save</button>
                                        <button class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_new_category"><i class="las la-save"></i> Cancel</button>                                                
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /MODAL -->
        <!-- MODALS SUB CATEGORY -->
        <div class="modal fade" id="yyestate-subcategory-modal" data-bs-keyboard="false" data-bs-backdrop="static"
            role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fs-5" id="modal-title">Add a Sub-Category</h5>
                        <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                           >
                        </button>
                    </div>

                    <div class="card border-0">
                        <div class="card-body border-0">
                            <div class="modal-body">
                                <p class="text">If you want to add a new category of assets, you’re in the right spot. Add a category for <strong>computer equipment, wireless keyboards</strong> , or any assets you’re working with.</p>

                                <form id="form_asset_subcategory">
                                    <div class="form-group mb-3">
                                        <label for="asset_category" >
                                            Category <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <select name="asset_category" id="asset_category" class="form-control form-select">
                                                <option value="1">Select Category</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="asset_category" >
                                            Sub Category <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="text" name="asset_category" id="asset_category" class="form-control req" placeholder="Enter Sub Category">
                                        </div>
                                    </div>


                                    <p class="text-muted">
                                        <strong>Note:</strong> <span class="text-danger">*</span> is a
                                        required field.
                                    </p>

                                    <div class="form-group float-end">
                                        <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_new_subcategory"><i class="las la-save"></i> Save</button>
                                        <button class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_new_subcategory"><i class="las la-save"></i> Cancel</button>                                                
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /MODAL -->

        <!-- MODALS DEPARTMENT -->
        <div class="modal fade" id="yyestate-department-modal" data-bs-keyboard="false" data-bs-backdrop="static"
            role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fs-5" id="modal-title">Add a Department</h5>
                        <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                           >
                        </button>
                    </div>

                    <div class="card border-0">
                        <div class="card-body border-0">
                            <div class="modal-body">
                                <p class="text">Add <strong>departments</strong>  that own or house the particular assets. Make them as broad or as specific as you want. <strong>Departments</strong> can be <i> 'Accounting', 'Marketing', or 'Executive'</i> . Customize to your particular need.</p>

                                <form id="form_asset_department">
                                    <div class="form-group mb-3">
                                        <label for="asset_department" >
                                            Department <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="text" name="asset_department" id="asset_department" class="form-control req" placeholder="Enter Department">
                                        </div>
                                    </div>


                                    <p class="text-muted">
                                        <strong>Note:</strong> <span class="text-danger">*</span> is a
                                        required field.
                                    </p>

                                    <div class="form-group float-end">
                                        <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_new_category"><i class="las la-save"></i> Save</button>
                                        <button class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_new_category"><i class="las la-save"></i> Cancel</button>                                                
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

<script>
    
    const assets_menu = document.getElementById('assets_menu');
    assets_menu.querySelector('a').classList.add( 'active-subdrop');

    const asset_menu = document.getElementById('asset_menu');
    asset_menu.classList.add('active');

    $(document).ready(function(){

        //OPEN DYNAMIC MODAL FORM
        openDynamicModal('btn_associate_funding', 'form_associate_funding', 'yyestate-modal');
        openDynamicModal('btn_new_site', 'form_asset_site', 'yyestate-new-site-modal');
        openDynamicModal('btn_new_location', 'form_location_asset', 'yyestate-site-location-modal');
        openDynamicModal('btn_new_category', 'form_asset_category', 'yyestate-category-modal');
        openDynamicModal('btn_new_sub_category', 'form_asset_subcategory', 'yyestate-subcategory-modal');
        openDynamicModal('btn_new_department', 'form_asset_department', 'yyestate-department-modal');

        //CLOSE WITH RESET FORM
        closeDynamicModal('btn-close', 'form_associate_funding', 'yyestate-modal');
        closeDynamicModal('btn-close', 'form_asset_site', 'yyestate-new-site-modal');
        closeDynamicModal('btn-close', 'form_location_asset', 'yyestate-site-location-modal');
        closeDynamicModal('btn-close', 'form_asset_category', 'yyestate-category-modal');
        closeDynamicModal('btn-close', 'form_asset_subcategory', 'yyestate-subcategory-modal');
        closeDynamicModal('btn-close', 'form_asset_department', 'yyestate-department-modal');

        //PREVIEW USER IMAGE UPLOAD
        $('#file').on('change', function() {
            const file = $(this).prop('files')[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#preview').attr('src', e.target.result).addClass('w-100 h-100');
                };
                reader.readAsDataURL(file);
            } else {
                $('#preview').attr('src', '');
            }
        });

    });






</script>