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
                        <svg xmlns="https://www.w3.org/2000/svg" viewBox="0 0 16 16" id="sliders" style="transform: rotate(90deg); width: 20px;height: 20px;">
                            <path fill-rule="evenodd" d="M11.5 2a1.5 1.5 0 100 3 1.5 1.5 0 000-3zM9.05 3a2.5 2.5 0 014.9 0H16v1h-2.05a2.5 2.5 0 01-4.9 0H0V3h9.05zM4.5 7a1.5 1.5 0 100 3 1.5 1.5 0 000-3zM2.05 8a2.5 2.5 0 014.9 0H16v1H6.95a2.5 2.5 0 01-4.9 0H0V8h2.05zm9.45 4a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm-2.45 1a2.5 2.5 0 014.9 0H16v1h-2.05a2.5 2.5 0 01-4.9 0H0v-1h9.05z" style="fill:#b37f4f;"/>
                        </svg>    
                        <span>Contracts / Software Licenses</span></h5>
                    </div>
                    <div>
                        <button type="button" id="btn_add_contracts" name="btn_add_contracts" onclick="location.href='../pages/add_contract.php'" class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto "> <i class="la la-plus"></i> New Contract &amp; License</button>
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
                                    <h4 class="card-title mb-0"><i class=" yyestate-text-primary la la-list"></i> List of Contracts / Software Licenses</h4>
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
                                        <button type="button" id="btn_import_contracts" class="btn btn-sm yyestate-hover border"><i class="la la-cloud-upload"></i></i> Import Contract / Licenses</button>
                                        <button type="button" id="btn_setup_columns" class="btn btn-sm yyestate-hover border"><i class="la la-cog"></i> Setup Columns</button>
                                    </div>

                                </div>
                            </div>                    
                        
                            <hr>
                            <div class="form-section">
                                <div class="form-group">
                                    <select name="" id="" class="form-control form-select form-control-sm rounded-1 w-25">

                                    </select>
                                </div>
                            </div>
                            <h6 class="card-title text-wrap fw-nomral fs-6">Display contracts / software licenses associated with your organization. To create a new contract/license, click New Contract / License and enter the necessary information.</h6>
                            <table id="asset_datatable" class="yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped">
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


                        <!-- SEARCH CRITERIA -->
                        <div class="form-section d-none" id="search_criteria">
                            <div class="section-title fs-5"><i class="yyestate-text-primary las la-angle-right"></i> Search Criteria</div>

                            <!-- Row 1 -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-5">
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

                                <div class="col-md-7">
                                    <label class="form-label">Search fields</label>
                                    <select class="form-select shadow-none">
                                        <option>Asset Tag ID, Brand, Description, Model, Purchased from, Serial No, Color</option>
                                    </select>
                                </div>
                            </div>

                           

                            <!-- Display Assets -->
                            <div class="row g-3 mb-3">
                          

                                <div class="col-md-2 col-xl-2 col-sm-12">
                                    <div class="section-title fw-bold">Display Contracts</div>
                                </div>
                                <div class="col-md-2 col-xl-2 col-sm-12">
                                    <div class="section-title fw-bold">Display Results</div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-3 col-xl-3 col-sm-12">
                                    <label class="form-label">Results Grouped by...</label>
                                    <select class="form-select shadow-none">
                                        <option>...</option>
                                        <option>Category</option>
                                        <option>Location</option>
                                        <option>Status</option>
                                    </select>
                                </div>

                                <div class="col-md-2 col-xl-2 col-sm-12">
                                    <label class="form-label">No. of Results</label>
                                    <select class="form-select shadow-none">
                                        <option>10</option>
                                        <option>25</option>
                                        <option>50</option>
                                    </select>
                                </div>

                                <div class="col-md-2 col-xl-2 col-sm-12">
                                    <label class="form-label">Date Range By</label>
                                    <select class="form-select shadow-none">
                                        <option>Purchase Date</option>
                                        <option>Warranty Date</option>
                                    </select>
                                </div>

                                <div class="col-md-2 col-xl-2 col-sm-12">
                                    <label class="form-label">Quick Date Range</label>
                                    <select class="form-select shadow-none">
                                        <option>...</option>
                                        <option>This Month</option>
                                        <option>Last 30 Days</option>
                                        <option>This Year</option>
                                    </select>
                                </div>


                                <div class="col-md-3 col-xl-3 col-sm-12">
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

                                <div class="col-md-3">
                                    <h6 class="section-title fs-6">Contract fields</h6>
                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Contact Person" id="col_contact_person"  data-table="tableColumnSetUp">  
                                        <label class="form-check-label" for="col_contact_person">
                                            Contact Person
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Contract No." id="col_contact_no"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_contact_no">
                                            Contract No.
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Cost" id="col_cost"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_cost">
                                            Cost
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Created By" id="col_created_by"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_created_by">
                                            Created By
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Description" id="col_description"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_description">
                                            Description
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="End Date" id="col_enddate"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_enddate">
                                            End Date
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Hyper Link" id="col_hyper_link"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_hyper_link">
                                           Hyper Link
                                        </label>
                                    </div>

                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Licences" id="col_licenses"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_licenses">
                                           Licences
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Phone" id="col_phone"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_phone">
                                           Phone
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Software" id="col_software"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_software">
                                           Software
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Start Date" id="col_start_date"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_start_date">
                                           Start Date
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Title" id="col_title"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_title">
                                           Title
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Vendor" id="col_vendor"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_vendor">
                                           Vendor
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
                                        <th>Length(months)</th>
                                        <th>Expires</th>
                                        <th>Notes</th>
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
 


<?php require(APP_PATH . 'components/cdns.php') ?>
<script src="../assets/js/yyestate_custom_daterange.js"></script>

<script>
    const list_menu = document.getElementById('list_menu');
    list_menu.querySelector('a').classList.add( 'active-subdrop');

    const list_contracts_menu = document.getElementById('list_contracts_menu');
    list_contracts_menu.classList.add('active');
    
    var $table = $('table#asset_datatable').dataTable();

    // SEARCH CRITERIA      
    $(document).on('click', 'button#btn_search_criteria', function(){
        $('div#search_criteria').removeClass('d-none').addClass('d-block');
        $('div#asset_datatable_wrapper').removeClass('d-block').addClass('d-none');
    });

    $(document).on('click', 'button#btn_cancel_search_criteria', function(){
        $('div#search_criteria').removeClass('d-block').addClass('d-none');
        $('div#asset_datatable_wrapper').removeClass('d-none').addClass('d-block');
    });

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

        $("input[type=checkbox]").change(function(){
            var tableId = $(this).data("table");
            var field = this.value;

            if(this.checked){
            tables[tableId].addColumn(field);
            } else {
            tables[tableId].removeColumn(field);
            }
        });

        $(document).on('click', 'button#btn_save_setup', function(){
            // Save
            var savedJSON = saveTable("tableColumnSetUp");
            console.log(savedJSON);

            // Restore
            restoreTable("tableColumnSetUp", savedJSON);

            showSuccessMessage("Setup has been saved.");
        });




    });


</script>