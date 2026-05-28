<!-- DOCUMENT MODAL -->

<div class="modal fade" id="depreciation-modals" data-bs-keyboard="false" data-bs-backdrop="static" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" >Manage Asset Depreciation</h5>
                    <button type="button" class="btn-close close" id="btn-close-modal-docs" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class=" border-0 card ">
                    <div class=" border-0 card-body ">
                        <form id="form_depreciation">
                            <div class="form-group mb-3">
                                
                                <div class="align-items-center d-flex gap-4">
                                    <label for="inputPassword">Depreciation Asset</label>
                                    <div class="align-items-center d-flex gap-2">
                                        <input type="radio" class="yyestate-check-radio mr- 10"><span class="m-r-10">Yes</span>
                                        <input type="radio" class="yyestate-check-radio"><span class="m-r-10">No</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="asset_desc" >
                                    Depreciation Cost
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">₱</span>
                                    <input type="number" name="asset_depre_cost" id="asset_depre_cost" class="form-control req">
                                </div>
                                <span class="d-block yyestate-fs-small">including sales tax, freight and installation</span>
                            </div>
                            

                            <div class="form-group mb-3">
                                <label for="asset_desc" >
                                    Salvage Value
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">₱</span>
                                    <input type="number" name="depre_salvage_value" id="depre_salvage_value" class="form-control req">
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="asset_depre_asset_life" >
                                    Asset Life (months)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">₱</span>
                                    <input type="number" name="asset_depre_asset_life" id="asset_depre_asset_life" class="form-control req">
                                </div>
                            </div>
                            

                            <div class="form-group mb-3">
                                <label for="asset_depre_method" >
                                    Depreciation Method
                                </label>
                                <div class="input-group">
                                    <select name="asset_depre_method" id="asset_depre_method" class="form-select form-control"></select>
                                </div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="asset_depre_date" >
                                    Date Required
                                </label>
                                <div class="input-group">
                                    <input type="date" name="asset_depre_date" id="asset_depre_date" class="form-control">
                                </div>
                            </div>
                            

                            <p class="text-muted">
                                <strong>Note:</strong> <span class="text-danger">*</span> is a
                                required field.
                            </p>

                            <hr>

                            <div class="form-group float-end">
                                <button type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_asset_depreciation"> Update</button>
                                <button type="button" class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_asset_depreciation" data-bs-dismiss="modal"> Cancel</button>                                                
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>


