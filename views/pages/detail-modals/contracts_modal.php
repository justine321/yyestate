<!-- DOCUMENT MODAL -->

<div class="modal fade" id="contracts-modals" data-bs-keyboard="false" data-bs-backdrop="static" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" >Link a Contract / Software License</h5>
                <button type="button" class="btn-close close" id="btn-close-modal-docs" data-bs-dismiss="modal" aria-label="Close"
                    >
                </button>
            </div>

            <div class=" border-0 card ">
                <div class=" border-0 card-body ">
                    <form id="form_contracts">
                    
                       <div class="form-group">
                            <label for="asset_contracts_status" >
                                Select a contract/license from the list below. To define a new contract/license go to Advanced > Contracts/Licenses.
                            </label>
                       </div>
                        <div class="form-group mb-3">
                            <div class="input-group">
                                <select name="asset_contracts_status" id="asset_contracts_status" class="form-select form-control">
                                    <option value="">Nothing Selected</option>
                                </select>
                            </div>
                        </div>
                           
                        <hr>

                        <div class="form-group float-end">
                            <button type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_asset_contracts"> Link Contract</button>
                            <button type="button" class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_asset_contracts" data-bs-dismiss="modal"> Cancel</button>                                                
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>


