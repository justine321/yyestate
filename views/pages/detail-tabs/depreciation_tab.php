<div class="tab-pane" id="depreciation-tab-content">
    <!-- PHOTOS -->
    <div class="d-flex  justify-content-between">
        <h4 class="card-title mb-0">Depreciation</h4>
        <div>
            <button type="button" id="btn_manage_depreciation" name="btn_manage_depreciation" class="btn btn-sm yyestate-hover border"> <i class="la la-plus"></i> Manage</button>
        </div>
    </div>
    <hr>
    <div class="row ">
        <div class="asset_documents">
            <table id="depreciation_datatable" class="table table-bordered yyestate-table-fs-normal">
                <thead class="yyestate-custom-table-header">
                    <tr>
                        <th>Date Acquired</th>
                        <th>Depreciable Cost</th>
                        <th>Salvage Value</th>
                        <th>Asset Life (months)</th>
                        <th>Depr. Method</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>05/12/2023</td>
                        <td>&#8369; 35,0000.00</td>
                        <td>&#8369; 35,0000.00</td>
                        <td>36 Months</td>
                        <td>Straight Line</td>
                    </tr>
                </tbody>
            </table>
        </div>
         <h4 class="card-title mb-0">Depreciation <span class="text-muted">yearly stats...</span></h4>
         <div class="row yyestate-line-chart-wrapper">
            <canvas id="costChart" height="350" width="350"></canvas>
         </div>
    </div>
    <hr>
    <div class="asset_documents_depreciation">
        <table id="depreciation_datatable" class="table table-bordered yyestate-table-fs-normal">
            <thead class="yyestate-custom-table-header">
                <tr>
                    <th colspan="2">Date Acquired</th>
                    <th>Depreciable Expense</th>
                    <th>Accumulated depreciation at year-end</th>
                    <th>Book value at year-end</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>&#8369; 35,0000.00</td>
                </tr>

            </tbody>
        </table>
    </div>
</div>