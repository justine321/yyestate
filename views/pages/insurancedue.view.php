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
                        <i class="la la-shield yyestate-text-primary"></i>
                        <span>Insurance</span></h5>
                    </div>
                    <div>
                        <button type="button" id="btn_new_insurance" name="btn_new_insurance"  class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto "> <i class="la la-plus"></i> New Insurance Policy</button>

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
                                    <h4 class="card-title mb-0"><i class=" yyestate-text-primary la la-list"></i> List of Insurance Policy</h4>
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
                                        <button type="button" id="btn_export_excel" class="btn btn-sm yyestate-hover border d-none"><i class="las la-file-excel"></i></i> Export to Excel</button>
                                        <button type="button" id="btn_import_contracts" class="btn btn-sm yyestate-hover border"><i class="la la-cloud-upload"></i></i> Import Insurance</button>
                                        <button type="button" id="btn_setup_columns" class="btn btn-sm yyestate-hover border d-none"><i class="la la-cog"></i> Setup Columns</button>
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
                            <h6 class="card-title text-wrap fw-nomral fs-6">The list below displays insurance policies associated with your organization. Entries in red indicate expired policies. To create a new contract, click New Insurance Policy and enter the necessary information.</h6>
                            <table id="asset_datatable" class="yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped">
                                <thead>
                                    <tr>
                                        <th class="text-center">Active</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Amount</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Asset Count</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php for ($i = 0; $i < 2; $i++) { ?>
                                    <tr>
                                        <td class="text-center"><i class="las la-check-circle text-success"></i></td>
                                        <td>ASSET-001</td>
                                        <td>Asset Description</td>
                                        <td>Asset Description</td>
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
 
    <!-- MODALS NEW PERSONS -->
    <div class="modal fade" id="new-funding-modal" data-bs-keyboard="false" data-bs-backdrop="static"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="modal-title">New Funding</h5>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class="border-0 card mb-0">
                    <div class="border-0 card-body">
                        <div class="modal-body">

                            <form id="form_new_funding">


                                <div class="form-group mb-3">
                                    <label for="funding_description" >
                                        Description
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="funding_description" id="funding_description" class="form-control" >
                                    </div>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="insurance_co" >
                                        Insurance Co.
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="insurance_co" id="insurance_co" class="form-control" >
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-6">


                                        <div class="form-group mb-3">
                                            <label for="insurance_contact_person" >
                                                Contact Person
                                            </label>
                                            <div class="input-group">
                                                <input type="date" name="insurance_contact_person" id="insurance_contact_person" class="form-control" >
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="insurance_phone" >
                                                Phone
                                            </label>
                                            <div class="input-group">
                                                <input type="date" name="insurance_phone" id="insurance_phone" class="form-control" >
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="insurance_email" >
                                                Email
                                            </label>
                                            <div class="input-group">
                                                <input type="date" name="insurance_email" id="insurance_email" class="form-control" >
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="col-md-6">

                                        <div class="form-group mb-3">
                                            <label for="insurance_policy_no" >
                                                Policy No.
                                            </label>
                                            <div class="input-group">
                                                <input type="number" name="insurance_policy_no" id="insurance_policy_no" class="form-control" >
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="insurance_coverage" >
                                                Coverage
                                            </label>
                                            <div class="input-group">
                                                <input type="number" name="insurance_coverage" id="insurance_coverage" class="form-control" >
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="insurance_limits" >
                                                Limits
                                            </label>
                                            <div class="input-group">
                                                <input type="number" name="insurance_limits" id="insurance_limits" class="form-control" >
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>

                                
                                <div class="row">
                                    <div class="col-md-6">


                                        <div class="form-group mb-3">
                                            <label for="insurance_start_date" >
                                                Start Date 
                                            </label>
                                            <div class="input-group">
                                                <input type="date" name="insurance_start_date" id="insurance_start_date" class="form-control" >
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="insurance_enddate" >
                                                End Date 
                                            </label>
                                            <div class="input-group">
                                                <input type="date" name="insurance_enddate" id="insurance_enddate" class="form-control" >
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="col-md-6">

                                        <div class="form-group mb-3">
                                            <label for="insurance_deductible" >
                                                Deductible
                                            </label>
                                            <div class="input-group">
                                                <input type="number" name="insurance_deductible" id="insurance_deductible" class="form-control" >
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="insurance_premium" >
                                                Premium
                                            </label>
                                            <div class="input-group">
                                                <input type="number" name="insurance_premium" id="insurance_premium" class="form-control" >
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>

                                 <div class="form-group mb-3">
                                    <div class="input-group gap-1">
                                        <input type="checkbox" class="yyestate-checkbox" name="insurance_status" id="insurance_status">
                                        <label for="insurance_status" >
                                            Active
                                        </label>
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

<?php require(APP_PATH . 'components/cdns.php') ?>
<script src="../assets/js/yyestate_custom_daterange.js"></script>

<script>
    const list_menu = document.getElementById('alerts_menu');
    list_menu.querySelector('a').classList.add( 'active-subdrop');

    const list_contracts_menu = document.getElementById('insurancedue_menu');
    list_contracts_menu.classList.add('active');
    



    openDynamicModal('btn_new_funding', 'form_new_funding', 'new-funding-modal');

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


    openDynamicModal('btn_new_insurance', 'form_new_funding', 'new-funding-modal');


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