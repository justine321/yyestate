<!-- DOCUMENT MODAL -->

<div class="modal fade" id="warranty-modals" data-bs-keyboard="false" data-bs-backdrop="static" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" >Asset Warranty</h5>
                <button type="button" class="btn-close close" id="btn-close-modal-docs" data-bs-dismiss="modal" aria-label="Close"
                    >
                </button>
            </div>

            <div class=" border-0 card ">
                <div class=" border-0 card-body ">
                    <form id="form_warranty">
                    
                        <div class="form-group mb-3">
                            <label for="asset_warranty_month" >
                                Length (months)
                            </label>
                            <div class="input-group">
                                <input type="number" name="asset_warranty_month" id="asset_warranty_month" class="form-control req">
                            </div>
                        </div>
                    
                        
                        <div class="form-group mb-3">
                            <label for="asset_depre_date" >
                                Expiration Date <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="date" name="asset_depre_date" id="asset_depre_date" class="form-control">
                            </div>
                        </div>


                        <div class="form-group mb-3">
                            <label for="asset_warranty_notes" >
                               Notes
                            </label>
                            <div class="input-group">
                                <textarea name="asset_warranty_notes" id="asset_warranty_notes" class="form-control yyestate-textarea" rows="3" cols="10"></textarea>
                            </div>
                        </div>
                        
                        

                        <p class="text-muted">
                            <strong>Note:</strong> <span class="text-danger">*</span> is a
                            required field.
                        </p>

                        <hr>

                        <div class="form-group float-end">
                            <button type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_asset_warranty"> Save</button>
                            <button type="button" class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_asset_warranty" data-bs-dismiss="modal"> Cancel</button>                                                
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>


