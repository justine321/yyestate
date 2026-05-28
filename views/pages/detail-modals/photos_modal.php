    <!-- MODALS ASSET DETAILS -->
    <div class="modal fade" id="photos-modals" data-bs-keyboard="false" data-bs-backdrop="static"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="modal-title-items">Select Image</h5>
                    <button type="button" class="btn-close close" id="btn-close-modal-item" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class="border-0 card mb-0">
                    <div class="border-0 card-body p-0">
                        <div class="modal-body p-0">
                            <div class="row" >
                                <div class="col-md-12">
                                    <div class="card ">
                                        <div class="card-body">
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
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="photos-massupload-modals" data-bs-keyboard="false" data-bs-backdrop="static"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="modaL-image-title">How would you like to upload ?</h5>
                    <button type="button" class="btn-close close" id="btn-close-modal-massupload" data-bs-dismiss="modal" aria-label="Close"
                        >
                    </button>
                </div>

                <div class=" card ">
                    <div class=" card-body ">
                            <div class="row text-center" id="image_upload_choices_section">

                                <div class="col-md-12">
                                    <button type="button" class="btn yyestate-text-white yyestate-bg-primary mb-2" id="btn_singlo_upload_image"><i class="las la-file-image"></i> Single Upload</button>
                                    <p class="text">
                                        Upload one photo at a time with photo editing features like rotation and cropping.
                                    </p>

                                </div>
                                <hr>
                                <div class="col-md-12">
                                    <button type="button" class="btn yyestate-text-white yyestate-bg-primary mb-2" id="btn_mass_upload_image"><i class="las la-image"></i>  Mass Upload</button>

                                    <p class="text">
                                        Select and upload multiple photos at a time. Edit photos later in 'Your Uploads' section.
                                    </p>
                                </div>
                            </div>

                            <!-- SINGLE UPLOAD SECTION -->
                            <div class="row d-none"  id="single_upload_section">
                                <form action="" id="form_upload_single">
                                    <div class="form-section">
                                        <div class="form-group text-center">
                                            <label class="upload-avatar">
                                                <input type="file" id="single_file_input_image" name="single_file_input_image">

                                                <!-- Image preview -->
                                                <img class="preview" id="single_image_preview" />

                                                <!-- Upload indicator -->
                                                <div class="overlay">
                                                    <img id="preview" src="https://cdn-icons-png.flaticon.com/512/685/685686.png" alt="Upload">
                                                    <span>Upload Photo</span>
                                                </div>
                                            </label>
                                            <span class="d-block">Only (JPG, GIF, PNG) are allowed</span>
                                        </div>
                                        <div class="form-group mb-0 float-end">
                                            <button class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_single_image_upload">Cancel</button>
                                            <button class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto" type="button" id="btn_save_single_image_upload">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- MASS UPLOAD SECTION -->
                            <div class="row d-none"  id="mass_upload_section">
                                <form action="" id="form_upload_mass">
                                    <div class="form-section">
                                        <div class="form-group">
                                            <p class="text">Upload up to 100 photos at a time.</p>
                                        </div>
                                        <div class="form-group text-center" id="file_upload_mass_wrapper"> 
                                            <div class="form-group text-center mb-0" id="file_upload_mass_wrapper">

                                            <!-- Drag & Drop Area -->
                                            <div class="drop-zone d-flex align-items-center justify-content-center flex-column p-4 mb-3" 
                                                id="dropZone">
                                            <i class="bi bi-cloud-arrow-up fs-1 text-muted mb-2"></i>
                                            <p class="mb-1 fw-medium">Drag & drop images here</p>
                                            <p class="mb-3 small text-muted">or</p>
                                            <button type="button" class="btn btn-outline-primary btn-sm" id="btnBrowse">
                                                Browse Files
                                            </button>
                                            <input type="file" 
                                                    id="fileInput" 
                                                    class="hidden-input" 
                                                    accept="image/*" 
                                                    multiple>
                                            </div>

                                            <!-- Preview Thumbnails -->
                                            <div class="preview-container mb-2" id="previewContainer"></div>
                                            
                                        </div>
                                        <div class="form-group mb-0 float-end">
                                            <button class="btn btn-sm yyestate-hover border" type="button" id="btn_cancel_mass_image_upload">Cancel</button>
                                            <button class="btn btn-sm yyestate-text-white yyestate-bg-primary w-auto" type="button" id="btn_save_mass_image_upload">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- /MODAL -->