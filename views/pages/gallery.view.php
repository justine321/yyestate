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
                        <i class="yyestate-text-primary la la-image"></i>   
                        <span>Image Galery</span></h5>
                    </div>
                </div>




            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">

                            <div class="row" >
                                <div class="col-md-12">
                                    <!-- <div class="card ">
                                        <div class="card-body"> -->
                                            <ul class="nav nav-tabs nav-tabs-top">
                                                <li class="nav-item"><a class="nav-link active" id="btn_tab_upload_photos" name="btn_tab_upload_photos" href="#upload_images_tab_content" data-bs-toggle="tab">Your Uploads</a></li>
                                                <li class="nav-item"><a class="nav-link" id="btn_tab_stock_photos" name="btn_tab_stock_photos" href="#stock_images_tab_content" data-bs-toggle="tab">Stock Images</a></li>
                                            </ul>
                                            <!-- NAV TAB -->
                                            <div class="tab-content">
                                                <div class="image-nav">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <form action="" id="form-search-photos">
                                                                <div class="input-group mb-3">
                                                                    <input type="text" class="form-control form-control-sm rounded-start" id="search_photos" name="search_photos">
                                                                    <span class="input-group-text"><i class="la la-search"></i></span>
                                                                </div>
                                                            </form>

                                                        </div>
                                                        <div class="col-md-9">

                                                            <div class="align-items-center d-flex justify-content-between">

                                                                <div>

                                                                    <ul class="mix-filter nav nav-pills mb-3 mb-sm-0" id="upload_filter_tab">
                                                                        <li class="filter nav-item" data-filter="showAll" onclick="javascript: if (!$(this).hasClass('active')) { refreshImages('showAll', false); }"> <a data-bs-toggle="tab" href="javascript:void(0)" class="nav-link yyestate-navlink yyestate-navlink-sm">All</a> </li>
                                                                        <li class="filter nav-item" data-filter="assigned" onclick="javascript: if (!$(this).hasClass('active')) { refreshImages('assigned', false); }"> <a data-bs-toggle="tab" href="javascript:void(0)" class="nav-link yyestate-navlink yyestate-navlink-sm">Assigned</a> </li>
                                                                        <li class="filter nav-item active" data-filter="unassigned" onclick="javascript: if (!$(this).hasClass('active')) {refreshImages('unassigned', false); }"> <a data-bs-toggle="tab" href="javascript:void(0)" class="nav-link yyestate-navlink yyestate-navlink-sm active">Unassigned</a> </li>
                                                                    </ul>


                                                                </div>

                                                                <div class="justify-content-end">
                                                                    <button class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto" id="btn_upload_image_file" name="btn_upload_image_file"> <i class="la la-upload"></i> Upload </button>
                                                                </div>

                                                            </div>


                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-0 pt-1 tab-content yyestate-list-tab-content">
                                                <!-- UPLOAD IMAGES CONTENT -->
                                                <div class="tab-pane show active" id="upload_images_tab_content">
                                                    <div class="align-items-center d-flex hide-scroll justify-content-center p-3 yyestate-modal-max-height" id="upload_image_content">

                                                            <p class="text-muted">No Images Uploaded</p>
                                                    </div>
                                                </div>
                                                <!-- STOCK IMAGES CONTENT -->
                                                <div class="tab-pane" id="stock_images_tab_content">
                                                    <div class="row">
                                                        <!-- Sidebar / List group -->
                                                        <div class="col-md-3 yyestate-p-r-0">
                                                            <div class="list-group rounded-0 " id="list-tab" role="tablist">
                                                                <a class="list-group-item list-group-item-action active" 
                                                                id="list-computer-list"
                                                                data-bs-toggle="list" 
                                                                href="#list-computer" 
                                                                role="tab" 
                                                                aria-controls="computer">
                                                                Computer Equipment
                                                                </a>
                                                                
                                                                <a class="list-group-item list-group-item-action" 
                                                                id="list-construction-list"
                                                                data-bs-toggle="list" 
                                                                href="#list-construction" 
                                                                role="tab" 
                                                                aria-controls="construction">
                                                                Construction & Tools
                                                                </a>
                                                                
                                                                <a class="list-group-item list-group-item-action" 
                                                                id="list-home-garden-list"
                                                                data-bs-toggle="list" 
                                                                href="#list-home-garden" 
                                                                role="tab" 
                                                                aria-controls="home-garden">
                                                                Home & Garden
                                                                </a>
                                                                
                                                                <a class="list-group-item list-group-item-action" 
                                                                id="list-office-list"
                                                                data-bs-toggle="list" 
                                                                href="#list-office" 
                                                                role="tab" 
                                                                aria-controls="office">
                                                                Office Equipment
                                                                </a>
                                                            </div>
                                                        </div>

                                                        <!-- Tab content -->
                                                        <div class="col-md-9 yyestate-p-l-0">
                                                            <div class="pt-0 tab-content  hide-scroll yyestate-list-tab-content" id="list-tabContent">
                                                            
                                                                <!-- Computer Equipment -->
                                                                <div class="active fade p-4 show tab-pane yyestate-modal-max-height" 
                                                                    id="list-computer" 
                                                                    role="tabpanel" 
                                                                    aria-labelledby="list-computer-list">
                                                                
                                                                    <div class="row row-cols-3 row-cols-sm-4 row-cols-md-5 row-cols-lg-6 row-cols-xl-7 g-2">
                                                                        <div class="col grid-item">
                                                                            <img src="https://www.assettiger.com/xp2/mat/content/images/356501300_256.jpg" 
                                                                            class="img-thumbnail w-100" 
                                                                            alt="Laptop">
                                                                        </div>
                                                                                                                                          <div class="col grid-item">
                                                                            <img src="https://www.assettiger.com/xp2/mat/content/images/356501300_256.jpg" 
                                                                            class="img-thumbnail w-100" 
                                                                            alt="Laptop">
                                                                        </div>
                                                                                                                                          <div class="col grid-item">
                                                                            <img src="https://www.assettiger.com/xp2/mat/content/images/356501300_256.jpg" 
                                                                            class="img-thumbnail w-100" 
                                                                            alt="Laptop">
                                                                        </div>
                                                                                                                                          <div class="col grid-item">
                                                                            <img src="https://www.assettiger.com/xp2/mat/content/images/356501300_256.jpg" 
                                                                            class="img-thumbnail w-100" 
                                                                            alt="Laptop">
                                                                        </div>
                                                                                                                                          <div class="col grid-item">
                                                                            <img src="https://www.assettiger.com/xp2/mat/content/images/356501300_256.jpg" 
                                                                            class="img-thumbnail w-100" 
                                                                            alt="Laptop">
                                                                        </div>
                                                                                                                                          <div class="col grid-item">
                                                                            <img src="https://www.assettiger.com/xp2/mat/content/images/356501300_256.jpg" 
                                                                            class="img-thumbnail w-100" 
                                                                            alt="Laptop">
                                                                        </div>
    
                                                                    </div>
                                                                    
                                                                </div>

                                                                <!-- Construction & Tools -->
                                                                <div class="fade p-4  tab-pane yyestate-modal-max-height"  
                                                                    id="list-construction" 
                                                                    role="tabpanel" 
                                                                    aria-labelledby="list-construction-list ">
                                                                <h4>Construction & Tools</h4>
                                                                <p>Grid / items for Construction category go here...</p>
                                                                </div>

                                                                <!-- Home & Garden -->
                                                                <div class="fade p-4  tab-pane yyestate-modal-max-height"  
                                                                    id="list-home-garden" 
                                                                    role="tabpanel" 
                                                                    aria-labelledby="list-home-garden-list">
                                                                <h4>Home & Garden</h4>
                                                                <p>Items for Home & Garden...</p>
                                                                </div>

                                                                <!-- Office Equipment -->
                                                                <div class="fade p-4  tab-pane yyestate-modal-max-height" 
                                                                    id="list-office" 
                                                                    role="tabpanel" 
                                                                    aria-labelledby="list-office-list">
                                                                <h4>Office Equipment</h4>
                                                                <p>Items for Office category...</p>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <!-- </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>

                    </div>
                </div>
            </div>
        </div>

                        
    </div>
    <!-- /Page Content -->

    <?php

    require('../views/pages/detail-modals/photos_modal.php')
    ?>




</div>
<!-- /Page Wrapper -->
 


<?php require(APP_PATH . 'components/cdns.php') ?>

<script>
    const tools_menu = document.getElementById('tools_menu');
    tools_menu.querySelector('a').classList.add( 'active-subdrop');

    const image_menu = document.getElementById('image_menu');
    image_menu.classList.add('active');
    
    var $table = $('table#asset_docs_datatable').dataTable();


     $(document).on('click', 'button#btn_add_photos', function(){
            $('#photos-modals').modal('show');
        });

        $(document).on('click', 'button#btn_upload_image_file', function(){
            $('#photos-massupload-modals').modal('show');
        });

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


</script>