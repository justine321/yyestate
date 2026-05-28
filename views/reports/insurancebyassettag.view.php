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
                        <i class="la la-file-invoice yyestate-text-primary"></i>
                        <span>Report Insurances</span></h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">

                        <div class="card-body" id="asset_datatable_wrapper">


                            <!-- GROUP BY -->
                            <div class="mb-4 d-flex justify-content-between">
                 
                                <div class="align-items-center d-flex gap-2 ">
                                    <h4 class="card-title mb-0">
                                        <i class="la la-puzzle-piece yyestate-text-primary"></i>
                                       Insurance By Asset Tag: 
                                    </h4>
                                    <div class="align-items-center d-flex gap-2 ">
                                        <div class="align-items-center form-group mb-0 d-flex gap-2">
                                            <select name="select_assetid" id="select_assetid" class="form-control form-select form-control-sm rounded-1">
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                

                                <div class="d-flex gap-1">

                                    <div class="align-items-center d-flex gap-2">
                                        <div class="dropdown">
                                            <button class="btn btn-sm yyestate-hover border" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="true">
                                               <i class="las la-file-excel"></i> Export
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton" data-popper-placement="bottom-start" style="position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate(0px, 33px);">
                                                <div class="px-3">Chose Export Format</div>
                                                <hr class="m-1">
                                                <li><a class="dropdown-item" href="#"><i class="las la-file-csv"></i> Export To CSV</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="las la-file-excel"></i> Export To Excel</a></li>
                                                <li><a class="dropdown-item" href="#"> <i class="las la-file-pdf"></i> Export To PDF</a></li>
                                            </ul>
                                        </div>
                                        <button type="button" id="btn_print" class="btn btn-sm yyestate-hover border"><i class="la la-print"></i> Print</button>
                                        <button type="button" id="btn_automated_report" name="btn_save_report" class="btn btn-sm yyestate-hover border"> <i class="la la-envelope"></i> Automated Report</button>
                                        <button type="button" id="btn_setup_columns" class=" btn btn-sm yyestate-text-white yyestate-bg-primary w-auto"><i class="la la-cog"></i> Setup Columns</button>
                                    </div>

                                </div>
                            </div>                    
                        
                            <hr>
                            <div class="yyestate-table-height hide-scroll">

                                <table id="asset_datatable" class="table yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped">
                                    <thead>
                                        <tr>
                                            <th>Description</th>
                                            <th>Insurance Co.</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Active</th>
                                            <th>Created by</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    <?php for ($i = 0; $i < 1; $i++) { ?>
                                        <tr>
                                            <td>Sample</td>
                                            <td>Sample</td>
                                            <td>Sample</td>
                                            <td>Sample</td>
                                            <td>Sample</td>
                                            <td>Sample</td>
                                        </tr>
                                    <?php } ?>
                                    </tbody>
                                </table>

                            </div>


                        </div>

                        <!-- SETUP COLUMN -->
                        <div class="form-section d-none" id="setup_column">

                            <!-- TABLE HEADER SETUP -->
                            <div class="section-title fs-5"><i class="yyestate-text-primary las la-angle-right"></i>Select Header Section Fields</div>

                            <h6 class="section-title text-muted fs-6 m-l-15">Check the fields you want to see on top of the report in header section.</h6>
                            <!-- Row 2 -->
                         

                                <!-- SITE HEADAER -->

                                <div class="d-flex gap-3 mb-3 px-3" id="headerSectionColumnLocationFields">

                                    <div class="col-md-3 ">

                                        <h6 class="section-title fs-6">Asset fields</h6>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox"  data-table="tableLocationHeader" type="checkbox" value="Asset Photo" id="col_asset_photo">
                                            <label class="form-check-label" for="col_asset_photo">
                                                Asset Photo
                                            </label>
                                        </div>

                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Asset Tag ID" id="col_asset_tag_id" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_asset_tag_id">
                                                Asset Tag ID
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Brand" id="col_brand"  data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_brand">
                                                Brand
                                            </label>
                                        </div>


                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Cost" id="col_cost"  data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_cost">
                                                Cost
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Description" id="col_description"  data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_description">
                                                Description
                                            </label>
                                        </div>


                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="" id="col_created_by" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_created_by">
                                                Created by
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Model" id="col_model" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_model">
                                                Model
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Purchase Date" id="col_purchase_date" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_purchase_date">
                                                Purchase Date
                                            </label>
                                        </div>

                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Purchase From" id="col_purchase_from" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_purchase_from">
                                                Purchase From
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Relation" id="col_relation"  data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_relation">
                                                Relation
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Reservation" id="col_reservation"  data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_reservation">
                                                Reservation
                                            </label>
                                        </div>


                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Legal Matters" id="col_legal_matters"  data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_legal_matters">
                                                Legal Matters
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Serial No." id="col_serial_no" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_serial_no">
                                                Serial No.
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Transact as a whole" id="col_trans_as_whole" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_trans_as_whole">
                                                Transact as a whole.
                                            </label>
                                        </div>

                                    </div>

                                    <div class="col-md-3">
                                        <h6 class="section-title fs-6">Asset Custom fields</h6>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Color" id="col_color" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_color">
                                                Color
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-3">

                                        <h6 class="section-title fs-6">Depreciation fields</h6>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Accumulated Depreciation" id="col_asset_life" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_asset_life">
                                                Accumulated Depreciation
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Monthly Dep. Expense" id="col_monthlydepr" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_monthlydepr">
                                                Monthly Dep. Expense
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Asset Life (months)" id="col_asset_life" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_asset_life">
                                                Asset Life (months)
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Book Value" id="col_book_value" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_book_value">
                                                Book Value
                                            </label>
                                        </div>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Date Acquired" id="col_date_acquired" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_date_acquired">
                                                Date Acquired
                                            </label>
                                        </div>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Depreciable Asset" id="col_dereciable_asset" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_dereciable_asset">
                                                Depreciable Asset
                                            </label>
                                        </div>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Depreciable Cost" id="col_depreciable_cost" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_depreciable_cost">
                                                Depreciable Cost
                                            </label>
                                        </div>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Depreciation Method" id="col_depreciable_method" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_depreciable_method">
                                                Depreciation Method
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="End of Service Life" id="col_endofservicelife" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_endofservicelife">
                                                End of Service Life
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Loss" id="col_loss" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_loss">
                                                Loss
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Gain" id="col_gain" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_gain">
                                                Gain
                                            </label>
                                        </div>


                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Sale Amount" id="col_sale_amount" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_sale_amount">
                                                Sale Amount
                                            </label>
                                        </div>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Salvage Value" id="col_salvage_value" data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_salvage_value">
                                                Salvage Value
                                            </label>
                                        </div>
                                        

                                    </div>


                                </div>

                                <div class="d-flex gap-3 mb-3 px-3" id="headerSiteSetupColumn">

                                    <div class="col-md-3">
                                        <h6 class="section-title fs-6">Linking fields</h6>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Category" id="col_category"  data-table="tableSiteHeader">  
                                            <label class="form-check-label" for="col_category">
                                                Category
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Department" id="col_department"  data-table="tableSiteHeader">
                                            <label class="form-check-label" for="col_department">
                                                Department
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Location" id="col_location"  data-table="tableSiteHeader">
                                            <label class="form-check-label" for="col_location">
                                                Location
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Site" id="col_site"  data-table="tableSiteHeader">
                                            <label class="form-check-label" for="col_site">
                                                Site
                                            </label>
                                        </div>
                                    </div>


                                                                
                                    <div class="col-md-3">
                                        <h6 class="section-title fs-6">Event fields</h6>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Assigned to" id="col_asign_to"  data-table="tableSiteHeader">
                                            <label class="form-check-label" for="col_asign_to">
                                                Assigned to
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Event Date" id="col_event_date"  data-table="tableSiteHeader">
                                            <label class="form-check-label" for="col_event_date">
                                                Event Date
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Event Due Date" id="col_event_duedate"  data-table="tableSiteHeader">
                                            <label class="form-check-label" for="col_event_duedate">
                                                Event Due Date
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Leased to" id="col_lease_to"  data-table="tableSiteHeader">
                                            <label class="form-check-label" for="col_lease_to">
                                                Leased to
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Status" id="col_event_status"  data-table="tableSiteHeader">
                                            <label class="form-check-label" for="col_event_status">
                                                Status
                                            </label>
                                        </div>

                                    </div>
                                    

                                </div>

                            <hr>
    
                            <div class="section-title fs-5"><i class="yyestate-text-primary las la-angle-right"></i>Order Header Section Fields</div>
                            <h6 class="section-title text-muted fs-6 m-l-15">Rearrange the fields by drag and drop.</h6>
                            <div class="d-flex gap-3 mb-3 px-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="table-responsive px-3 yyestate-drophere" id="locationWrapper">
                                            <table id="tableLocationHeader" class="table table-bordered yyestate-table-fs-normal fs-6 yyestate-table-odd-color">
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 ">
                                    <div class="form-group">
                                        <div class="table-responsive px-3 yyestate-drophere" id="siteWrapper">
                                            <table id="tableSiteHeader" class="table table-bordered yyestate-table-fs-normal fs-6 yyestate-table-odd-color">
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                               
                            </div>

                            <hr>

                            <div class="section-title fs-5"><i class="yyestate-text-primary las la-angle-right"></i>Select Table Columns</div>
                            <h6 class="section-title text-muted fs-6 m-l-15">Check the columns you want to see in the List.</h6>

                            <div id="tableSectionSetup">
                                <!-- Row 1 -->
                                <div class="d-flex gap-3 mb-3 px-3">

                                    <div class="col-md-3">
                                        <h6 class="section-title fs-6">Insurance fields</h6>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Email" id="col_email" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_email">
                                                Email
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Policy No." id="col_policyno" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_policyno">
                                                Policy No.
                                            </label>
                                        </div>


                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Coverage" id="col_coverage" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_coverage">
                                                Coverage
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Limits" id="col_limits" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_limits">
                                                Limits
                                            </label>
                                        </div>
                                    </div>

                                    
                                    <div class="col-md-3">
                                        <div class="form-group"></div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Insurance Co." id="col_insuranceco" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_insuranceco">
                                                Insurance Co.
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Start Date" id="col_startdate" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_startdate">
                                                Start Date
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="End Date" id="col_enddate"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_enddate">
                                                End Date
                                            </label>
                                        </div>


                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Deductible" id="col_deductible"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_deductible">
                                                Deductible
                                            </label>
                                        </div>

                                    </div>

                                    
                                    <div class="col-md-3">
                                        <div class="form-group"></div>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Active" id="col_active" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_active">
                                                Active
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Description" id="col_description" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_description">
                                                Description
                                            </label>
                                        </div>


                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Premium" id="col_premium" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_premium">
                                                Premium
                                            </label>
                                        </div>


                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Created by" id="col_createdby" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_createdby">
                                                Created by
                                            </label>
                                        </div>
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
                                            <th>Description</th>
                                            <th>Insurance Co.</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Active</th>
                                            <th>Created by</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>sample</td>
                                            <td>sample</td>
                                            <td>sample</td>
                                            <td>sample</td>
                                            <td>sample</td>
                                            <td>sample</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                            <hr>
                            <!-- SORTING FEATURE -->
                            <div class="section-title fs-5"><i class="yyestate-text-primary las la-angle-right"></i>Sort Report</div>
                            <h6 class="section-title text-muted fs-6 m-l-15">How you would Like to sort the report?</h6>
                            <div class="row px-3">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="asset_sort">Sort By..</label>
                                        <select name="asset_sort" id="asset_sort" class="form-control form-select">
                                            <option value=""></option>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-md-4">

                                    <div class="form-group">
                                        <label for="sort_sequence">Sort Sequence...</label>
                                        <div class="d-flex py-2 gap-1" id="sort_sequence">
                                            <input type="radio" class="yyestate-check-radio" name="asc" id="asc">
                                            <label for="asc">Ascending</label>
                                            <input type="radio" class="yyestate-check-radio " name="desc" id="desc">
                                            <label for="desc">Descending</label>
                                        </div>

                                    </div>
                                </div>

                            </div>

                            <hr>
                            <div class="section-title fs-5"><i class="yyestate-text-primary las la-angle-right"></i>PDF Print Setup</div>
                           
                            <div class="col px-3">
                                <div class="col-md-4">

                                    <div class="form-group">
                                        <label for="sort_sequence">Orientation:</label>
                                        <div class="d-flex py-2 gap-1" id="sort_sequence">
                                            <input type="radio" class="yyestate-check-radio" name="portrait" id="portrait">
                                            <label for="portrait">Portrait</label>
                                            <input type="radio" class="yyestate-check-radio " name="landscape" id="landscape">
                                            <label for="landscape">Landscape</label>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-8">

                                    <div class="form-group">
                                        <label for="sort_sequence">Personalization:</label>
                                        <div class="d-flex py-2 gap-1" id="sort_sequence">
                                            <input type="checkbox" class="yyestate-checkbox" name="print_my_companyname" id="print_my_companyname">
                                            <label for="print_my_companyname">Print My Company Name</label>
                                            <input type="checkbox" class="yyestate-checkbox " name="remove_yyestate_logo" id="remove_yyestate_logo">
                                            <label for="remove_yyestate_logo">Remove YYESTATE Logo and name (for paid customers)</label>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <hr>

                            <!-- ACTIONS -->
                            <div class="d-flex justify-content-between gap-2">
                                <div>
                                    <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_load_default"><i class="las la-undo-alt pe-1"></i>Load Default</button>
                                </div>
                                <div>
                                    <button class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_generate_report">Generate Report</button>
                                    <button class="btn yyestate-hover yyestate-w-sm border" id="btn_save_setup">Save Setup</button>
                                    <button class="btn yyestate-hover yyestate-w-sm border" id="btn_cancel_setup">Cancel</button>
                                </div>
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
    const reportMenu = document.getElementById('report_menu');
    const customerReportArrow = document.getElementById('insurance_report_arrow');
    const customerReportMenu = document.getElementById('insurancebyassettag_report_menu');
    const customerReportUl = customerReportArrow.nextElementSibling;

    if (reportMenu) {
        customerReportArrow.classList.add('subdrops');
        reportMenu.querySelector('a').classList.add('active-subdrop');
        customerReportUl.classList.add('d-block');
        customerReportMenu.classList.add('active');
    }




    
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