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
                        <span>Report Quarterly Asset Depreciation</span></h5>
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
                            <!-- BY YEAR -->
                            <div class="mb-4 d-flex justify-content-between">
                                <div class="align-items-center d-flex gap-2 ">
                                    <h4 class="card-title mb-0">
                                        <svg xmlns="https://www.w3.org/2000/svg" viewBox="0 0 16 16" id="sliders" style="transform: rotate(90deg); width: 20px;height: 20px;">
                                            <path fill-rule="evenodd" d="M11.5 2a1.5 1.5 0 100 3 1.5 1.5 0 000-3zM9.05 3a2.5 2.5 0 014.9 0H16v1h-2.05a2.5 2.5 0 01-4.9 0H0V3h9.05zM4.5 7a1.5 1.5 0 100 3 1.5 1.5 0 000-3zM2.05 8a2.5 2.5 0 014.9 0H16v1H6.95a2.5 2.5 0 01-4.9 0H0V8h2.05zm9.45 4a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm-2.45 1a2.5 2.5 0 014.9 0H16v1h-2.05a2.5 2.5 0 01-4.9 0H0v-1h9.05z" style="fill:#b37f4f;"></path>
                                        </svg>
                                        Select Quarter and Year: 
                                    </h4>
                                    <div class="align-items-center d-flex gap-2 ">
                                        <div class="align-items-center form-group mb-0 d-flex gap-2">
                                            <select name="select_quarter" id="select_quarter" class="form-control form-select form-control-sm rounded-1">
                                                <?php for ($i = 1; $i <= 4; $i++) { ?>
                                                <option value="<?php echo $i; ?>"><?php echo "Q" . $i; ?></option>
                                                <?php } ?>
                                            </select>
                                            <select name="select_year" id="select_year" class="form-control form-select form-control-sm rounded-1 w-auto">
                                            </select>
                                        </div>
                                    </div>
                                </div>

                            </div>  

                            <!-- GROUP BY -->
                            <div class="mb-4 d-flex justify-content-between">
                                <div>
                                    <div class="d-flex gap-2 justify-content-start">
                                        <div class="align-items-center d-flex gap-2 ">
                                            <div class="card-title mb-0 fs-6">Group By</div>
                                            <div class="align-items-center form-group mb-0">
                                                <select name="select_groupby" id="select_groupby" class="form-control form-select form-control-sm rounded-1">
                                                    <option value="" selected>None</option>
                                                    <option value="category">Category</option>
                                                    <option value="department">Department</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- BY MONTH -->
                                        <div class="align-items-center d-flex gap-2 d-none"id="byCategory">
                                            <div class="card-title mb-0 fs-6">Category:</div>
                                            <div class="align-items-center d-flex form-group gap-1 mb-0">
                                                <select name="select_month" id="select_month" class="form-control form-select form-control-sm rounded-1">
                                                </select>
                                            </div>
                                        </div>

                                        <!-- BY YEAR -->
                                        <div class="align-items-center d-flex gap-2 d-none" id="byDept">
                                            <div class="card-title mb-0 fs-6">Department:</div>
                                            <div class="align-items-center d-flex form-group gap-1 mb-0">
                                                <select name="selectMonth" id="selectMonth" class="form-control form-select form-control-sm rounded-1">
                                                </select>
  
                                            </div>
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
                                        <button type="button" id="btn_setup_columns" class=" btn btn-sm yyestate-text-white yyestate-bg-primary w-auto"><i class="la la-cog"></i> Setup Columns</button>
                                    </div>


                                    

                                </div>
                            </div>                    
                        
                            <hr>
                            <div class="yyestate-table-height hide-scroll">

                                <table class="table yyestate-datatable yyestate-table-fs-normal mb-0 no-footer table table-bordered table-stripped " >
                                    <tbody>
                                        <?php for ($i = 1; $i <= 2; $i++) { ?>

                                            <tr class="heading">
                                                <td colspan="5" class="py-2">
                                                   Year: 2026 <?php echo $i; ?>
                                                </td>
                                            </tr>

                                            <tr>
                                                <th scope="col" class="yyestate-td-label py-2">Asset Tag ID</th>
                                                <th scope="col" class="yyestate-td-label py-2">Description</th>
                                                <th scope="col" class="yyestate-td-label py-2 text-center">Date Acquired</th>
                                                <th scope="col" class="yyestate-td-label py-2">Accumulated Depreciation</th>
                                                <th scope="col" class="yyestate-td-label py-2 text-end">Book Value</th>
                                                <th scope="col" class="yyestate-td-label py-2 text-end">Quarterly Dep. Expense</th>
                                                <th scope="col" class="yyestate-td-label py-2 text-end">End of Service Life</th>
                                            </tr>

                                            <tr class="py-2">
                                                <td><a target="_blank" rel="noopener" href="/assets/detail/26881672">AO001</a></td>
                                                <td>Lenovo laptop</td>
                                                <td class="text-center">05/12/2023</td>
                                                <td>TTI</td>
                                                <td class="text-end">₱35,000.00</td>
                                                <td class="text-end">₱35,000.00</td>
                                                <td class="text-end">₱35,000.00</td>
                                            </tr>

                                            <tr class="price_total py-2">
                                                <td class="text-nowrap" style="text-align:left; font-weight:bold">1 assets</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td class="price_sum excel-sum pdf-sum text-nowrap">
                                                    <span>₱35,000.00</span>
                                                </td>
                                            </tr>

                                            <!-- GAP ROW -->
                                            <tr>
                                                <td colspan="5" class="h-25 border-0"></td>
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
                                            <input class=" yyestate-checkbox" type="checkbox" value="Serial No." id="col_serial_no" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_serial_no">
                                                Serial No.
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
                                            <input class=" yyestate-checkbox" type="checkbox" value="Accumulated Depreciation" id="col_asset_life" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_asset_life">
                                                Accumulated Depreciation
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Quarterly Dep. Expense" id="col_quarterlydepr" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_quarterlydepr">
                                                Quarterly Dep. Expense
                                            </label>
                                        </div>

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
                                            <input class=" yyestate-checkbox" type="checkbox" value="End of Service Life" id="col_endofservicelife" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_endofservicelife">
                                                End of Service Life
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Loss" id="col_loss" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_loss">
                                                Loss
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Gain" id="col_gain" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_gain">
                                                Gain
                                            </label>
                                        </div>


                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Sale Amount" id="col_sale_amount" data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_sale_amount">
                                                Sale Amount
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


                                    </div>
                                </div>

                                <!-- Row 2 -->
                                <div class="d-flex gap-3 mb-3 px-3">
                                    <div class="col-md-3">
                                        <h6 class="section-title fs-6">Mischelaneous fields</h6>
                                        
                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Disposal Date" id="col_disposaldate"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_disposaldate">
                                                Disposal Date
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input class=" yyestate-checkbox" type="checkbox" value="Reason" id="col_reason"  data-table="tableColumnSetUp">
                                            <label class="form-check-label" for="col_reason">
                                                Reason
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
                                                <th>Date Acquired</th>
                                                <th>Accumulated Depreciation</th>
                                                <th>Book Value</th>
                                                <th>Quarterly Dep. Expense</th>
                                                <th>End of Service Life</th>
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
    const customerReportArrow = document.getElementById('depreciation_report_arrow');
    const customerReportMenu = document.getElementById('depreciationbyquarter_report_menu');
    const customerReportUl = customerReportArrow.nextElementSibling;

    if (reportMenu) {
        customerReportArrow.classList.add('subdrops');
        reportMenu.querySelector('a').classList.add('active-subdrop');
        customerReportUl.classList.add('d-block');
        customerReportMenu.classList.add('active');
    }



    listOfYear('select_year')

    $(document).on('change', 'select#select_groupby', function(){
        let thisValue = $(this).val();
        if(thisValue == 'category') {
            $('div#byCategory').removeClass('d-none').addClass('d-block');
            $('div#byDept, div#byDateRange').removeClass('d-block').addClass('d-none');
        }else if(thisValue == 'department') {
            $('div#byCategory').removeClass('d-block').addClass('d-none');
            $('div#byDept').removeClass('d-none').addClass('d-block');
        }else{
            $('div#byCategory, div#byDept').removeClass('d-block').addClass('d-none');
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