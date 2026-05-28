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
                        <i class="yyestate-text-primary lab la-accessible-icon"></i>   
                        <span>Web Accessibility</span></h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">

                        <div class="row pb-5">
                            <div>
                                <p>
                                    AssetTiger is committed to providing an online environment that is accessible to everyone,
                                    including individuals with disabilities. Our goal is to permit our customers to successfully gather information and transact business
                                    through our website. Whether you are using assistive technologies like a screen reader, a magnifier, voice recognition software, or captions
                                    for videos, our goal is to make your use of AssetTiger a successful and enjoyable experience.
                                </p>
                                <ol>
                                    <li>
                                        <span class="text_bold">Reporting Accessibility Issues</span>
                                        <ol>
                                            <p>
                                                If you cannot access content or use features on any AssetTiger due to a disability, please
                                                <a href="/reportaccessibilityissue" rel="noopener">contact us</a>.  We will work with you to provide the information, item, or transaction
                                                you seek through a communication method that is accessible for you consistent with applicable law (for example, through telephone support).

                                            </p>
                                            <p>
                                                To help us address your concern most effectively, please see “<a href="https://www.w3.org/WAI/users/inaccessible" target="_blank">Contacting Organizations about Inaccessible Websites</a>” for tips on the information we need to make improvements.
                                            </p>
                                        </ol>
                                    </li>
                                    <li>
                                        <span class="text_bold">Online Accessibility Policy</span>
                                        <ol>
                                            <p>
                                                AssetTiger goal is to make our websites and online communications accessible to everyone, including individuals with disabilities.
                                                For more details, please refer to our <a href="/accessibilitypolicy" rel="noopener">Online Accessibility Policy</a>.
                                            </p>
                                        </ol>
                                    </li>
                                </ol>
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
    const help_support_menu = document.getElementById('help_support_menu');
    help_support_menu.querySelector('a').classList.add( 'active-subdrop');

    const accessibility_menu = document.getElementById('accessibility_menu');
    accessibility_menu.classList.add('active');
    
    var $table = $('table#asset_docs_datatable').dataTable();





</script>