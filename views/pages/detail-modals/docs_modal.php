<!-- DOCUMENT MODAL -->

<div class="modal fade" id="documents-modals" data-bs-keyboard="false" data-bs-backdrop="static" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" >Upload Document to Asset</h5>
                    <button type="button" class="btn-close close" id="btn-close-modal-docs" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class=" border-0 card ">
                    <div class=" border-0 card-body ">
                            <form id="form_upload_docs">
                                <div class="form-group mb-3">
                                    <label for="docs_description" >
                                        Description <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="docs_description" id="docs_description" class="form-control req" >
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="docs_file" >
                                        Document <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="file" name="docs_file" id="docs_file" class="form-control" >
                                    </div>
                                </div>
                                
                                <p class="text-muted">
                                    <strong>Note:</strong> <span class="text-danger">*</span> is a
                                    required field.
                                </p>

                                <hr>

                                <div class="form-group float-end">
                                    <button type="button" class="btn btn-sm yyestate-text-white yyestate-bg-primary" type="button" id="btn_save_upload_docs"> Save</button>
                                    <button type="button" class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_upload_docs" data-bs-dismiss="modal"> Cancel</button>                                                
                                </div>
                            </form>

                    </div>
                </div>
            </div>
        </div>
    </div>


