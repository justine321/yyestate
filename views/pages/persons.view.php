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
                        <i class="yyestate-text-primary la la-user-tie"></i> 
                        <span>Persons/Employees</span></h5>
                    </div>
                    <div>
                        <button type="button" id="btn_new_person" name="btn_new_person"  class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto "> <i class="la la-plus"></i> Add New Person / Employee</button>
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
                                    <h4 class="card-title mb-0"><i class=" yyestate-text-primary la la-list"></i> List of Persons/Employees</h4>
                                    <button type="button" id="btn_search_criteria" class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto"><i class="la la-search"></i> Search Criteria</button>
                                </div>

                                <div class="d-flex gap-1">

                                    <div class="align-items-center d-flex gap-2">
                                        <button type="button" id="btn_import_persons" onclick="location.href='../pages/import.php?ref=persons'" class="btn btn-sm yyestate-hover border"><i class="la la-cloud-upload"></i></i> Import Persons / Employees</button>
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
                            <h6 class="card-title text-wrap fw-nomral fs-6">Manage the persons/employees you want in the database. After you add persons/employees, you can review reports and check assets in and out.</h6>
                            <table id="asset_datatable" class="yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped">
                                <thead>
                                    <tr>
                                        <th class="text-center">Name</th>
                                        <th>Employee ID</th>
                                        <th>Title</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Site</th>
                                        <th>Location</th>
                                        <th>Department</th>
                                        <th>Notes</th>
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
                                        <td>2023-01-01</td>
                                        <td>2023-01-01</td>
                                        <td>2023-01-01</td>
                                        <td>2023-01-01</td>
                                        <td class="text-center">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button type="button" class="btn btn-sm yyestate-hover border"><i class="las la-edit"></i>Edit</button>
                                                <button type="button" class="btn btn-sm yyestate-hover border"><i class="las la-trash"></i>View</button>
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
                                    <h6 class="section-title fs-6">Person/Employee fields</h6>
                                   
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Created By" id="col_created_by"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_created_by">
                                            Created By
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Department" id="col_department"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_department">
                                            Department
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Email" id="col_email"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_email">
                                            Email
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Employee ID" id="col_employee_id"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_employee_id">
                                           Employee ID
                                        </label>
                                    </div>

                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Location" id="col_location"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_location">
                                           Location
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Name" id="col_name"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_name">
                                           Name
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Notes" id="col_notes"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_notes">
                                           Notes
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Phone" id="col_phone"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_phone">
                                           Phone
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Site" id="col_site"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_site">
                                           Site
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Title" id="col_title"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_title">
                                           Title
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
                                        <th>Name</th>
                                        <th>Employee ID</th>
                                        <th>Title</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Site</th>
                                        <th>Location</th>
                                        <th>Department</th>
                                        <th>Notes</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>John</td>
                                        <td>John</td>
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

    <!-- MODALS NEW PERSONS -->
    <div class="modal fade" id="new-person-modal" data-bs-keyboard="false" data-bs-backdrop="static"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="modal-title">Add an Person/Employee</h5>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class="border-0 card mb-0">
                    <div class="border-0 card-body">
                        <div class="modal-body">

                            <form id="form_new_person">
                                <div class="form-group mb-3">
                                    <label for="person_fullname" >
                                        Fullname <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="person_fullname" id="person_fullname" class="form-control req" >
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="person_id" >
                                        Employee ID
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="person_id" id="person_id" class="form-control" >
                                    </div>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="person_title" >
                                        Title
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="person_title" id="person_title" class="form-control ">
                                    </div>
                                </div>


                                <div class="form-group mb-3">
                                    <label for="person_phone_no" >
                                        Phone
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="person_phone_no" id="person_phone_no" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="person_email" >
                                        Email
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="person_email" id="person_email" class="form-control">
                                    </div>
                                </div>



                                <div class="row">
                                    <div class="col-md-6">


                                        <div class="form-group mb-3">
                                            <label for="person_site" >
                                                Site 
                                            </label>
                                            <select name="person_site" id="person_site" class="form-control form-select">
                                                <option value="">Select Site</option>
                                            </select>
                                        </div>


                                        <div class="form-group mb-3">
                                            <label for="person_location" >
                                                Location 
                                            </label>
                                            <select name="person_location" id="person_location" class="form-control form-select">
                                                <option value="">Select Location</option>
                                            </select>
                                        </div>
                                        
                                    </div>
                                    <div class="col-md-6">

                                    
                                        <div class="form-group mb-3">
                                            <label for="person_department" >
                                            Department
                                            </label>
                                            <div class="input-group">
                                                <select name="person_department" id="person_department" class="form-control form-select">
                                                <option value="">Select Department</option>
                                            </select>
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
    const advanced_menu = document.getElementById('advanced_menu');
    advanced_menu.querySelector('a').classList.add( 'active-subdrop');

    const person_menu = document.getElementById('person_menu');
    person_menu.classList.add('active');
    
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

    openDynamicModal('btn_new_person', 'form_new_person', 'new-person-modal');

  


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

            syncCheckboxes(tableId);
        });


        $(document).on('click', 'button#btn_save_setup', function(){
            // Save
            var savedJSON = saveTable("tableColumnSetUp");
            console.log(savedJSON);

            // Restore
            restoreTable("tableColumnSetUp", savedJSON);

            showSuccessMessage("Setup has been saved.");
        });


         syncCheckboxes('tableColumnSetUp');




    });


</script>