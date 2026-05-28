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
                <div class="col-sm-12">
                    
                    <h5 class="page-title"><i class=" yyestate-text-primary la la-puzzle-piece"></i> <span>Asset View</span></h5>
                    
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">
                        <div class="align-content-center asset-header d-flex justify-content-between">
                            <h4 class="align-content-around card-title">Laptop</h4>
                            <div class="align-items-baseline d-flex gap-2">
                                <button class="btn btn-sm yyestate-hover border"><i class="la la-print"></i> Print</button>
                                <button class="btn btn-sm yyestate-hover border"><i class="la la-edit"></i> Edit Asset</button>
                                <div class="dropdown" id="select_controls">
                                    <button id="actionBtn" class="btn btn-sm dropdown-toggle pd-sm-10 px-2 yyestate-bg-primary yyestate-text-white yyetate-form-select-sm" type="button" data-bs-toggle="dropdown">
                                        More Actions
                                    </button>

                                    <ul class="dropdown-menu shadow action-menu">
                                        <li><a class="dropdown-item" data-value="broken"><i class="la la-unlink fs-4"></i> Broken</a></li>
                                        <li><a class="dropdown-item" data-value="checkout"><i class="la la-user fs-4"></i> Check out</a></li>
                                        <li><a class="dropdown-item" data-value="checkin"><i class="la la-user fs-4"></i> Check in</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" data-value="dispose"><i class="la la-recycle"></i> Dispose</a></li>
                                        <li><a class="dropdown-item" data-value="donate"><i class="la la-heart"></i> Donate</a></li>
                                        <li><a class="dropdown-item" data-value="lost"><i class="la la-thumbs-o-down fs-4"></i> Lost / Missing</a></li>
                                        <li><a class="dropdown-item" data-value="found"><i class="la la-thumbs-o-up fs-4"></i> Found</a></li>
                                        <li><a class="dropdown-item" data-value="lease"><i class="la la-send"></i> Lease</a></li>
                                        <li><a class="dropdown-item" data-value="lease_return"><i class="la la-send"></i> Lease return</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" data-value="sell"><i class="la la-file-invoice-dollar fs-4t"></i> Sell</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" data-value="delete"><i class="la la-trash"></i> Delete</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 text-center mb-4 mb-md-0">
                                <div class="border-0 card shadow-none">
                                    <div class="card-body border p-0 shadow-none">
                                        <div class="yyestate-overlay-wrapper">
                                            <img id="assetDefaultImg" src="https://www.assettiger.com/xp2/mat/content/images/217423540_i_256.jpg" alt="" class="img-fluid center-block asset_img">
                                            <div class="align-items-end flex-wrap justify-content-end p-3 yyestate-overlay">
                                                <a href="javascript:void(0);" class="bg-white p-2 rounded-1"><i class="las la-search"></i></a>
                                                <a href="javascript:void(0);" class="bg-white p-2 rounded-1"><i class="las la-trash-alt"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-7">
                                        <table class="table table-bordered yyestate-table-fs-normal">
                                            <tr>
                                                <td>Asset Tag ID</td>
                                                <td>AO001</td>
                                            </tr>
                                            <tr>
                                                <td>Purchase Date</td>
                                                <td>05/12/2023</td>
                                            </tr>
                                            <tr>
                                                <td>Cost</td>
                                                <td>&#8369; 35,0000.00</td>
                                            </tr>
                                            <tr>
                                                <td>Brand</td>
                                                <td>Lenovo</td>
                                            </tr>
                                            <tr>
                                                <td>Model</td>
                                                <td>ThinkPad</td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-5">
                                        <table class="table table-bordered yyestate-table-fs-normal">
                                            <tr>
                                                <td>Asset Tag ID</td>
                                                <td>AO001</td>
                                            </tr>
                                            <tr>
                                                <td>Purchase Date</td>
                                                <td>05/12/2023</td>
                                            </tr>
                                            <tr>
                                                <td>Cost</td>
                                                <td>&#8369; 35,0000.00</td>
                                            </tr>
                                            <tr>
                                                <td>Brand</td>
                                                <td>Lenovo</td>
                                            </tr>
                                            <tr>
                                                <td>Model</td>
                                                <td>ThinkPad</td>
                                            </tr>
                                            <tr>
                                                <td>Model</td>
                                                <td>ThinkPad</td>
                                            </tr>
                                            <tr>
                                                <td>Status</td>
                                                <td class="yyestate-table-checkout text-info">CheckOut</td>
                                            </tr>
                                        </table>


                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- TAB AREA -->
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">

                        <!--TABS -->
                        <ul class="justify-content-between nav nav-tabs nav-tabs-bottom nowrap w-100 yyestate-tabs" id="yyestate-tabs">
                            <li class="nav-item"><a class="nav-link" href="#detail-tab-content" id="btn_detail_tab_content" name="btn_detail_tab_content" data-bs-toggle="tab">Details</a></li>
                            <li class="nav-item"><a class="nav-link" href="#events-tab-content" id="btn_events_tab_content" name="btn_events_tab_content" data-bs-toggle="tab">Events</a></li>
                            <li class="nav-item"><a class="nav-link" href="#photos-tab-content" id="btn_photos_tab_content" name="btn_photos_tab_content" data-bs-toggle="tab">Photos</a></li>
                            <li class="nav-item"><a class="nav-link" href="#docs-tab-content" id="btn_docs_tab_content" name="btn_docs_tab_content" data-bs-toggle="tab">Docs.</a></li>
                            <li class="nav-item"><a class="nav-link" href="#depreciation-tab-content" id="btn_depreciation_tab_content" name="btn_depreciation_tab_content" data-bs-toggle="tab">Depreciation</a></li>
                            <li class="nav-item"><a class="nav-link" href="#warranty-tab-content" id="btn_warranty_tab_content" name="btn_warranty_tab_content" data-bs-toggle="tab">Warranty</a></li>
                            <li class="nav-item"><a class="nav-link" href="#linking-tab-content" id="btn_linking_tab_content" name="btn_linking_tab_content" data-bs-toggle="tab">Linking</a></li>
                            <li class="nav-item"><a class="nav-link" href="#maintenance-tab-content" id="btn_maintenance_tab_content" name="btn_maintenance_tab_content" data-bs-toggle="tab">Maint.</a></li>
                            <li class="nav-item"><a class="nav-link" href="#contracts-tab-content"  id="btn_contracts_tab_content" name="btn_contracts_tab_content" data-bs-toggle="tab">Contracts</a></li>
                            <li class="nav-item"><a class="nav-link" href="#insurance-tab-content" id="btn_insurance_tab_content" name="btn_insurance_tab_content" data-bs-toggle="tab">Insurances</a></li>
                            <li class="nav-item"><a class="nav-link" href="#reserve-tab-content" id="btn_reserve_tab_content" name="btn_reserve_tab_content" data-bs-toggle="tab">Legal Matters</a></li>
                            <li class="nav-item"><a class="nav-link" href="#audit-tab-content" id="btn_audit_tab_content" name="btn_audit_tab_content" data-bs-toggle="tab">Audit</a></li>
                            <li class="nav-item"><a class="nav-link active" href="#history-tab-content" id="btn_history_tab_content" name="btn_history_tab_content" data-bs-toggle="tab">History</a></li>
                        </ul>

                     

                        <!-- TAB CONTENT -->
                         <div class="tab-content">

                            <?php
                                require('../views/pages/detail-tabs/details_tab.php');
                                require('../views/pages/detail-tabs/events_tab.php');
                                require('../views/pages/detail-tabs/photos_tab.php');
                                require('../views/pages/detail-tabs/docs_tab.php');
                                require('../views/pages/detail-tabs/depreciation_tab.php');
                                require('../views/pages/detail-tabs/warranty_tab.php');
                                require('../views/pages/detail-tabs/linking_tab.php');
                                require('../views/pages/detail-tabs/maintenance_tab.php');
                                require('../views/pages/detail-tabs/contracts_tab.php');
                                require('../views/pages/detail-tabs/insurance_tab.php');
                                require('../views/pages/detail-tabs/reserve_tab.php');
                                require('../views/pages/detail-tabs/audit_tab.php');
                                require('../views/pages/detail-tabs/history_tab.php');
                            ?>


                        </div>

                    </div>
                </div>
            </div>

        </div>

                        
    </div>
    <!-- /Page Content -->
    <!-- MODALS -->
    <?php
        require_once('../views/pages/detail-modals/detail_modal.php');
        require_once('../views/pages/detail-modals/events_modal.php');
        require_once('../views/pages/detail-modals/depreciation_modal.php');
        require_once('../views/pages/detail-modals/docs_modal.php');
        require_once('../views/pages/detail-modals/maintenance_modal.php');
        require_once('../views/pages/detail-modals/contracts_modal.php');
        require_once('../views/pages/detail-modals/reserve_modal.php');
        require_once('../views/pages/detail-modals/insurance_modal.php');
        require_once('../views/pages/detail-modals/warranty_modal.php');
        require_once('../views/pages/detail-modals/photos_modal.php');
    ?>


</div>
<!-- /Page Wrapper -->
 



<?php require(APP_PATH . 'components/cdns.php') ?>
<script src="/yyestate/assets/js/yyestate_custom_daterange.js"></script>

<script>

    $(document).ready(function(){
        
        
        // DETAILS TAB
        $(document).on('click', '#btn_asset_details_funding', function(){
            $('#details-funding-modals').modal('show');
        });
        // EVENTS TAB
        $(document).on('click', '#btn_events_assigned_to', function(){
            $('#events-modals').modal('show');
        });

        // PHOTOS TAB
        $(document).on('click', 'button#btn_add_photos', function(){
            $('#photos-modals').modal('show');
        });

        $(document).on('click', 'button#btn_upload_image_file', function(){
            $('#photos-massupload-modals').modal('show');
        });

        $(document).on('click', 'button#btn-close-modal-massupload', function(){
            $('#photos-massupload-modals').modal('hide');
            $('#photos-modals').modal('show');
        })

        $(document).on('click', 'a#btn_tab_upload_photos', function(){
            $('button#btn_upload_image_file').removeClass('d-none');
        });

        $(document).on('click', 'a#btn_tab_stock_photos', function(){
            $('button#btn_upload_image_file').addClass('d-none');
        });

        // SINGLE UPLOAD SCRIPTS
        $(document).on('click', 'button#btn_cancel_single_image_upload', function(){
            $('div#image_upload_choices_section').removeClass('d-none');
            $('div#single_upload_section').addClass('d-none');
            $('h5#modaL-image-title').html('How would you like to upload ?');
            $('form#form_upload_single').trigger('reset');


        });

        $(document).on('click','button#btn_singlo_upload_image', function(){
            $('div#image_upload_choices_section').addClass('d-none');
            $('div#single_upload_section').removeClass('d-none');
            $('h5#modaL-image-title').html('Single Upload');

        });


        const imagePreviewSingleUpload = document.getElementById("single_image_preview");
        const btnSaveSingleImage = document.getElementById("btn_save_single_image_upload");
        const fileSingleImageInput = document.getElementById("single_file_input_image");

        // Allowed image types
        const allowedTypes = ["image/jpeg", "image/png", "image/gif"];

        // Preview when file is selected
        fileSingleImageInput.addEventListener("change", function () {
        const file = this.files[0];

        if (!file) return;

        // Validate file type
        if (!allowedTypes.includes(file.type)) {
            showErrorMessage("Only JPG, PNG and GIF images are allowed.");
            this.value = "";
            imagePreviewSingleUpload.src = "";
            return;
        }

        const reader = new FileReader();

            reader.onload = function (e) {
                imagePreviewSingleUpload.src = e.target.result;
                imagePreviewSingleUpload.style.display = "block";
            };

            reader.readAsDataURL(file);
        });

        // Save button
        btnSaveSingleImage.addEventListener("click", () => {
        if (fileSingleImageInput.files.length === 0) {
            showErrorMessage("No image selected. Please select an image to upload.");
            return;
        }

        // const formData = new FormData();
        // formData.append('single_file_input_image', fileSingleImageInput.files[0]);

        showSuccessMessage("Image uploaded successfully.");
        });

        // MASS UPLOAD SCRIPTS
        $(document).on('click', 'button#btn_cancel_mass_image_upload', function(){
            $('div#image_upload_choices_section').removeClass('d-none');
            $('div#mass_upload_section').addClass('d-none');
            $('h5#modaL-image-title').html('How would you like to upload ?');
            $('form#form_upload_mass').trigger('reset');


        });

        $(document).on('click','button#btn_mass_upload_image', function(){
            $('div#image_upload_choices_section').addClass('d-none');
            $('div#mass_upload_section').removeClass('d-none');

            $('h5#modaL-image-title').html('Mass Upload');
        });


        const dropZone     = document.getElementById('dropZone');
        const fileInput    = document.getElementById('fileInput');
        const btnBrowse    = document.getElementById('btnBrowse');
        const previewCont  = document.getElementById('previewContainer');
        const btnCancel    = document.getElementById('btn_cancel_mass_image_upload');
        const btnSave      = document.getElementById('btn_save_mass_image_upload');

        let filesArray = []; // store File objects for upload

        // ─── Open file dialog when clicking browse or drop zone ────────
        btnBrowse.addEventListener('click', () => fileInput.click());
        dropZone.addEventListener('click', (e) => {
        if (e.target.tagName !== 'BUTTON' && e.target.tagName !== 'INPUT') {
            fileInput.click();
        }
        });

        // ─── File input change ─────────────────────────────────────────
        fileInput.addEventListener('change', handleFiles);

        // ─── Drag & Drop events ────────────────────────────────────────
        dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
        });

        dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
        });

        dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        handleFiles(e.dataTransfer.files);
        });

        // ─── Handle selected / dropped files ───────────────────────────
        function handleFiles(source) {
            const newFiles = source instanceof FileList ? Array.from(source) : source;

            newFiles.forEach(file => {
                if (!file.type.startsWith('image/')) return; // only images

                // Avoid duplicates (optional)
                if (filesArray.some(f => f.name === file.name && f.size === file.size)) return;

                filesArray.push(file);

                const reader = new FileReader();
                reader.onload = (ev) => {
                const div = document.createElement('div');
                div.className = 'preview-item';
                div.innerHTML = `
                    <img src="${ev.target.result}" alt="preview">
                    <button type="button" class="btn btn-danger btn-remove rounded-circle">×</button>
                `;
                previewCont.appendChild(div);

                // Remove button
                div.querySelector('.btn-remove').onclick = () => {
                    const index = filesArray.indexOf(file);
                    if (index > -1) filesArray.splice(index, 1);
                    div.remove();
                };
                };
                reader.readAsDataURL(file);
            });
        }

        // ─── Cancel ────────────────────────────────────────────────────
        btnCancel.addEventListener('click', () => {
            filesArray = [];
            previewCont.innerHTML = '';
            fileInput.value = '';
            // You can also close modal / reset form here
        });

        // ─── Save / Submit ─────────────────────────────────────────────
        btnSave.addEventListener('click', () => {
            if (filesArray.length === 0) {
                showErrorMessage('No images selected.');
                return;
            }

            // Example: prepare FormData (you can send via fetch / axios)
            const formData = new FormData();
            filesArray.forEach((file, i) => {
                formData.append('images[]', file);
            });

            // Here you would normally do:
            // fetch('/your-upload-endpoint', { method: 'POST', body: formData })
            //   .then(...).catch(...)

            console.log('Uploading', filesArray.length, 'images');
            showSuccessMessage(`Ready to upload ${filesArray.length} image(s)`);

            // Optional: clear after "save"
            // filesArray = [];
            // previewCont.innerHTML = '';
        });

        // DOCUMENT SCRIPTS        
        let $docsTable = $('table#asset_docs_datatable').DataTable();


        $(document).on('click', 'button#btn_add_document', function(){
            $('div#documents-modals').modal('show');
        });

        // LINE CHART
        const dataLineCharts = document.getElementById('costChart');

        new Chart(dataLineCharts, {
        type: 'line',
        data: {
            labels: ['COST', 'FY 2023', 'FY 2024', 'FY 2025', 'FY 2026'],
            datasets: [{
            data: [5000, 6200, 7800, 9500, 10000],
            borderColor: '#ff9900',
            backgroundColor: 'rgba(30,120,255,0.06)',
            borderWidth: 4,
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#ff9900',
            pointBorderColor: '#ff9900',
            pointRadius: 7,
            pointHoverRadius: 9
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
            legend: { display: false }
            },
            scales: {
            y: {
                min: 0,
                max: 12000,
                ticks: {
                stepSize: 2000
                },
                grid: {
                color: '#eaeaea'
                }
            },
            x: {
                grid: {
                display: false
                }
            }
            }
        }
        });

        // DEPRECIATION SCRIPTS
        $(document).on('click', 'button#btn_manage_depreciation', function(){
            $('div#depreciation-modals').modal('show');
        });
        

        // WARRANTY SCRIPTS
        $(document).on('click', 'button#btn_add_warranty', function(){
            $('div#warranty-modals').modal('show');
        });

        let $warrantyTable = $('table#warranty_datatable').DataTable();


        // ASSET LINKING SCRIPTS
        let $linkingTable = $('table#linking_datatable').DataTable();

        // MAINTENANCE SCRIPTS
        $(document).on('click', 'button#btn_add_maintenance', function(){
            $('div#maintenance-modals').modal('show');
        });
        let $maitenanceTable = $('table#maintenance_datatable').DataTable();

        // CONTRACTS AND SOFTWARE LICENCES SCRIPTS
        $(document).on('click', 'button#btn_add_contracts', function(){
            $('div#contracts-modals').modal('show');
        });
        let $contractsTable = $('table#contracts_datatable').DataTable();

        // INSURANCE SCRIPTS
        $(document).on('click', 'button#btn_add_insurance', function(){
            $('div#insurance-modals').modal('show');
        });
        let $insuranceTable = $('table#insurance_datatable').DataTable();

        // RESERVE SCRIPTS
        const calendarEl = document.getElementById("yyestate-fcalendar");

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: "dayGridMonth",
            initialDate: "2026-02-01",   // force February 2026
            firstDay: 0,                // Sunday
            height: "auto",

            headerToolbar:{
                left: "title",
                center: "",
                right: "dayGridMonth,timeGridWeek,timeGridDay,listMonth addReservation prev,next"
            },

            customButtons:{
                addReservation:{
                    click(){
                        $('div#reserve-modals').modal('show');
                    }
                }
            },

            views:{
                dayGridMonth:{ buttonText:"month" },
                timeGridWeek:{ buttonText:"week" },
                timeGridDay:{ buttonText:"day" },
                listMonth:{ buttonText:"list" }
            },

            events:[
                // sample reservations (optional)
                {
                    title:"Booked",
                    start:"2026-02-07"
                },
                {
                    title:"Reserved",
                    start:"2026-02-14"
                }
            ]
        });

        calendar.render();
        // add bootstrap-like classes to Add Reservation button
        const btn = document.querySelector('.fc-addReservation-button');
        btn.classList.add('btn','btn-sm','yyestate-hover','border');
        btn.innerHTML = '<i class="la la-plus"></i>Add Reservation';


        // AUDIT SCRIPTS
        // $(document).on('click', 'button#btn_add_audit', function(){
        //     $('div#audit-modals').modal('show');
        // });
        let $auditTable = $('table#audit_datatable').DataTable();


        // HISTORY SCRIPTS
        // $(document).on('click', 'button#btn_add_history', function(){
        //     $('div#history-modals').modal('show');
        // });
        let $historyTable = $('table#history_datatable').DataTable();
                

        dynamicModalClosed('btn-close-modal');
        dynamicModalClosed('btn_cancel_upload_image');
        dynamicModalClosed('btn-close-modal-docs');

    });

    

    

</script>