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
                    <h5 class="page-title"><i class=" yyestate-text-primary la la-list"></i> <span>List of Assets</span></h5>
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
                                    <h4 class="card-title mb-0"><i class=" yyestate-text-primary la la-map-marker"></i> Search Assets</h4>
                                    <button type="button" id="btn_search_criteria" class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto"><i class="la la-search"></i> Search Criteria</button>
                                </div>

                                <div class="d-flex gap-1">
                                    <div class="align-items-center d-flex gap-2 d-none" id="select_controls">
                                        <div class="dropdown" id="select_controls">
                                            <button id="actionBtn" class="btn btn-sm dropdown-toggle pd-sm-10 px-2 yyestate-bg-primary yyestate-text-white yyetate-form-select-sm" type="button" data-bs-toggle="dropdown">
                                                More Actions
                                            </button>

                                            <ul class="dropdown-menu shadow action-menu">
                                                <li><a class="dropdown-item" data-value="broken"><i class="la la-unlink fs-4"></i> Broken</a></li>
                                                <li><a class="dropdown-item" data-value="checkout"><i class="la la-user fs-4"></i> Check out</a></li>
                                                <li><a class="dropdown-item" data-value="checkin"><i class="la la-user fs-4"></i> Check in</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" data-value="dispose"><i class="la la-recycle"></i> Dispose</a></li>
                                                <li><a class="dropdown-item" data-value="donate"><i class="la la-heart"></i> Donate</a></li>
                                                <li><a class="dropdown-item" data-value="lost"><i class="la la-thumbs-o-down fs-4"></i> Lost / Missing</a></li>
                                                <li><a class="dropdown-item" data-value="found"><i class="la la-thumbs-o-up fs-4"></i> Found</a></li>
                                                <li><a class="dropdown-item" data-value="lease"><i class="la la-send"></i> Lease</a></li>
                                                <li><a class="dropdown-item" data-value="lease_return"><i class="la la-send"></i> Lease return</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" data-value="sell"><i class="la la-file-invoice-dollar fs-4t"></i> Sell</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" data-value="delete"><i class="la la-trash"></i> Delete</a></li>
                                            </ul>
                                        </div>



                                        <button type="button" id="btn_mass_updates" class="btn btn-sm yyestate-hover border"><i class="la la-list"></i> Mass Update</button>
                                    </div>


                                    <div class="align-items-center d-flex gap-2">
                                        <button type="button" id="btn_export_excel" class="btn btn-sm yyestate-hover border"><i class="las la-file-excel"></i></i> Export to Excel</button>
                                        <button type="button" id="btn_setup_columns" class="btn btn-sm yyestate-hover border"><i class="la la-cog"></i> Setup Columns</button>
                                    </div>

                                </div>
                            </div>                    
                        
                            <hr>
                            
                            <table id="asset_datatable" class="yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped">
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

                                <?php for ($i = 1; $i <= 1; $i++) { ?>
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" value="<?php echo $i;?>" id="assets_select_item_<?php echo $i;?>" name="assets_select_item[]" class="yyestate-checkbox">
                                        </td>
                                        <td><img src="" alt="Asset Image"></td>
                                                                                        <td>
                                                    <a href="javascript:void(0);" class="btn_asset_item" id="btn_asset_item" data-asset-id="ASSET-001" data-asset-name="Lenovo ThinkPad">ASSET-001</a>    
                                                </td>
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

                        </div>


                        <!-- SEARCH CRITERIA -->
                        <div class="form-section d-none" id="search_criteria">
                            <div class="section-title fs-5"><i class="yyestate-text-primary las la-angle-right"></i> Search Criteria</div>

                            <!-- Row 1 -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Search</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Keyword">
                                        <span class="input-group-text">as</span>
                                        <select class="form-select shadow-none">
                                            <option>Contains</option>
                                            <option>Equals</option>
                                            <option>Starts With</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label">Search fields</label>
                                    <select class="form-select shadow-none">
                                        <option>Asset Tag ID, Brand, Description, Model, Purchased from, Serial No, Color</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Row 2 -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-3">
                                    <label class="form-label">Site</label>
                                    <select class="form-select shadow-none">
                                        <option>All Sites</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Location</label>
                                    <select class="form-select shadow-none">
                                        <option>All Locations</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Category</label>
                                    <select class="form-select shadow-none">
                                        <option>All Categories</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Sub Category</label>
                                    <select class="form-select shadow-none">
                                        <option>All Sub Categories</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Row 3 -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-3">
                                    <label class="form-label">Department</label>
                                    <select class="form-select shadow-none">
                                        <option>All Departments</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Person</label>
                                    <select class="form-select shadow-none">
                                        <option>Any Person</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Customer</label>
                                    <select class="form-select shadow-none">
                                        <option>Any Customer</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select shadow-none">
                                        <option>Any Status</option>
                                    </select>
                                </div>
                            </div>

                            <hr>

                            <!-- Display Assets -->
                            <div class="section-title">Display assets</div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Results Grouped by...</label>
                                    <select class="form-select shadow-none">
                                        <option>...</option>
                                        <option>Category</option>
                                        <option>Location</option>
                                        <option>Status</option>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">No. of Results</label>
                                    <select class="form-select shadow-none">
                                        <option>10</option>
                                        <option>25</option>
                                        <option>50</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Date Range By</label>
                                    <select class="form-select shadow-none">
                                        <option>Purchase Date</option>
                                        <option>Warranty Date</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Quick Date Range</label>
                                    <select class="form-select shadow-none">
                                        <option>...</option>
                                        <option>This Month</option>
                                        <option>Last 30 Days</option>
                                        <option>This Year</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Custom Date -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label">Custom Date Range</label>
                                    <?php
                                        require('../components/template/date_range.php');
                                    ?>
                                </div>
                            </div>

                            <hr>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_search_criteria">Search</button>
                                <button class="btn yyestate-hover yyestate-w-sm border" id="btn_cancel_search_criteria">Cancel</button>
                            </div>

                        </div>

                        <!-- SETUP COLUMN -->
                        <div class="form-section d-none" id="setup_column">
                            <div class="section-title fs-5"><i class="yyestate-text-primary las la-angle-right"></i>Select Table Columns</div>

                            <h6 class="section-title text-muted fs-6 m-l-15">Check the columns you want to see in the List.</h6>

                            <!-- Row 1 -->
                            
                            <div class="d-flex g-3 mb-3 m-l-15">

                                <div class="col-md-3 ">

                                    <h6 class="section-title fs-6">Asset fields</h6>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox"  data-table="tableColumnSetUp" type="checkbox" value="Asset Photo" id="col_asset_photo">
                                        <label class="form-check-label" for="col_asset_photo">
                                            Asset Photo
                                        </label>
                                    </div>

                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Asset Tag ID" id="col_asset_tag_id" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_asset_tag_id">
                                            Asset Tag ID
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Brand" id="col_brand"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_brand">
                                            Brand
                                        </label>
                                    </div>


                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Cost" id="col_cost"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_cost">
                                            Cost
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="" id="col_created_by" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_created_by">
                                            Created by
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Model" id="col_model" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_model">
                                            Model
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Description" id="col_description" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_description">
                                            Description
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Purchase Date" id="col_purchase_date" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_purchase_date">
                                            Purchase Date
                                        </label>
                                    </div>

                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Purchase From" id="col_purchase_from" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_purchase_from">
                                            Purchase From
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Relation" id="col_relation"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_relation">
                                            Relation
                                        </label>
                                    </div>


                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Legal Matters" id="col_legal_matters"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_legal_matters">
                                            Legal Matters
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Serial No." id="col_serial_no" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_serial_no">
                                            Serial No.
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Transact as a whole" id="col_trans_as_whole" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_trans_as_whole">
                                            Transact as a whole.
                                        </label>
                                    </div>

                                </div>

                                <div class="col-md-3">
                                    <h6 class="section-title fs-6">Asset Custom fields</h6>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Color" id="col_color" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_color">
                                            Color
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-3">

                                    <h6 class="section-title fs-6">Depreciation fields</h6>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Asset Life (months)" id="col_asset_life" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_asset_life">
                                            Asset Life (months)
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Book Value" id="col_book_value" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_book_value">
                                            Book Value
                                        </label>
                                    </div>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Date Acquired" id="col_date_acquired" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_date_acquired">
                                            Date Acquired
                                        </label>
                                    </div>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Depreciable Asset" id="col_dereciable_asset" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_dereciable_asset">
                                            Depreciable Asset
                                        </label>
                                    </div>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Depreciable Cost" id="col_depreciable_cost" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_depreciable_cost">
                                            Depreciable Cost
                                        </label>
                                    </div>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Depreciation Method" id="col_depreciable_method" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_depreciable_method">
                                            Depreciation Method
                                        </label>
                                    </div>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Salvage Value" id="col_salvage_value" data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_salvage_value">
                                            Salvage Value
                                        </label>
                                    </div>
                                    

                                </div>

                                <div class="col-md-3">
                                    <h6 class="section-title fs-6">Linking fields</h6>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Category" id="col_category"  data-table="tableColumnSetUp">  
                                        <label class="form-check-label" for="col_category">
                                            Category
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Department" id="col_department"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_department">
                                            Department
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Location" id="col_location"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_location">
                                            Location
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Site" id="col_site"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_site">
                                            Site
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Sub Category" id="col_subcategory"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_subcategory">
                                            Sub Category
                                        </label>
                                    </div>

                                </div>
                            </div>

                            <!-- Row 2 -->
                            <div class="d-flex g-3 mb-3 m-l-15">

                                <div class="col-md-3">
                                    
                                    <h6 class="section-title fs-6">Maintenance fields</h6>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox"  data-table="tableColumnSetUp" type="checkbox" value="Expires" id="col_expires"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_expires">
                                            Expires
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value=" Frequency" id="col_frequency"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_frequency">
                                            Frequency
                                        </label>
                                    </div>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Is Repeating" id="col_is_repeating"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_is_repeating">
                                            Is Repeating
                                        </label>
                                    </div>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Maintenance By" id="col_maintenanance_by"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_maintenanance_by">
                                            Maintenance By
                                        </label>
                                    </div>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Maintenance Completion Date" id="col_maint_completion_date"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_maint_completion_date">
                                            Maintenance Completion Date
                                        </label>
                                    </div>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Maintenance Cost" id="col_maint_cost"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_maint_cost">
                                            Maintenance Cost
                                        </label>
                                    </div>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Maintenance Detail" id="col_maint_detail"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_maint_detail">
                                            Maintenance Detail
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="On (day or Weekday)" id="col_onday"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_onday">
                                            on (day or Weekday)
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Recur on every" id="col_recur_on_every"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_recur_on_every">
                                            Recur on every
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Status" id="col_status"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_status">
                                            Status
                                        </label>
                                    </div>


                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Title" id="col_title"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_title">
                                            Title
                                        </label>
                                    </div>


                                    
                                    

                                </div>

                            
                                <div class="col-md-3">
                                    <h6 class="section-title fs-6">Event fields</h6>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Assigned to" id="col_asign_to"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_asign_to">
                                            Assigned to
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Event Date" id="col_event_date"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_event_date">
                                            Event Date
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Event Due Date" id="col_event_duedate"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_event_duedate">
                                            Event Due Date
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Leased to" id="col_lease_to"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_lease_to">
                                            Leased to
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Status" id="col_event_status"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_event_status">
                                            Status
                                        </label>
                                    </div>

                                </div>
                            </div>



                            <hr>

                            <div class="section-title fs-5"><i class="yyestate-text-primary las la-angle-right"></i>Order Table Columns</div>
                            <h6 class="section-title text-muted fs-6 m-l-15">Rearrange the table column sequence by dragging and dropping columns.</h6>

                            <div class="table-responsive px-3">
                            <table id="tableColumnSetUp" class="table table-bordered yyestate-table-fs-normal fs-6">
                                <thead class="thead-light yyestate-custom-table-header">
                                    <tr>
                                        <th>Status</th>
                                        <th>Expires</th>
                                        <th>Asset Tag ID</th>
                                        <th>Description</th>
                                        <th>Brand</th>
                                        <th>Purchase Date</th>
                                        <th>Cost</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>John</td>
                                        <td>25</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                    </tr>

                                </tbody>
                            </table>

                            </div>

                            <hr>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_save_setup">Save Setup</button>
                                <button class="btn yyestate-hover yyestate-w-sm border" id="btn_cancel_setup">Cancel</button>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>

                        
    </div>
    <!-- /Page Content -->

</div>
<!-- /Page Wrapper -->


<!-- MODALS ASSET DETAILS -->
<div class="modal fade" id="checkout-yyestate-items-modal" data-bs-keyboard="false" data-bs-backdrop="static"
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
                                        <button type="button" class="btn btn-sm yyestate-hover border btn-close-modal" data-bs-dismiss="modal"  data-bs-target="#checkout-yyestate-items-modal">Close</button>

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

 


<?php require(APP_PATH . 'components/cdns.php') ?>
<script src="../assets/js/yyestate_custom_daterange.js"></script>


<script>
    const assets_menu = document.getElementById('assets_menu');
    assets_menu.querySelector('a').classList.add( 'active-subdrop');

    const list_assets_menu = document.getElementById('list_assets_menu');
    list_assets_menu.classList.add('active');


    

    //CLOSE WITH RESET FORM
    closeDynamicModal('btn-close', 'form_item_details', 'checkout-yyestate-items-modal');
    closeDynamicModal('btn-close-modal', 'form_item_details', 'checkout-yyestate-items-modal');
    // ITEM DETAILS
    $(document).on('click', 'a#btn_asset_item, a#btn_asset_desc', function(){
        let $formAssets = $('form#form_item_details');
        let asset_id = $(this).attr('data-asset-id');
        let asset_name =$(this).attr('data-asset-name');


        $('h5#modal-title-items').empty().text(`${asset_id} - [ ${asset_name} ]`);

        $formAssets.find('#btn_asset_more_details').attr('data-asset-id', asset_id);
        $formAssets.find('#btn_asset_more_details').attr('data-asset-more-details', 'sampleEncryptedData');

        $('div#checkout-yyestate-items-modal').modal('show');
    });

    // MORE DETAILS
    $(document).on('click', 'button#btn_asset_more_details', function(){
        let asset_id = $(this).attr('data-asset-id');
        let asset_more_details = $(this).attr('data-asset-more-details');
    });


    
    var $table = $('table#asset_datatable').dataTable();

    $(document).on('click', 'button#btn_search_criteria', function(){
        $('div#search_criteria').removeClass('d-none').addClass('d-block');
        $('div#asset_datatable_wrapper').removeClass('d-block').addClass('d-none');
    });

    $(document).on('click', 'button#btn_cancel_search_criteria', function(){
        $('div#search_criteria').removeClass('d-block').addClass('d-none');
        $('div#asset_datatable_wrapper').removeClass('d-none').addClass('d-block');
    });


    let asset_item_id = [];
    function handleSelection($table, $selectAll, $individuals) {

        // SELECT ALL
        $selectAll.on('change', function() {
            const isChecked = $(this).is(':checked');
            asset_item_id = []; // reset global array

            // Select all visible checkboxes
            const $visibleIndividuals = $table.find('input[name="assets_select_item[]"]');
            $visibleIndividuals.prop('checked', isChecked);

            if (isChecked) {
                $visibleIndividuals.each(function() {
                    asset_item_id.push($(this).val());
                });
                $('div#select_controls').removeClass('d-none').addClass('d-block');
            }else{
                $('div#select_controls').removeClass('d-block').addClass('d-none');
            }


        });

        // INDIVIDUAL SELECT (event delegation for dynamic rows)
        $table.on('change', 'input[name="assets_select_item[]"]', function() {
            const value = $(this).val();

            if ($(this).is(':checked')) {
                if (!asset_item_id.includes(value)) asset_item_id.push(value);
            } else {
                const index = asset_item_id.indexOf(value);
                if (index > -1) asset_item_id.splice(index, 1);
            }

            // Sync "Select All" checkbox
            const total = $table.find('input[name="assets_select_item[]"]').length;
            const checked = $table.find('input[name="assets_select_item[]"]:checked').length;
            $selectAll.prop('checked', total > 0 && total === checked);

            if (asset_item_id.length > 0){
                $('div#select_controls').removeClass('d-none').addClass('d-block');
            }else{
                $('div#select_controls').removeClass('d-block').addClass('d-none');
            }


        });
    }


    handleSelection(
        $table,
        $table.find('input#assets_select_all'), // child 1
        $table.find('input[name="assets_select_item[]"]') // child 2
    );

     // SETUP COLUMNS
    $(document).on('click', 'button#btn_setup_columns', function(){
        $('div#setup_column').removeClass('d-none').addClass('d-block');
        $('div#asset_datatable_wrapper').removeClass('d-block').addClass('d-none');
    });
    $(document).on('click', 'button#btn_cancel_setup', function(){
        $('div#setup_column').removeClass('d-block').addClass('d-none');
        $('div#asset_datatable_wrapper').removeClass('d-none').addClass('d-block');


    });





    $(function(){
        // create controllers for each table
        var tables = {
            tableColumnSetUp: initTable("tableColumnSetUp"),
        };
        var tableHeader = {
            tableLocationHeader: initTableHeader("tableLocationHeader"),
        }
        var tableHeader1 = {
            tableSiteHeader: initTableHeader("tableSiteHeader"),
        }


        $('div#tableSectionSetup').find("input[type=checkbox]").change(function(){
            var tableId = $(this).data("table");
            var field = this.value;

           

            if(this.checked){
                tables[tableId].addColumn(field);
            } else {
                tables[tableId].removeColumn(field);
            }

            syncCheckboxes(tableId);
        });


        // TABLE SWAPPING 
        $('div#headerSiteSetupColumn').find("input[type=checkbox]").change(function(){
            var tableId = $(this).data("table");
            var field = this.value;

            var removeClassesDrop = $('div#siteWrapper');

            if(this.checked){
                tableHeader1[tableId].addColumn(field);
                removeClassesDrop.removeClass('yyestate-drophere')

            } else {
                tableHeader1[tableId].removeColumn(field);
                removeClassesDrop.addClass('yyestate-drophere')

            }
    
            
            sybcCheckboxesTableSwapping(tableId);
        });
        $('div#headerSectionColumnLocationFields').find("input[type=checkbox]").change(function(){
            var tableId = $(this).data("table");
            var field = this.value;

            var removeClassesDrop = $('div#locationWrapper');
           

            if(this.checked){
                tableHeader[tableId].addColumn(field);
                removeClassesDrop.removeClass('yyestate-drophere')

            } else {
                tableHeader[tableId].removeColumn(field);
                removeClassesDrop.addClass('yyestate-drophere')

            }
            sybcCheckboxesTableSwapping(tableId);
        });


        $(document).on('click', 'button#btn_save_setup', function(){
            // Save
            var savedJSON = saveTable("tableColumnSetUp");
            // // Save
            var saved = saveTableSwapping(["tableSiteHeader", "tableLocationHeader"]);
            console.log(saved);

            // Load
            loadTableSwapping(saved, ["tableSiteHeader", "tableLocationHeader"]);
            console.log(savedJSON);

            // Restore
            restoreTable("tableColumnSetUp", savedJSON);

            showSuccessMessage("Setup has been saved.");
        });

         syncCheckboxes('tableColumnSetUp');
         sybcCheckboxesTableSwapping('tableLocationHeader');
         sybcCheckboxesTableSwapping('tableSiteHeader');


        enableTableRowSwapping(["tableSiteHeader", "tableLocationHeader"]);
        updateDropState("tableLocationHeader", "locationWrapper");
        updateDropState("tableSiteHeader", "siteWrapper");


    });








</script>