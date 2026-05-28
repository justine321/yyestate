<!-- DOCUMENT MODAL -->

<div class="modal fade" id="reserve-modals" data-bs-keyboard="false" data-bs-backdrop="static" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" >Add a Reservation</h5>
                <button type="button" class="btn-close close" id="btn-close-modal-docs" data-bs-dismiss="modal" aria-label="Close"
                    >
                </button>
            </div>

            <div class=" border-0 card ">
                <div class=" border-0 card-body ">
                    <form id="form_reserve">

                        <div class="form-group mb-3">
                            <label for="dateRange" class="form-label fw-bold">Schedule *</label>
                            
                            <?php
                                require('../components/template/date_range.php');
                            ?>
                        </div>

                        <div class="form-group mb-3">                                
                            <div class="align-items-center d-flex gap-4">
                                <label for="inputPassword">Reserve For <span class="text-danger">*</span></label>
                                <div class="align-items-center d-flex gap-2">
                                    <input type="radio" class="yyestate-check-radio mr- 10" id="asset_reserve_person"><span class="m-r-10">Person</span>
                                    <input type="radio" class="yyestate-check-radio" id="asset_reserve_sitelocation"><span class="m-r-10">Site / Location</span>
                                    <input type="radio" class="yyestate-check-radio mr- 10" id="asset_reserve_customer"><span class="m-r-10">Customer</span>
                                </div>
                            </div>
                        </div>

                        <!-- SITE AND LOCATION -->
                        <div id="asset_reserve_location" class="d-none">
                            <div class="form-group mb-3">
                                <label for="">Site <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select name="reseve_site" id="reseve_site" class="form-select form-control">
                                        <option value="">Select Site</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label for="">Location <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select name="reseve_location" id="reseve_location" class="form-select form-control">
                                        <option value="">Select Location</option>
                                    </select>
                                </div>
                            </div>
                        </div>



                        <!-- RESERVE PERSON -->
                        <div id="asset_reserve_person">

                            <div class="form-group mb-3">
                                <label for="reserve_persons">Persons <span class="text-danger">*</span></label>
                                <div class="input-group align-items-center d-flex  justify-content-center">
                                    <input list="list_asset_person" class="form-control" name="reserve_persons" id="reserve_persons" placeholder="Select Person">
                                    <datalist id="list_asset_person">
                                    </datalist>
                                    <a class="border btn btn-sm m-1 p-2 yyestate-hover yyestate-w-sm" id="btn_new_persons"><i class="las la-plus" aria-hidden="true"></i>New</a>
                                </div>
                            </div>       
                        </div>


                        <!-- RESERVE CUSTOMER -->
                        <div id="asset_reserve_customer" class="d-none">

                            <div class="form-group mb-3">
                                <label for="reserve_customer">Customer <span class="text-danger">*</span></label>
                                <div class="input-group align-items-center d-flex  justify-content-center">
                                    <input list="list_asset_person" class="form-control" name="reserve_customer" id="reserve_customer" placeholder="Select Person">
                                    <datalist id="list_asset_person">
                                    </datalist>
                                    <a class="border btn btn-sm m-1 p-2 yyestate-hover yyestate-w-sm" id="btn_new_customer"><i class="las la-plus" aria-hidden="true"></i>New</a>
                                </div>
                            </div>    

                        </div>

                        <div class="form-group mb-3" id="asset_reserve_notes">
                            <label for="reserve_notes">Notes</label>
                            <div class="input-group">
                                <textarea name="reserve_notes" id="reserve_notes" class="form-control yyestate-textarea" rows="3" cols="10"></textarea>
                            </div>
                        </div>


                        <div class="form-group">
                            <div class="d-flex gap-1 mb-0">
                                <input type="checkbox" class="yyestate-checkbox">
                                <label class="form-label">Send Confirmation Email</label>

                            </div>
                            <div class="input-group">
                                <input type="email" name="reserve_email" id="reserve_email" class="form-control">
                            </div>
                        </div>

                          
                        <hr>

                        <div class="form-group float-end">
                            <button type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_asset_reserve"> Link reserve</button>
                            <button type="button" class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_asset_reserve" data-bs-dismiss="modal"> Cancel</button>                                                
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>


