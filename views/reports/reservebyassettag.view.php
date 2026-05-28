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
                        <span>Report Reserve by AssetTag</span></h5>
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


                            <div class="d-flex gap-2 justify-content-start mb-4">
                                <div class="align-items-center d-flex gap-2 ">
                                    <div class="card-title mb-0 fs-6">Filter Status</div>
                                    <div class="align-items-center form-group mb-0">
                                        <select name="filter_status_select" id="filter_status_select" class="form-control form-select form-control-sm rounded-1">
                                            <option value="curr_status">Upcoming</option>
                                            <option value="all_time">All Time</option>
                                            <option value="year">Year</option>
                                            <option value="month">Month</option>
                                            <option value="date_range">Date Range</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- BY MONTH -->
                                <div class="align-items-center d-flex gap-2 d-none"id="byMonth">
                                    <div class="card-title mb-0 fs-6">Starting Month/Year:</div>
                                    <div class="align-items-center d-flex form-group gap-1 mb-0">
                                        <select name="select_month" id="select_month" class="form-control form-select form-control-sm rounded-1">
                                        </select>
                                        <select name="select_year" id="select_year" class="form-control form-select form-control-sm rounded-1">
                                        </select>
                                    </div>
                                </div>

                                <!-- BY YEAR -->
                                <div class="align-items-center d-flex gap-2 d-none" id="byYear">
                                    <div class="card-title mb-0 fs-6">Select Month/Year:</div>
                                    <div class="align-items-center d-flex form-group gap-1 mb-0">
                                        <select name="selectMonth" id="selectMonth" class="form-control form-select form-control-sm rounded-1">
                                        </select>
                                        <select name="selectYear" id="selectYear" class="form-control form-select form-control-sm rounded-1">
                                        </select>
                                    </div>
                                </div>

                                <!-- BY DATE RANGE -->
                                 <div id="byDateRange" class="align-items-center d-flex gap-2 d-none">
                                     <label class="mb-0 fs-6" for="dateRange">Date Range:</label>
                                    <?php
                                        require('../components/template/date_range.php');
                                    ?>
                                 </div>

                            </div>  

                            <div class="d-flex gap-2 justify-content-between mb-4">
                                <div class="align-items-center d-flex gap-2 ">
                                    <div class="card-title mb-0 fs-6">Excluded Person</div>
                                    <input type="checkbox" name="exclude_person" id="exclude_person" class="yyestate-checkbox">
                                    
                                    <div class="card-title mb-0 fs-6">Excluded Site/Location</div>
                                    <input type="checkbox" name="exclude_sitelocation" id="exclude_sitelocation" class="yyestate-checkbox">

                                    <div class="card-title mb-0 fs-6">Excluded Customer</div>
                                    <input type="checkbox" name="exclude_customers" id="exclude_customers" class="yyestate-checkbox">
                                </div>

                                <div class="align-items-center d-flex gap-2 ">
                                    <div class="align-items-center d-flex gap-2 d-none" id="byPerson">
                                        <div class="card-title mb-0 fs-6">Person</div>
                                        <div class="align-items-center form-group mb-0">
                                            <select name="select_person" id="select_person" class="form-control form-select form-control-sm rounded-1">
                                                <option value="">Select Person</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="align-items-center d-flex gap-2 d-none" id="bySiteLocation">
                                        <div class="card-title mb-0 fs-6">Site / Location</div>
                                        <div class="align-items-center form-group mb-0">
                                            <select name="select_sitelocation" id="select_sitelocation" class="form-control form-select form-control-sm rounded-1">
                                                <option value="">Select Site / Location</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="align-items-center d-flex gap-2 d-none" id="byCustomer">
                                        <div class="card-title mb-0 fs-6">Customer</div>
                                        <div class="align-items-center form-group mb-0">
                                            <select name="select_customers" id="select_customers" class="form-control form-select form-control-sm rounded-1">
                                                <option value="">Select Customer</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                            </div>  

                            <div class="mb-4 d-flex justify-content-end">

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
                            <div class="table-responsive">
                                <table id="asset_datatable" class="table yyestate-datatable mb-0 no-footer table table-border table-bordered table-stripped">
                                    <thead>
                                        <tr>
                                            <th>Asset Tag ID</th>
                                            <th>Description</th>
                                            <th>Rserve For</th>
                                            <th>Begin Date</th>
                                            <th>End Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    <?php for ($i = 0; $i < 1; $i++) { ?>
                                        <tr>
                                            <td>Sample</td>
                                            <td>Sample</td>
                                            <td>Sample</td>
                                            <td>10000</td>
                                            <td>10000</td>
                                        </tr>
                                    <?php } ?>
                                    </tbody>
                                </table>
                            </div>


                        </div>

                        <!-- SETUP COLUMN -->
                        <div class="form-section d-none" id="setup_column">
                           
                            <div class="section-title fs-5"><i class="yyestate-text-primary las la-angle-right"></i>Select Table Columns</div>
                            <h6 class="section-title text-muted fs-6 m-l-15">Check the columns you want to see in the List.</h6>

                            <div id="tableSectionSetup">
                                <!-- Row 1 -->
                                
                                <div class="d-flex gap-3 mb-3 px-3">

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
                                            <input class=" yyestate-checkbox" type="checkbox" value="Created by" id="col_created_by" data-table="tableColumnSetUp">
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
                                <div class="d-flex gap-3 mb-3 px-3">

                                    <!-- EMPLOYEE fields -->
                                    <div class="col-md-3">
                                        <h6 class="section-title fs-6">Person /Employee fields</h6>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Employee ID" id="col_employeeid"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_employeeid">
                                                Employee ID
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Person Created by" id="col_personcreatedby"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_personcreatedby">
                                                Person Created by
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Person Email" id="col_personemail"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_personemail">
                                                Person Email
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Person Name" id="col_personname"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_personname">
                                                Person Name
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Person Notes" id="col_personnotes"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_personnotes">
                                                Person Notes
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Person Phone" id="col_personphone"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_personphone">
                                                Person Phone
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Title" id="col_title"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_title">
                                                Title
                                            </label>
                                        </div>
                                    </div>
                                    <!-- customer fields -->
                                    <div class="col-md-3">
                                        <h6 class="section-title fs-6">Customer fields</h6>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Address 1" id="col_addressprimary"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_addressprimary">
                                                Address 1
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Address 2" id="col_addresssecondary"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_addresssecondary">
                                                Address 2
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
                                            <input class=" yyestate-checkbox" type="checkbox" value="Customer Created by" id="col_customercreatedby"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_customercreatedby">
                                                Customer Created by
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Customer Email" id="col_customeremail"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_customeremail">
                                                Customer Email
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Customer Name" id="col_customername"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_customername">
                                                Customer Name
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Customer Notes" id="col_customernotes"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_customernotes">
                                                Customer Notes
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
                                    <!-- RESERVATION FIELDS -->
                                    <div class="col-md-3" >
                                        <h6 class="section-title fs-6">Reservation fields</h6>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Begin Date" id="col_begindate"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_begindate">
                                                Begin Date
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="End Date" id="col_enddate"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_enddate">
                                                End Date
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Reservation Notes" id="col_reservationnotes"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_reservationnotes">
                                                Reservation Notes
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Reservation Action by" id="col_reservationactionby"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_reservationactionby">
                                                Reservation Action by
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Reservation Action on" id="col_reservationactionon"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_reservationactionon">
                                                Reservation Action on
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Reservation Action on" id="col_reservationactionon"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_reservationactionon">
                                                Reservation Action on
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Reserve For" id="col_reservefor"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_reservefor">
                                                Reserve For
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Reserve For Customer" id="col_reserveforcustomers"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_reserveforcustomers">
                                                Reserve For Customer
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Reserve For Site / Location" id="col_reserveforsitelocation"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_reserveforsitelocation">
                                                Reserve For Site / Location
                                            </label>
                                        </div>


                                    </div>
                                    <!-- EVENT FIELDS -->
                                    <div class="col-md-3">
                                        <h6 class="section-title fs-6">Event fields</h6>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Assigned to" id="col_asign_to"  data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_asign_to">
                                                Assigned to
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Event Date" id="col_event_date"  data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_event_date">
                                                Event Date
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Event Due Date" id="col_event_duedate"  data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_event_duedate">
                                                Event Due Date
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Leased to" id="col_lease_to"  data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_lease_to">
                                                Leased to
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Status" id="col_event_status"  data-table="tableLocationHeader">
                                            <label class="form-check-label" for="col_event_status">
                                                Status
                                            </label>
                                        </div>

                                    </div>


                                <div class="col-md-3">
                                    <h6 class="section-title fs-6">Asset Custom fields</h6>

                                    <div class="form-group">
                                        <input class=" yyestate-checkbox" type="checkbox" value="Color" id="col_color" data-table="tableSiteHeader">
                                        <label class="form-check-label" for="col_color">
                                            Color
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
                                            <th>Asset Tag ID</th>
                                            <th>Description</th>
                                            <th>Rserve For</th>
                                            <th>Begin Date</th>
                                            <th>End Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>John</td>
                                            <td>Sample</td>
                                            <td>Sample</td>
                                            <td>Sample</td>
                                            <td>Sample</td>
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
    const customerReportArrow = document.getElementById('reserve_report_arrow');
    const customerReportMenu = document.getElementById('reservebyassettag_report_menu');
    const customerReportUl = customerReportArrow.nextElementSibling;

    if (reportMenu) {
        customerReportArrow.classList.add('subdrops');
        reportMenu.querySelector('a').classList.add('active-subdrop');
        customerReportUl.classList.add('d-block');
        customerReportMenu.classList.add('active');
    }

    //list of months and years
    listOfMonth('select_month');
    listOfYear('select_year');
    listOfMonth('selectMonth');
    listOfYear('selectYear');


    //CHECK

    onCheckDisplay('exclude_person', 'byPerson');
    onCheckDisplay('exclude_sitelocation', 'bySiteLocation');
    onCheckDisplay('exclude_customers', 'byCustomer');

    $('input#dateRange').addClass('form-control-sm rounded-1')

    $(document).on('change', 'select#filter_status_select', function(){
        let thisValue = $(this).val();
        if(thisValue == 'year') {
            $('div#byYear').removeClass('d-none').addClass('d-block');
            $('div#byMonth, div#byDateRange').removeClass('d-block').addClass('d-none');
        }else if(thisValue == 'month') {
            $('div#byMonth').removeClass('d-none').addClass('d-block');
            $('div#byYear, div#byDateRange').removeClass('d-block').addClass('d-none');
        }else if(thisValue == 'date_range') {
            $('div#byDateRange').removeClass('d-none').addClass('d-block');
            $('div#byMonth, div#byYear').removeClass('d-block').addClass('d-none');
        }else{
            $('div#byMonth, div#byYear, div#byDateRange').removeClass('d-block').addClass('d-none');
        }
    })
    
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