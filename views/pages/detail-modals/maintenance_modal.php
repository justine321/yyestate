<!-- DOCUMENT MODAL -->

<div class="modal fade" id="maintenance-modals" data-bs-keyboard="false" data-bs-backdrop="static" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" >Asset Maintenance</h5>
                <button type="button" class="btn-close close" id="btn-close-modal-docs" data-bs-dismiss="modal" aria-label="Close"
                    >
                </button>
            </div>

            <div class=" border-0 card ">
                <div class=" border-0 card-body ">
                    <form id="form_maintenance">
                    
                        <div class="form-group mb-3">
                            <label for="asset_maintenance_month" >
                                Title
                            </label>
                            <div class="input-group">
                                <input type="text" name="asset_maintenance_month" id="asset_maintenance_month" class="form-control req">
                            </div>
                        </div>



                        <div class="form-group mb-3">
                            <label for="asset_maintenance_details" >
                               Details
                            </label>
                            <div class="input-group">
                                <textarea name="asset_maintenance_details" id="asset_maintenance_details" class="form-control yyestate-textarea" rows="3" cols="10"></textarea>
                            </div>
                        </div>


                        <div class="form-group mb-3">
                            <label for="asset_maintenance_by" >
                                Maintained By
                            </label>
                            <div class="input-group">
                                <input type="text" name="asset_maintenance_by" id="asset_maintenance_by" class="form-control req">
                            </div>
                        </div>

                    
                        <div class="row">
                            <div class="col-md-6">

                                <div class="form-group mb-3">
                                    <label for="asset_due_date" >
                                        Due Date <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="date" name="asset_due_date" id="asset_due_date" class="form-control">
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="asset_maintenance_status" >
                                        Maintenance Status
                                    </label>
                                    <div class="input-group">
                                        <select name="asset_maintenance_status" id="asset_maintenance_status" class="form-select form-control">

                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">

                                <div class="form-group mb-3">
                                    <label for="asset_completed_date" >
                                        Date Completed <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="date" name="asset_completed_date" id="asset_completed_date" class="form-control">
                                    </div>
                                </div>


                            </div>
                            <div class="col-md-6">

                                <div class="form-group mb-3">
                                    <label for="asset_maintenance_cost" >
                                        Maintenance Cost <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="number" name="asset_maintenance_cost" id="asset_maintenance_cost" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">

                                <div class="form-group mb-3">                                
                                    <div class="align-items-center d-flex gap-4">
                                        <label for="inputPassword">Repeating</label>
                                        <div class="align-items-center d-flex gap-2">
                                            <input type="radio" class="yyestate-check-radio mr- 10"><span class="m-r-10">Yes</span>
                                            <input type="radio" class="yyestate-check-radio"><span class="m-r-10">No</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">                                
                                    <div class="align-items-center d-flex gap-4">
                                        <label for="inputPassword">Frequency</label>
                                        <div class="align-items-center d-flex gap-2">
                                            <input type="radio" class="yyestate-check-radio mr- 10"><span class="m-r-10">Daily</span>
                                            <input type="radio" class="yyestate-check-radio"><span class="m-r-10">Weekly</span>
                                            <input type="radio" class="yyestate-check-radio mr- 10"><span class="m-r-10">Monthly</span>
                                            <input type="radio" class="yyestate-check-radio"><span class="m-r-10">Yearly</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    
                    
                        <p class="text-muted">
                            <strong>Note:</strong> <span class="text-danger">*</span> is a
                            required field.
                        </p>

                        <hr>

                        <div class="form-group float-end">
                            <button type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_asset_maintenance"> Save</button>
                            <button type="button" class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_asset_maintenance" data-bs-dismiss="modal"> Cancel</button>                                                
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>


