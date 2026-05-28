<?php
$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$path = parse_url($actual_link, PHP_URL_PATH);

?>


<!-- Sidebar -->
<div class="sidebar yyestate-sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu yyestate-sidebar-menu">
            <div>  
                <ul>
                    <li class="submenu">
                        <a id="sidebar_toggle_btn" class="p-3" href="javascript:void(0);"> <i class="las la-bars"></i> <span class="yyestate-toggle-title fw-bold">YY Estate</span> <span class="d-none menu-arrow yyestate-menu-arrow"></span> </a>
                    </li>
                </ul>
            </div>
            <ul>
                <li id="profile_menu" class="submenu">
                    <a href="javascript:void(0);"><i class="la la-user-circle"></i> <span> Juan Dela Cruz</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a  id="myprofile" href="../pages/profile.php"><i class="la la-user"></i> My Profile</a></li>
                        <li><a id="change-pass" href="../pages/changepassword.php"><i class="la la-key"></i> Change Password</a></li>
                        <li><a href="javascript:void(0)"><i class="las la-sign-out-alt"></i> Log out</a></li>
                    </ul>
                </li>
                <li id="dashboard_menu">
                    <a href="../dashboard/"><i class="las la-home"></i> <span> Dashboard</span></a>
                </li>
                <li id="alerts_menu" class="submenu">
                    <a href="javascript:void(0);"><i class="la la-flag"></i> <span> Alerts <span class="badge rounded-pill bg-danger">8</span> </span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a href="../reports/checkoutbypastdue.php"> <img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Assets Past Due  <span class="badge rounded-pill bg-danger">1</span></a></li>
                        <li><a id="contractsdue_menu" href="../pages/contractsdue.php"> <img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Contract Expiring <span class="badge rounded-pill bg-danger">1</span></a></li>
                        <li><a id="fundsexpiring_menu" href="../pages/fundexpiring.php"> <img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Funds Expiring <span class="badge rounded-pill bg-danger">1</span></a></li>
                        <li><a id="insurancedue_menu" href="../pages/insurancedue.php"> <img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Insurance Expiring <span class="badge rounded-pill bg-danger">1</span></a></li>
                        <li><a href="../reports/leased.php"> <img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Leases Expiring <span class="badge rounded-pill bg-danger">1</span></a></li>
                        <li><a id="maintenancedue_menu" href="../pages/maintenancedue.php"> <img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Maintenance Due <span class="badge rounded-pill bg-danger">1</span></a></li>
                        <li><a id="maintenanceoverdue_menu" href="../pages/maintenanceoverdue.php"> <img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Maintenance Overdue <span class="badge rounded-pill bg-danger">1</span></a></li>
                        <li><a id="warantiesexpiring_menu" href="../pages/warantiesexpiring.php"> <img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Waranties Expiring <span class="badge rounded-pill bg-danger">1</span></a></li>

                        <li class="submenu">
                            <a href="#"><span> Calls</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a href="javascript:void(0)">Voice Call</a></li>
                                <li><a href="javascript:void(0)">Video Call</a></li>
                                <li><a href="javascript:void(0)">Outgoing Call</a></li>
                                <li><a href="javascript:void(0)">Incoming Call</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li id="assets_menu" class="submenu">
                    <a href="javascript:void(0);"><i class="la la-puzzle-piece"></i> <span> Assets</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a id="list_assets_menu" href="../pages/assets.php"><i class="la la-list"></i> <span>List of Assets</span></a></li>
                        <li><a id="asset_menu" href="../pages/add_asset.php"><i class="la la-plus-circle"></i> <span>Add an Assets</span></a></li>
                        <li><a id="checkout_menu" href="../pages/checkout.php"><i class="la la-user-check"></i> <span>Check Out</span></a></li>
                        <li><a id="checkin_menu" href="../pages/checkin.php"><i class="la la-user-times"></i> <span>Check In</span></a></li>
                        <li><a id="lease_menu" href="../pages/lease.php"><i class="la la-send-o"></i> <span>Lease</span></a></li>
                        <li><a id="lease_return_menu" href="../pages/lease_return.php"><i class="la la-send-o"></i> <span>Lease Return</span></a></li>
                        <li><a id="dispose_menu" href="../pages/dispose.php"><i class="la la-recycle"></i> <span>Dispose</span></a></li>
                        <li><a id="maintenance_menu" href="../pages/maintenance.php"><i class="la la-cogs"></i> <span>Maintenance</span></a></li>
                        <li><a id="move_menu" href="../pages/move.php"><i class="la la-arrows"></i> <span>Move</span></a></li>
                        <li><a id="legal_matters_menu" href="../pages/legal_matters.php"><i class="la la-calendar"></i> <span>Legal Matters</span></a></li>
                    </ul>
                </li>

                <li id="list_menu" class="submenu">
                    <a href="javascript:void(0);"><i class="la la-list"></i> <span> List</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a id="list_assets_menu" href="../pages/assets.php"><span>List of Assets</span></a></li>
                        <li><a id="list_maintenances_menu" href="../pages/maintenances.php"><span>List of Maintenances</span></a></li>
                        <li><a id="list_warranties_menu" href="../pages/warranties.php"><span>List of Waranties</span></a></li>
                        <li><a id="list_contracts_menu" href="../pages/contracts.php"><span>List of Contracts</span></a></li>
                    </ul>
                </li>


                
                <li id="report_menu" class="submenu">
                    <a href="javascript:void(0);"><i class="la la-file-invoice"></i> <span> Reports</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a id="automated_report_menu" href="../reports/automatedreportlist.php"><span>Automated Reports</span></a></li>
                        <li class="submenu">
                            <a href="#" id="customer_report_arrow"><span> Customer Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="customer_report_menu" href="../reports/custom-assets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> New Reports</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id="asset_report_arrow"><span> Asset Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="asset_report_menu" href="../reports/assetbyassettag.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Asset Tag</a></li>
                                <li><a id="tag_with_pictures_menu" href="../reports/assetsbytagwithpictures.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Tag with Pictures </a></li>
                                <li><a id="asset_by_category_menu" href="../reports/assetbycategory.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Category</a></li>
                                <li><a id="asset_by_location_menu" href="../reports/assetbysitelocation.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Site/Location</a></li>
                                <li><a id="asset_by_department_menu" href="../reports/assetbydepartment.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Department</a></li>
                                <li><a id="asset_by_work_info_menu" href="../reports/assetbywarrantyinfo.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Work Info.</a></li>
                                <li><a id="asset_by_linked_assets_menu" href="../reports/assetbylink.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Linked Assets</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id="audit_report_arrow"><span> Audit Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="audit_report_menu" href="../reports/auditbyassettag.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Asset Tag</a></li>
                                <li><a id="auditbydate_report_menu" href="../reports/auditbydate.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Audit Date</a></li>
                                <li><a id="auditbysitelocation_report_menu" href="../reports/auditbysitelocation.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by SIte/Location</a></li>
                                <li><a id="non_audited_assets_report_menu" href="../reports/nonauditedassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Non Audited Assets</a></li>
                                <li><a id="auditbydiscrepancy_report_menu" href="../reports/auditbydiscrepancy.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Location Discrepancy</a></li>
                                <li><a id="auditbyfunding_report_menu" href="../reports/auditbyfund.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Funding</a></li>
                                <li><a id="non_audited_funding_report_menu" href="../reports/nonauditedfunds.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Non Audited Funding</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id="check_out_report_arrow"><span> Check-Out Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="byperson_report_menu" href="../reports/checkoutbyperson.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Person/Employee</a></li>
                                <li><a id="byassettag_report_menu" href="../reports/checkoutbyassettag.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Asset Tag</a></li>
                                <li><a id="byduedate_report_menu" href="../reports/checkoutbyduedate.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Due Date</a></li>
                                <li><a id="bypastduedate_report_menu" href="../reports/checkoutbypastdue.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Past Due</a></li>
                                <li><a id="bysitelocation_report_menu" href="../reports/checkoutbysitelocation.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Site/Location</a></li>
                                <li><a id="bytimeframe_report_menu" href="../reports/checkoutbyperiod.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> in a Time Frame</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id="contract_report_arrow"><span> Contract Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="contract_report_menu" href="../reports/contractreport.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Contract</a></li>
                                <li><a id="contractbyassettag_report_menu" href="../reports/contractbyassettag.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Asset Tag</a></li>
                                <li><a id="contractbysoftware_report_menu" href="../reports/contractbysoftware.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Software License</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id="depreciation_report_arrow"><span> Depreciation Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="depreciation_report_menu" href="../reports/deprbycategory.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Category</a></li>
                                <li><a id="depreciationbydepartment_report_menu" href="../reports/deprbydepartment.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Department</a></li>
                                <li><a id="depreciationbydisposed_report_menu" href="../reports/deprbydisposed.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> For Disposed Asset</a></li>
                                <li><a id="depreciationbyyear_report_menu" href="../reports/deprbyyear.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Yearly Report</a></li>
                                <li><a id="depreciationbyquarter_report_menu" href="../reports/deprbyquarterly.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Quarterly Report</a></li>
                                <li><a id="depreciationbymonth_report_menu" href="../reports/deprbymonthly.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Monthly Report</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id="insurance_report_arrow"><span> Insurance Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="insurance_report_menu" href="../reports/insurancereport.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Insurance</a></li>
                                <li><a id="insurancebyassettag_report_menu" href="../reports/insurancebyassettag.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Asset Tag</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id="funding_report_arrow"><span> Funding Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="funding_report_menu" href="../reports/fundreport.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Funding Report</a></li>
                                <li><a id="fundingbyasset_report_menu" href="../reports/fundbyassettag.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Associated with Asset</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id="leased_report_arrow"><span> Leased Asset Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="leasedbycustomer_report_menu" href="../reports/leasedbycustomer.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Customer</a></li>
                                <li><a id="leasedbyassettag_report_menu" href="../reports/leasedbyassettag.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Asset Tag</a></li>
                                <li><a id="leasedbyduedate_report_menu" href="../reports/leasedbyduedate.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Due Date</a></li>
                                <li><a id="leasedbypastdue_report_menu" href="../reports/leasedbypastdue.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Past Due</a></li>
                                <li><a id="leasedbytimeframe_report_menu" href="../reports/leasedbyperiod.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> in a Time Frame</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id="maintenance_report_arrow"><span> Maintenance Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="maintenancebyassettag_report_menu" href="../reports/maintenancebyassettag.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Asset Tag</a></li>
                                <li><a id="maintenancebyassigned_report_menu" href="../reports/maintenancebyperson.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Assigned Person</a></li>
                                <li><a id="maintenancebyhistory_report_menu" href="../reports/maintenancehistorybyasset.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> History by Asset Tag</a></li>
                                <li><a id="maintenancehistorybydate_report_menu" href="../reports/maintenancehistorybydate.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> History by Date</a></li>
                                <li><a id="maintenancebypastdue_report_menu" href="../pages/maintenances.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Past Due</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id="reserve_report_arrow"><span> Reservation Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="reservebyassettag_report_menu" href="../reports/reservebyassettag.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> by Asset Tag</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#"  id="status_report_arrow"><span> Status Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a  id="status_report_menu" href="../reports/repair.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Status Under Repair</a></li>
                                <li><a id="broken_report_menu" href="../reports/broken.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Broken Assets</a></li>
                                <li><a id="disposed_report_menu" href="../reports/disposed.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Disposed Assets</a></li>
                                <li><a id="donated_report_menu" href="../reports/donated.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Donated Assets</a></li>
                                <li><a id="leased_report_menu" href="../reports/leased.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Leased Assets</a></li>
                                <li><a id="lost_report_menu" href="../reports/lost.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Lost/Missing Assets</a></li>
                                <li><a id="sold_report_menu" href="../reports/sold.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Sold Assets</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id="transaction_report_arrow"><span> Transaction Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="transactionaddasset_report_menu" href="../reports/transactionaddassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Add Assets</a></li>
                                <li><a id="transactionbrokenassets_report_menu" href="../reports/transactionbrokenassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Broken Assets</a></li>
                                <li><a id="transactioncheckoutassets_report_menu" href="../reports/transactioncheckoutassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> CheckOut/CheckIn</a></li>
                                <li><a id="transactiondisposeassets_report_menu" href="../reports/transactiondisposeassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Disposed Assets</a></li>
                                <li><a id="transactiondonateassets_report_menu" href="../reports/transactiondonateassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Donated Assets</a></li>
                                <li><a id="transactioneditassets_report_menu" href="../reports/transactioneditassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Edit Assets</a></li>
                                <li><a id="transactionleaseassets_report_menu" href="../reports/transactionleaseassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Leased out/Leased Return</a></li>
                                <li><a id="transactionlostassets_report_menu" href="../reports/transactionlostassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Lost Missing Assets</a></li>
                                <li><a id="transactionmoveassets_report_menu" href="../reports/transactionmoveassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Move Assets</a></li>
                                <li><a id="transactionrepairassets_report_menu" href="../reports/transactionrepairassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Repair Assets</a></li>
                                <li><a id="transactionreserveassets_report_menu" href="../reports/transactionreserveassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Reserved Assets</a></li>
                                <li><a id="transactionsellassets_report_menu" href="../reports/transactionsellassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Sell Assets</a></li>
                                <li><a id="transactionhistory_report_menu" href="../reports/transactionhistory.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Transaction History</a></li>
                                <li><a id="transactionuseraction_report_menu" href="../reports/transactionuseraction.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Action by Users</a></li>
                                <li><a id="deletedassets_report_menu" href="../reports/deletedassets.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Deleted Assets</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id="other_report_arrow"><span> Other Reports</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a id="otherrepsortcustomer_report_menu" href="../reports/customer.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Customer List</a></li>
                                <li><a id="otherrepsortcategorylist_report_menu" href="../reports/category.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Category List</a></li>
                                <li><a id="otherrepsortdepartmentlist_report_menu" href="../reports/department.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Department List</a></li>
                                <li><a id="otherreportpersonlist_report_menu" href="../reports/person.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Person/Employee List</a></li>
                                <li><a id="otherreportlocationlist_report_menu" href="../reports/location.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Site/Location List</a></li>
                                <li><a id="otherreportsubcategorylist_report_menu" href="../reports/subcategory.php"><img class="yyestate-dot-img" src="../assets/custom-icons/dot.svg" alt=""> Sub Category List</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li id="tools_menu" class="submenu">
                    <a href="javascript:void(0);"><i class="la la-wrench"></i> <span> Tools</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a id="import_menu" href="../pages/import.php"><i class="la la-cloud-upload"></i> <span>Import</span></a></li>
                        <li><a id="export_menu" href="../pages/export.php"><i class="la la-file-export"></i> <span>Export</span></a></li>
                        <li><a id="document_menu" href="../pages/document_gallery.php"><i class="la la-inbox"></i> <span>Documents Galery</span></a></li>
                        <li><a id="image_menu" href="../pages/gallery.php"><i class="la la-image"></i> <span>Image Galery</span></a></li>
                        <li><a id="audit_menu" href="../pages/audit.php"><i class="la la-edit"></i> <span>Audit</span></a></li>
                        <li><a id="funding_audit_menu" href="../pages/funding_audit.php"><i class="la la-edit"></i> <span>Funding Audit</span></a></li>
                    </ul>
                </li>
                
                <li id="advanced_menu" class="submenu">
                    <a href="javascript:void(0);"><i class="la la-toolbox"></i> <span> Advanced</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li>
                            <a href="../pages/contracts.php">
                                <i class="las la-file-contract"></i> <span>Contract/Licenses</span>
                            </a>
                        </li>
                        <li><a id="person_menu" href="../pages/persons.php"><i class="la la-user-tie"></i> <span>Persons/Employees</span></a></li>
                        <li><a id="customer_menu" href="../pages/customers.php"><i class="la la-users"></i> <span>Customers</span></a></li>
                        <li><a id="funding_menu" href="../pages/funding.php"><i class="la la-bank"></i> <span>Funding</span></a></li>
                        <li><a id="insurance_menu" href="../pages/insurance.php"><i class="la la-shield"></i> <span>Insurance</span></a></li>
                    </ul>
                </li>

                <li id="setup_menu" class="submenu">
                    <a href="javascript:void(0);"><i class="la la-cog"></i> <span> Setup</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a id="company_menu" href="../pages/company.php"><i class="la la-briefcase"></i> <span>Company Information</span></a></li>
                        <li><a id="site_menu" href="../pages/sites.php"><i class="la la-map-marker"></i> <span>Sites</span></a></li>
                        <li><a id="location_menu" href="../pages/locations.php"><i class="la la-map-signs"></i> <span>Locations</span></a></li>
                        <li><a id="category_menu" href="../pages/categories.php"><i class="las la-tasks"></i> <span>Categories</span></a></li>
                        <li><a id="sub_category_menu" href="../pages/sub-categories.php"><i class="las la-tasks"></i> <span>Sub Categories</span></a></li>
                        <li>
                            <a id="department_menu" href="../pages/department.php">
                                <svg xmlns="https://www.w3.org/2000/svg" viewBox="0 0 16 16" width="20px" height="20px" id="grid">
                                    <path d="M1 2.5A1.5 1.5 0 012.5 1h3A1.5 1.5 0 017 2.5v3A1.5 1.5 0 015.5 7h-3A1.5 1.5 0 011 5.5v-3zM2.5 2a.5.5 0 00-.5.5v3a.5.5 0 00.5.5h3a.5.5 0 00.5-.5v-3a.5.5 0 00-.5-.5h-3zm6.5.5A1.5 1.5 0 0110.5 1h3A1.5 1.5 0 0115 2.5v3A1.5 1.5 0 0113.5 7h-3A1.5 1.5 0 019 5.5v-3zm1.5-.5a.5.5 0 00-.5.5v3a.5.5 0 00.5.5h3a.5.5 0 00.5-.5v-3a.5.5 0 00-.5-.5h-3zM1 10.5A1.5 1.5 0 012.5 9h3A1.5 1.5 0 017 10.5v3A1.5 1.5 0 015.5 15h-3A1.5 1.5 0 011 13.5v-3zm1.5-.5a.5.5 0 00-.5.5v3a.5.5 0 00.5.5h3a.5.5 0 00.5-.5v-3a.5.5 0 00-.5-.5h-3zm6.5.5A1.5 1.5 0 0110.5 9h3a1.5 1.5 0 011.5 1.5v3a1.5 1.5 0 01-1.5 1.5h-3A1.5 1.5 0 019 13.5v-3zm1.5-.5a.5.5 0 00-.5.5v3a.5.5 0 00.5.5h3a.5.5 0 00.5-.5v-3a.5.5 0 00-.5-.5h-3z" style="fill:#b37f4f;"></path></svg>
                             <span>Departments</span>
                            </a>
                        </li>
                        <li>
                            <a id="manage_dashboard_menu" href="../pages/manage-dashboard.php">
                                    <svg viewBox="3 3.1 17 17" width="20px" height="20px" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M9.918 10.0005H7.082C6.66587 9.99708 6.26541 10.1591 5.96873 10.4509C5.67204 10.7427 5.50343 11.1404 5.5 11.5565V17.4455C5.5077 18.3117 6.21584 19.0078 7.082 19.0005H9.918C10.3341 19.004 10.7346 18.842 11.0313 18.5502C11.328 18.2584 11.4966 17.8607 11.5 17.4445V11.5565C11.4966 11.1404 11.328 10.7427 11.0313 10.4509C10.7346 10.1591 10.3341 9.99708 9.918 10.0005Z" stroke="#b37f4f" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> 
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M9.918 4.0006H7.082C6.23326 3.97706 5.52559 4.64492 5.5 5.4936V6.5076C5.52559 7.35629 6.23326 8.02415 7.082 8.0006H9.918C10.7667 8.02415 11.4744 7.35629 11.5 6.5076V5.4936C11.4744 4.64492 10.7667 3.97706 9.918 4.0006Z" stroke="#b37f4f" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M15.082 13.0007H17.917C18.3333 13.0044 18.734 12.8425 19.0309 12.5507C19.3278 12.2588 19.4966 11.861 19.5 11.4447V5.55666C19.4966 5.14054 19.328 4.74282 19.0313 4.45101C18.7346 4.1592 18.3341 3.9972 17.918 4.00066H15.082C14.6659 3.9972 14.2654 4.1592 13.9687 4.45101C13.672 4.74282 13.5034 5.14054 13.5 5.55666V11.4447C13.5034 11.8608 13.672 12.2585 13.9687 12.5503C14.2654 12.8421 14.6659 13.0041 15.082 13.0007Z" stroke="#b37f4f" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M15.082 19.0006H17.917C18.7661 19.0247 19.4744 18.3567 19.5 17.5076V16.4936C19.4744 15.6449 18.7667 14.9771 17.918 15.0006H15.082C14.2333 14.9771 13.5256 15.6449 13.5 16.4936V17.5066C13.525 18.3557 14.2329 19.0241 15.082 19.0006Z"
                                     stroke="#b37f4f" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> </g>
                                    </svg>    
                                <span>Manage Dashboard</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li id="help_support_menu" class="submenu">
                    <a href="javascript:void(0);"><i class="la la la-support"></i> <span> Help/Support</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a id="about_menu" href="../pages/about.php"><i class="la la-info-circle"></i> <span>About Us</span></a></li>
                        <li><a id="contact_us_menu" href="../pages/contact-us.php"><i class="la la-phone"></i> <span>Contact Us</span></a></li>
                        <li><a id="terms_of_service_menu" href="../pages/terms-of-service.php"><i class="la la-heart-o"></i> <span>Terms of Service</span></a></li>
                        <li><a id="privacy_policy_menu" href="../pages/privacy-policy.php"><i class="la la-smile-o"></i> <span>Privacy Policy</span></a></li>
                        <li><a id="videos_menu" href="../pages/videos.php"><i class="la la-youtube-play"></i> <span>Videos</span></a></li>
                        <li><a id="reviews_menu" href="../pages/reviews.php"><i class="la la-star-o"></i> <span>User Reviews</span></a></li>
                        <li><a id="accessibility_menu" href="../pages/accessibility.php"><i class="lab la-accessible-icon"></i> <span>Web Accessibility</span></a></li>
                        <li><a id="changelog_menu" href="../pages/change-log.php"><i class="la la-clock-o"></i> <span>Change Log</span> <span class="yyestate-badge bg-danger text-white">Sep 15</span></a></li>

                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- /Sidebar -->
