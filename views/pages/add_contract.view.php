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
                        <span>Add a Contract / Software License</span></h5>
                    </div>
                </div>




            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">         

                        <form  id="form_Funding " >
                            
                            <h4 class="card-title">Add a Contract / Software License</h4>
                            <p class="text">Include detailed information about your new contract/software license. Then, tag specific assets on the Contract / Software License View page.</p>

                            <div class="px-lg-5">

                                <div class="row">
                                    <!-- Left Column -->
                                    <div class="col-12 col-lg-12 mb-3 mb-lg-0">
                                        <div class="form-group">
                                            <label for="contract_license_name">Contract / License Title<span class="text-danger">*</span></label>
                                            <input type="text" name="contract_license_name" id="contract_license_name" class="form-control">

                                        </div>

                                        <div class="form-group">
                                            <label for="contract_description">Description</label>
                                            <input type="text" name="contract_description" id="contract_description" class="form-control">

                                        </div>

                                        <div class="form-group">
                                            <label for="contract_hyperlink">Hyper Link</label>
                                            <input type="text" name="contract_hyperlink" id="contract_hyperlink" class="form-control" placeholder="https://example.com">

                                        </div>

                                    </div>

                                    <!-- LEFT Column -->
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <label for="contract_no">Contract No. </label>
                                            <input type="text" name="contract_no" id="contract_no" class="form-control">   
                                        </div>

                                        <div class="form-group">
                                            <label for="contract_cost">Cost </label>
                                            <div class="input-group">
                                                <span class="input-group-text">&#8369;</span>
                                                <input type="text" name="contract_cost" id="contract_cost" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="contract_start_date">Start Date <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="date" name="contract_start_date" id="contract_start_date" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group" id="end_date">
                                            <label for="contract_end_date">End Date <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="date" name="contract_end_date" id="contract_end_date" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="input-group gap-1">
                                                <input type="checkbox" name="no_end_date" id="no_end_date" class="yyestate-checkbox">
                                                <label for="no_end_date">No End Date</label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Right Column -->
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <label for="contract_vendor">Vendor</label>
                                            <input type="text" name="contract_vendor" id="contract_vendor" class="form-control">   
                                        </div>

                                        <div class="form-group">
                                            <label for="contract_cont_person">Contact Person </label>
                                            <div class="input-group">
                                                <span class="input-group-text">&#8369;</span>
                                                <input type="text" name="contract_cont_person" id="contract_cont_person" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="contract_phone_no">Phone No.</label>
                                            <div class="input-group">
                                                <input type="number" name="contract_phone_no" id="contract_phone_no" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="contract_no_license">No. of Licenses</label>
                                            <div class="input-group">
                                                <input type="text" name="contract_no_license" id="contract_no_license" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <hr>

                                    <div class="form-group float-end  px-lg-5">
                                        <button type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_save_contract" name="btn_save_contract">Save</button>
                                        <button type="button" id="btn_cancel_contract" class="btn btn-sm yyestate-hover border" onclick="location.href='../pages/contracts.php'"></i>Cancel</button>

                                    </div>

                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

                        
    </div>
    <!-- /Page Content -->





</div>
<!-- /Page Wrapper -->
 


<?php require(APP_PATH . 'components/cdns.php') ?>

<script>
        const list_menu = document.getElementById('list_menu');
    list_menu.querySelector('a').classList.add( 'active-subdrop');

    const list_contracts_menu = document.getElementById('list_contracts_menu');
    list_contracts_menu.classList.add('active');
    
    $(document).on('change', 'input#no_end_date', function(){
        if($(this).is(':checked')) {
            $('div#end_date').addClass('d-none').fadeOut();
        }else{
            $('div#end_date').removeClass('d-none').fadeIn();
        }
    });

</script>