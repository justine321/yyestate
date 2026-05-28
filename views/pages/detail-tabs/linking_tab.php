<div class="tab-pane" id="linking-tab-content">
    <!-- PHOTOS -->
    <div class="d-flex  justify-content-between">
        <h4 class="card-title mb-0">Asset Linking</h4>
        <div class="d-none">
            <button type="button" id="btn_add_linking" name="btn_add_linking" class="btn btn-sm yyestate-hover border"> <i class="la la-plus"></i> Add New</button>
        </div>
    </div>
    <hr>
    <div class="row ">
        <div class="col-md-12">
            <div class="d-flex form-group gap-1 mb-0">
                <input type="checkbox" class="yyestate-checkbox">
                <label class="form-label">Transact as a whole</label>
            </div>
            <p class="text-muted">Select this checkbox to indicate that this asset and its linking assets should be audited/check-out/checked-in, etc., as a group.</p>
        </div>
        <div class="asset_documents">
            <div class="form-group">
                <button type="button" id="btn_add_linking" name="btn_add_linking" class="btn btn-sm yyestate-hover border"><i class="las la-link"></i> Link Child Asset </button>
            </div>
            <table id="linking_datatable" class="table table-bordered yyestate-table-fs-normal">
                <thead class="yyestate-custom-table-header">
                    <tr>
                        <th></th>
                        <th>Relation</th>
                        <th>Asset Tag ID</th>
                        <th>Description</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>this asset ></td>
                        <td>&#8369; 35,0000.00</td>
                        <td>&#8369; 35,0000.00</td>
                        <td>36 Months</td>
                        <td><button type="button" id="btn_add_linking" name="btn_add_linking" class="btn btn-sm yyestate-hover border"><i class="las la-unlink"></i> UnLink</button></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

</div>