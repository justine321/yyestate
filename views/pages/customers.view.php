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
                        <i class="yyestate-text-primary la la-users"></i> 
                        <span>Customers</span></h5>
                    </div>
                    <div>
                        <button type="button" id="btn_new_person" name="btn_new_person"  class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto "> <i class="la la-plus"></i> Add New Customers</button>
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
                                    <h4 class="card-title mb-0"><i class=" yyestate-text-primary la la-list"></i> List of Customers</h4>
                                </div>

                                <div class="d-flex gap-1">

                                    <div class="align-items-center d-flex gap-2">
                                        <button type="button" id="btn_import_customers" onclick="location.href='../pages/import.php?ref=customers'" class="btn btn-sm yyestate-hover border"><i class="la la-cloud-upload"></i></i> Import Customers</button>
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
                            <h6 class="card-title text-wrap fw-nomral fs-6">Manage your customers. After you add customers, you can lease assets to them.</h6>
                            <table id="asset_datatable" class="yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped">
                                <thead>
                                    <tr>
                                        <th>Address1</th>
                                        <th>Address2</th>
                                        <th>Cell</th>
                                        <th>City</th>
                                        <th>Company</th>
                                        <th>Country</th>
                                        <th>Email</th>
                                        <th>Name</th>
                                        <th>Notes</th>
                                        <th>Phone</th>
                                        <th>State</th>
                                        <th>Zip</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php for ($i = 0; $i < 2; $i++) { ?>
                                    <tr>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td class="text-center">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button type="button" class="btn btn-sm border btn-outline-primary"><i class="las la-edit"></i></button>
                                                <button type="button" class="btn btn-sm border btn-outline-danger"><i class="las la-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>

                        </div>


                        <!-- SETUP COLUMN -->
                        <div class="form-section d-none" id="setup_column">
                            <div class="section-title fs-5"><i class="yyestate-text-primary las la-angle-right"></i>Select Table Columns</div>

                            <h6 class="section-title text-muted fs-6 m-l-15">Check the columns you want to see in the List.</h6>

                            <!-- Row 1 -->
                            
                            <div class="d-flex g-3 mb-3 m-l-15">
                                <div class="col-md-3">
                                    <h6 class="section-title fs-6">Customer fields</h6>
                                   
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Address1" id="col_address1"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_address1">
                                            Address1
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Address2" id="col_address2"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_address2">
                                            Address2
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Cell" id="col_cell"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_cell">
                                            Cell
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="City" id="col_city"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_city">
                                           City
                                        </label>
                                    </div>

                                    
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Company" id="col_company"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_company">
                                           Company
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Country" id="col_country"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_country">
                                           Country
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Created by" id="col_createdby"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_createdby">
                                           Created by
                                        </label>
                                    </div>
                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Email" id="col_email"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_email">
                                           Email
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
                                        <input class=" yyestate-checkbox" type="checkbox" value="State" id="col_state"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_state">
                                           State
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Zip" id="col_zip"  data-table="tableColumnSetUp">
                                        <label class="form-check-label" for="col_zip">
                                           Zip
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
                                        <th>Address1</th>
                                        <th>Address2</th>
                                        <th>Cell</th>
                                        <th>City</th>
                                        <th>Company</th>
                                        <th>Country</th>
                                        <th>Email</th>
                                        <th>Name</th>
                                        <th>Notes</th>
                                        <th>Phone</th>
                                        <th>State</th>
                                        <th>Zip</th>
                                    </tr>

                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
                                        <td>Sample</td>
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

    <!-- MODALS NEW PERSONS -->
    <div class="modal fade" id="new-customer-modal" data-bs-keyboard="false" data-bs-backdrop="static"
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

                            <form id="form_new_customer">
                                <div class="form-group mb-3">
                                    <label for="customer_fullname" >
                                        Fullname <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="customer_fullname" id="customer_fullname" class="form-control req" >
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
                                    <div class="col-md-4">


                                        <div class="form-group mb-3">
                                            <label for="customer_phone" >
                                                Phone
                                            </label>
                                            <div class="input-group">
                                                <input type="text" name="customer_phone" id="customer_phone" class="form-control">
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label for="customer_cell" >
                                                Cell
                                            </label>
                                            <div class="input-group">
                                                <input type="text" name="customer_cell" id="customer_cell" class="form-control">
                                            </div>
                                        </div>
                                        
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label for="customer_email" >
                                                Email
                                            </label>
                                            <div class="input-group">
                                                <input type="text" name="customer_email" id="customer_email" class="form-control">
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>

                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label for="customer_primary_address" >
                                                Adress 1
                                            </label>
                                            <div class="input-group">
                                                <textarea rows="30" cols="10" name="customer_primary_address" id="customer_primary_address" class="form-control yyestate-textarea" > </textarea>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group mb-3">
                                            <label for="customer_secondary_address" >
                                                Adress 2
                                            </label>
                                            <div class="input-group">
                                                <textarea rows="30" cols="10" name="customer_secondary_address" id="customer_secondary_address" class="form-control yyestate-textarea" > </textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">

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
                                            <label for="customer_zipcode" >
                                                Zip Code
                                            </label>
                                            <div class="input-group">
                                                <input type="text" name="customer_zipcode" id="customer_zipcode" class="form-control">
                                            </div>
                                        </div>



                                        <div class="form-group mb-3">
                                            <label for="customer_country" >
                                                Country 
                                            </label>
                                            <select name="customer_country" id="customer_country" class="form-control form-select">
                                                <option value="">Select Location</option>
                                            </select>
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

    const customer_menu = document.getElementById('customer_menu');
    customer_menu.classList.add('active');
    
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

    openDynamicModal('btn_new_person', 'form_new_customer', 'new-customer-modal');

  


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