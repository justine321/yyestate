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
                        <i class="yyestate-text-primary la la-clock-o"></i>   
                        <span>Change Log</span></h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">

                        <div class="row p-3">
                              <!-- Item 1 -->

                                <div class="accordion p-0" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                                        <span class="acc-icon">
                                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                                        </span>
                                        January 15, 2026
                                    </button>
                                    </h2>
                                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                                <div class="inner_mainTitle">New Feature</div>
                                                <div class="text_indent">
                                                    <div class="form-title text-dark">Low &amp; Overflow Inventory Alerts with Email Notifications</div>
                                                    <p>
                                                        We’ve introduced a new feature that helps you stay on top of your inventory with smarter alerts and email notifications.
                                                        <br>
                                                        Here’s what’s included:
                                                    </p>
                                                    <div class="text_indent">
                                                        <ul>
                                                            <li><strong>Low Stock Alerts</strong> – Get notified when inventory levels fall below your defined threshold.</li>
                                                            <li><strong>Overflow Alerts</strong> – Receive alerts when stock exceeds the maximum limit you set.</li>
                                                            <li><strong>Email Notifications</strong> – Automatic emails are sent to the configured recipients whenever these alerts are triggered.</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="inner_mainTitle">Areas affected:</div>
                                                <ol>
                                                    <li>
                                                        <p style="margin-left:0;"><strong>Side Bar:</strong></p>
                                                        <ul>
                                                            <li>
                                                                <p style="margin-left:0;"><strong>Alerts:</strong></p>
                                                                <p>Users can see the low and overflow stock counts, and by clicking on these counts, they can view the list of the inventory items that fall under low or overflow stock.</p>
                                                                <p style="margin-left:0;">Low Stock, Link: <a target="_blank" rel="noopener" href="/inventory?alert=Low" title="Low Stock Alert">https://www.assettiger.com/inventory?alert=Low</a></p>
                                                                <p style="margin-left:0;">Overflow Stock, Link: <a target="_blank" rel="noopener" href="/inventory?alert=Overflow" title="Overflow Stock Alert">https://www.assettiger.com/inventory?alert=Overflow</a></p>
                                                            </li>
                                                            <li><p style="margin-left:0;"><strong>Setup Alerts:</strong></p>
                                                                <p>Now you can enable or disable low and overflow stock alerts for inventory items, and also configure recipients to be notified whenever these alerts are triggered.</p>
                                                                <p>Link: <a target="_blank" rel="noopener" href="/alerts/v2" title="Setup Alert">https://www.assettiger.com/alerts/v2</a></p>
                                                            </li>                                    
                                                        </ul>                              
                                                    </li>
                                                    <li>
                                                        <p style="margin-left:0;"><strong>List of Inventory:</strong></p>
                                                        <ul>
                                                            <li>
                                                                <p style="margin-left:0;">Users can filter inventory items by low stock, overflow stock, and ideal stock using the search criteria.</p>
                                                            
                                                                <p>Link: <a target="_blank" rel="noopener" href="/inventory" title="Inventory List">https://www.assettiger.com/inventory</a></p>
                                                            </li>
                                                            <li>
                                                                <p style="margin-left:0;">Users can see low and overflow stock alerts on the detail page, displayed alongside the minimum and maximum quantity fields, as well as in email notifications and print options.</p>
                                                            </li>
                                                        </ul>
                                                    </li><li>
                                                        <p style="margin-left:0;"><strong>Add/Edit Inventory Item:</strong></p>
                                                        <ul>
                                                            <li>
                                                                <p style="margin-left:0;">Users can set up minimum and maximum quantity alerts value and also enable or disable these alerts for inventory item.</p>
                                                                <p>Link: <a target="_blank" rel="noopener" href="/inventory/add" title="Add/Edit Inventory Item">https://www.assettiger.com/inventory/add</a></p>
                                                            </li>
                                                        </ul>
                                                    </li><li>
                                                        <p style="margin-left:0;"><strong>Inventory Items and Transactions reports:</strong></p>
                                                        <ul>
                                                            <li>
                                                                <p style="margin-left:0;">Users can see low and overflow stock alerts all inventory and transactions reports alongside the minimum and maximum quantity fields.</p>
                                                            
                                                            </li>
                                                        </ul>                           
                                                </li></ol>  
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

    const changelog_menu = document.getElementById('changelog_menu');
    changelog_menu.classList.add('active');
    
    var $table = $('table#asset_docs_datatable').dataTable();





</script>