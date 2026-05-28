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
                    <h5 class="page-title"><i class=" la yyestate-text-primary la-user"></i> <span>My Profile</span></h5>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">
                        <h4 class="card-title"><i class="la yyestate-text-primary la-user"></i> User Info.</h4>
                        
                        <form  id="form_user_info" multipart="multipart/form-data">

                            <div class="align-items-center form-group row">
                                <label for="first_name" class="col-sm-2 text-end col-form-label">Firstname <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control req" id="first_name" name="first_name" placeholder="Firstname">
                                </div>
                            </div>
                            
                            <div class="align-items-center form-group row">
                                <label for="last_name" class="col-sm-2 text-end col-form-label">Lastname <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control req" id="last_name" name="last_name" placeholder="Lastname">
                                </div>
                            </div>
                            
                            <div class="align-items-center form-group row">
                                <label for="suffix" class="col-sm-2 text-end col-form-label">Title</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="suffix" name="suffix" placeholder="Title">
                                </div>
                            </div>
                            
                            <div class="align-items-center form-group row">
                                <label for="phone_no" class="col-sm-2 text-end col-form-label">Phone</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                    <input type="number" name="phone_no" id="phone_no" class="form-control" placeholder="Phone" >
                                </div>
                                </div>
                            </div>

                            <div class="align-items-center form-group row">
                                <label for="email" class="col-sm-2 text-end col-form-label">Email <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                    <input type="text" name="email" id="email" class="form-control req" placeholder="Email">
                                </div>
                                </div>
                            </div>

                            <div class="align-items-center form-group row">
                                <label for="last_name" class="col-sm-2 text-end col-form-label">Confirm Email <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                    <input type="text" name="confirm_email" id="confirm_email" class="form-control req" placeholder="Confirm Email">
                                </div>
                                </div>
                            </div>


                            <hr>
                            <!-- LOCALIZATION TIMEZONE -->
                            <h4 class="card-title"><i class="yyestate-text-primary la la-globe"></i> Localization</h4>
                            <p class="text yyestate-text-indent">
                                Adjust the settings to fit your profile, style, and your assets. You can override the company’s timezone, date, and time format to view them in your own local format. All asset-related events like ‘checkout’, ‘check in’, etc., will be shown in your selected timezone, date, and time format.
                            </p>

                            <div class="align-items-center form-group row">
                                <label for="timezones" class="col-sm-2 text-end col-form-label">Timezone</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-globe"></i></span>
                                    <select name="timezones" id="timezones" class="form-control form-select">
                                        <option value="1">(GMT -12:00) Eniwetok, Kwajalein</option>
                                        <option value="2">(GMT -11:00) Midway Island, Samoa</option>
                                        <option value="137">(GMT -10:00) Aleutian Islands</option>
                                        <option value="34">(GMT -10:00) Aleutian Islands</option>
                                        <option value="3">(GMT -10:00) Hawaii</option>
                                        <option value="35">(GMT -9:30) Marquesas Islands</option>
                                        <option value="4">(GMT -9:00) Alaska</option>
                                        <option value="36">(GMT -9:00) Coordinated Universal Time-09</option>
                                        <option value="37">(GMT -8:00) Baja California</option>
                                        <option value="38">(GMT -8:00) Coordinated Universal Time-08</option>
                                        <option value="5">(GMT -8:00) Pacific Time (US &amp; Canada)</option>
                                        <option value="39">(GMT -7:00) Arizona (US)</option>
                                        <option value="40">(GMT -7:00) Chihuahua, La Paz, Mazatlan (Mexico)</option>
                                        <option value="6">(GMT -7:00) Mountain Time (US &amp; Canada)</option>
                                        <option value="7">(GMT -6:00) Central Time (US &amp; Canada)</option>
                                        <option value="41">(GMT -6:00) Central America</option>
                                        <option value="42">(GMT -6:00) Easter Island</option>
                                        <option value="43">(GMT -6:00) Guadalajara, Mexico City, Monterrey (Mexico)</option>
                                        <option value="44">(GMT -6:00) Saskatchewan</option>
                                        <option value="45">(GMT -5:00) Bogota, Lima, Quito, Rio Branco</option>
                                        <option value="46">(GMT -5:00) Chetumal</option>
                                        <option value="8">(GMT -5:00) Eastern Time (US &amp; Canada)</option>
                                        <option value="47">(GMT -5:00) Haiti</option>
                                        <option value="48">(GMT -5:00) Havana</option>
                                        <option value="49">(GMT -5:00) Indiana (East)</option>
                                        <option value="50">(GMT -5:00) Turks and Caicos</option>
                                        <option value="9">(GMT -4:00) Atlantic Time (Canada)</option>
                                        <option value="51">(GMT -4:00) Asuncion</option>
                                        <option value="52">(GMT -4:00) Caracas</option>
                                        <option value="53">(GMT -4:00) Cuiaba</option>
                                        <option value="54">(GMT -4:00) Georgetown, La Paz, Manaus, San Juan</option>
                                        <option value="55">(GMT -4:00) Santiago</option>
                                        <option value="56">(GMT -3:30) Newfoundland</option>
                                        <option value="57">(GMT -3:00) Araguaina</option>
                                        <option value="10">(GMT -3:00) Brasilia</option>
                                        <option value="58">(GMT -3:00) Cayenne, Fortaleza</option>
                                        <option value="59">(GMT -3:00) City of Buenos Aires</option>
                                        <option value="60">(GMT -3:00) Greenland</option>
                                        <option value="61">(GMT -3:00) Montevideo</option>
                                        <option value="62">(GMT -3:00) Punta Arenas</option>
                                        <option value="63">(GMT -3:00) Saint Pierre and Miquelon</option>
                                        <option value="64">(GMT -3:00) Salvador</option>
                                        <option value="65">(GMT -2:00) </option>
                                        <option value="11">(GMT -2:00) Mid-Atlantic</option>
                                        <option value="12">(GMT -1:00) Azores</option>
                                        <option value="66">(GMT -1:00) Cabo Verde Is.</option>
                                        <option value="67">(GMT 0:00) Coordinated Universal Time</option>
                                        <option value="68">(GMT 0:00) Casablanca</option>
                                        <option value="13">(GMT 0:00) Dublin, Edinburgh, Lisbon, London</option>
                                        <option value="69">(GMT 0:00) Monrovia, Reykjavik</option>
                                        <option value="70">(GMT +1:00) Amsterdam, Berlin, Bern, Rome, Stockholm, Vienna</option>
                                        <option value="71">(GMT +1:00) Belgrade, Bratislava, Budapest, Ljubljana, Prague</option>
                                        <option value="14">(GMT +1:00) Brussels, Copenhagen, Madrid, Paris</option>
                                        <option value="72">(GMT +1:00) Sarajevo, Skopje, Warsaw, Zagreb</option>
                                        <option value="73">(GMT +1:00) West Central Africa</option>
                                        <option value="15">(GMT +2:00) Amman</option>
                                        <option value="74">(GMT +2:00) Athens, Bucharest</option>
                                        <option value="75">(GMT +2:00) Beirut</option>
                                        <option value="76">(GMT +2:00) Cairo</option>
                                        <option value="77">(GMT +2:00) Chisinau</option>
                                        <option value="78">(GMT +2:00) Damascus</option>
                                        <option value="79">(GMT +2:00) Gaza, Hebron</option>
                                        <option value="80">(GMT +2:00) Harare, Pretoria</option>
                                        <option value="81">(GMT +2:00) Helsinki, Kyiv, Riga, Sofia, Tallinn, Vilnius</option>
                                        <option value="82">(GMT +2:00) Jerusalem</option>
                                        <option value="83">(GMT +2:00) Kaliningrad</option>
                                        <option value="84">(GMT +2:00) Khartoum</option>
                                        <option value="85">(GMT +2:00) Tripoli</option>
                                        <option value="86">(GMT +2:00) Windhoek</option>
                                        <option value="87">(GMT +3:00) Baghdad</option>
                                        <option value="88">(GMT +3:00) Istanbul</option>
                                        <option value="89">(GMT +3:00) Kuwait, Riyadh</option>
                                        <option value="90">(GMT +3:00) Minsk</option>
                                        <option value="16">(GMT +3:00) Moscow, St. Petersburg, Volgograd</option>
                                        <option value="91">(GMT +3:00) Nairobi</option>
                                        <option value="17">(GMT +3:30) Iran Standard Time</option>
                                        <option value="18">(GMT +4:00) Abu Dhabi, Muscat</option>
                                        <option value="92">(GMT +4:00) Astrakhan, Ulyanovsk</option>
                                        <option value="93">(GMT +4:00) Baku</option>
                                        <option value="94">(GMT +4:00) Izhevsk, Samara</option>
                                        <option value="95">(GMT +4:00) Port Louis</option>
                                        <option value="96">(GMT +4:00) Saratov</option>
                                        <option value="97">(GMT +4:00) Tbilisi</option>
                                        <option value="98">(GMT +4:00) Yerevan</option>
                                        <option value="19">(GMT +4:30) Kabul</option>
                                        <option value="99">(GMT +5:00) Ashgabat, Tashkent</option>
                                        <option value="100">(GMT +5:00) Ekaterinburg</option>
                                        <option value="20">(GMT +5:00) Islamabad, Karachi</option>
                                        <option value="21">(GMT +5:30) Chennai, Kolkata, Mumbai, New Delhi</option>
                                        <option value="101">(GMT +5:30) Sri Jayawardenepura</option>
                                        <option value="22">(GMT +5:45) Kathmandu</option>
                                        <option value="102">(GMT +6:00) Astana</option>
                                        <option value="23">(GMT +6:00) Dhaka</option>
                                        <option value="103">(GMT +6:00) Omsk</option>
                                        <option value="24">(GMT +6:30) Yangon (Rangoon)</option>
                                        <option value="25">(GMT +7:00) Bangkok, Hanoi, Jakarta</option>
                                        <option value="104">(GMT +7:00) Barnaul, Gorno-Altaysk</option>
                                        <option value="105">(GMT +7:00) Hovd</option>
                                        <option value="106">(GMT +7:00) Krasnoyarsk</option>
                                        <option value="107">(GMT +7:00) Novosibirsk</option>
                                        <option value="108">(GMT +7:00) Tomsk</option>
                                        <option value="26">(GMT +8:00) Beijing, Chongqing, Hong Kong, Urumqi</option>
                                        <option value="109">(GMT +8:00) Irkutsk</option>
                                        <option value="110">(GMT +8:00) Kuala Lumpur, Singapore</option>
                                        <option value="111">(GMT +8:00) Perth</option>
                                        <option selected="selected" value="112">(GMT +8:00) Taipei</option>
                                        <option value="113">(GMT +8:00) Ulaanbaatar</option>
                                        <option value="114">(GMT +8:30) Pyongyang</option>
                                        <option value="115">(GMT +8:45) Eucla</option>
                                        <option value="116">(GMT +9:00) Chita</option>
                                        <option value="27">(GMT +9:00) Osaka, Sapporo, Tokyo</option>
                                        <option value="117">(GMT +9:00) Seoul</option>
                                        <option value="118">(GMT +9:00) Yakutsk</option>
                                        <option value="28">(GMT +9:30) Adelaide</option>
                                        <option value="119">(GMT +9:30) Darwin</option>
                                        <option value="120">(GMT +10:00) Brisbane</option>
                                        <option value="29">(GMT +10:00) Canberra, Melbourne, Sydney</option>
                                        <option value="121">(GMT +10:00) Guam, Port Moresby</option>
                                        <option value="122">(GMT +10:00) Hobart</option>
                                        <option value="123">(GMT +10:00) Vladivostok</option>
                                        <option value="30">(GMT +10:30) Lord Howe Island</option>
                                        <option value="124">(GMT +11:00) Bougainville Island</option>
                                        <option value="125">(GMT +11:00) Chokurdakh</option>
                                        <option value="126">(GMT +11:00) Magadan</option>
                                        <option value="32">(GMT +11:00) Norfolk Island</option>
                                        <option value="127">(GMT +11:00) Sakhalin</option>
                                        <option value="31">(GMT +11:00) Solomon Is., New Caledonia</option>
                                        <option value="128">(GMT +12:00) Anadyr, Petropavlovsk-Kamchatsky</option>
                                        <option value="33">(GMT +12:00) Auckland, Wellington</option>
                                        <option value="129">(GMT +12:00) Coordinated Universal Time+12</option>
                                        <option value="130">(GMT +12:00) Fiji</option>
                                        <option value="131">(GMT +12:00) Petropavlovsk-Kamchatsky - Old</option>
                                        <option value="132">(GMT +12:45) Chatham Islands</option>
                                        <option value="133">(GMT +13:00) Coordinated Universal Time+13</option>
                                        <option value="134">(GMT +13:00) Nuku'alofa</option>
                                        <option value="135">(GMT +13:00) Samoa</option>
                                        <option value="136">(GMT +14:00) Kiritimati Island</option>
                                    </select>
                                </div>

                                </div>
                            </div>

                            <div class="align-items-center form-group row">
                                <label for="date_format" class="col-sm-2 text-end col-form-label">Date Display Format</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                    <span class="input-group-text"><i class="las la-calendar-alt"></i></span>
                                    <select name="date_format" id="date_format" class="form-control form-select">
                                        <option value="1" example="08/31/2014" selected="selected">MM/dd/yyyy</option>
                                        <option value="2">MM-dd-yyyy</option>
                                        <option value="3">yyyy-MM-dd</option>
                                        <option value="4">Short - d MMM, yyyy</option>
                                        <option value="5">Medium - d MMMM, yyyy</option>
                                        <option value="6">Full - dddd, dd MMMM, yyyy</option>
                                        <option value="7">dd/MM/yyyy</option>
                                    </select>

                                    <label for="date_format" class="col-sm-2 m-l-5 col-form-label">Example: 08/31/2014</label>
                                </div>

                                </div>
                            </div>

                            <div class="align-items-center form-group row">
                                <label for="time_format" class="col-sm-2 text-end col-form-label">Time Format</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                    <span class="input-group-text"><i class="las la-calendar-alt"></i></span>
                                    <select name="time_format" id="time_format" class="form-control form-select">
                                        <option value="1" example="09:58 PM" selected="selected">12-hour short - 09:58 PM</option>
                                        <option value="2">12-hour long - 09:58:30 PM</option>
                                        <option value="3">24-hour short - 21:58</option>
                                        <option value="4">24-hour long - 21:58:30</option>
                                    </select>

                                    <label for="time_format" class="col-sm-2  col-form-label m-l-5">Example: 09:58 PM</label>
                                </div>

                                </div>
                            </div>

                            <!-- USER PHOTO -->
                            <hr>
                            <h4 class="card-title"><i class="yyestate-text-primary la la-image"></i> User Photo</h4>
                            <p class="text yyestate-text-indent">
                                Upload a photo to set yourself apart from the crowd.
                            </p>
                            <div class="form-group text-center">
                                <label class="upload-avatar">
                                    <input type="file" id="file" name="file">

                                    <!-- Image preview -->
                                    <img class="preview" />

                                    <!-- Upload indicator -->
                                    <div class="overlay">
                                        <img id="preview" src="https://cdn-icons-png.flaticon.com/512/685/685686.png" alt="Upload">
                                        <span>Upload Photo</span>
                                    </div>
                                </label>
                                <span class="d-block">Only (JPG, GIF, PNG) are allowed</span>
                            </div>

                            <hr>

                            <div class="form-group float-end">
                                <button type="submit" class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_save_profileinfo" name="btn_save_profileinfo">Save</button>
                                <button type="submit" class="btn btn-sm yyestate-hover border" id="btn_cancel_profileinfo" name="btn_cancel_profileinfo">Cancel</button>

                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
        <!-- TWO FACTOR AUTH -->
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">
                        <h4 class="card-title"><i class="yyestate-text-primary las la-check-circle"></i> Two Factor Authentication.</h4>
                        <p class="text yyestate-text-indent">
                            This operation will increase your account security by adding one more level of security.
                        </p>


                        <form action="" id="form_otp_settings">


                            <div class="px-5 row">

                                <div class="align-items-center m-l-15 d-flex">
                                    <label for="">Send OTP to Email:</label>

                                    <div class="form-check">
                                        <label class="form-check-label" for="otp_email_yes">
                                            Yes
                                        </label>
                                        <input class="yyestate-check-radio" type="checkbox" value="1" id="otp_email_yes" name="otp_email_yes" checked>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label" for="otp_email_no">
                                            No
                                        </label>
                                        <input class="yyestate-check-radio" type="checkbox" value="0" id="otp_email_no" name="otp_email_no">
                                    </div>

                                </div>
                            </div>

                            <div class="px-5 row">

                                <div class="align-items-center m-l-15 d-flex">
                                    <label for="">Send OTP to Phone:</label>

                                    <div class="form-check">
                                        <label class="form-check-label" for="otp_mobile_yes">
                                            Yes
                                        </label>
                                        <input class="yyestate-check-radio" type="checkbox" value="1" id="otp_mobile_yes" name="otp_mobile_yes" checked>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label" for="otp_mobile_no">
                                            No
                                        </label>
                                        <input class="yyestate-check-radio" type="checkbox" value="0" id="otp_mobile_no" name="otp_mobile_no">
                                    </div>

                                </div>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
        <!-- DEFAULT SELECTION -->
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">
                        <h4 class="card-title"><i class="yyestate-text-primary las la-check-circle"></i> Default Selection.</h4>
                        <p class="text yyestate-text-indent">
                            Make the prior selection in drop-down lists, like Site, Location, Dept etc.the default for the next selection when adding/editing assets or inventory items.
                        </p>


                        <form action="" id="form_defualt_selection_settings">


                            <div class="px-5 row">

                                <div class="align-items-center m-l-15 d-flex">
                                    <label for="">Make Default Selection:</label>

                                    <div class="form-check">
                                        <label class="form-check-label" for="default_selection_yes">
                                            Yes
                                        </label>
                                        <input class="yyestate-check-radio" type="checkbox" value="1" id="default_selection_yes" name="default_selection_yes" checked>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label" for="default_selection_no">
                                            No
                                        </label>
                                        <input class="yyestate-check-radio" type="checkbox" value="0" id="default_selection_no" name="default_selection_no">
                                    </div>

                                </div>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
        <!-- ACCESSIBILITY -->
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">
                        <h4 class="card-title"><i class="yyestate-text-primary las la-check-circle"></i> Accessibility.</h4>
                        <p class="text yyestate-text-indent">
                            Accessibility features is designed to help people with disabilities use technology more easily.
                        </p>


                        <form action="" id="form_accessibility_settings">


                            <div class="px-5 row">

                                <div class="align-items-center m-l-15 d-flex">
                                    <label for="">Enable Accessibility:</label>

                                    <div class="form-check">
                                        <label class="form-check-label" for="accessibility_yes">
                                            Yes
                                        </label>
                                        <input class="yyestate-check-radio" type="checkbox" value="1" id="accessibility_yes" name="accessibility_yes" checked>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label" for="accessibility_no">
                                            No
                                        </label>
                                        <input class="yyestate-check-radio" type="checkbox" value="0" id="accessibility_yes" name="accessibility_no">
                                    </div>

                                </div>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
                        
    </div>
    <!-- /Page Content -->

</div>
<!-- /Page Wrapper -->
 


<?php require(APP_PATH . 'components/cdns.php') ?>


<script>

    const myProfileSidebar = document.getElementById('myprofile');
    myProfileSidebar.classList.add('active');



    $(document).ready(function () {
          // TWO FACTOR AUTH OTP MOBILE AND EMAIL
        toggleOppositeCheckbox('input#otp_email_yes', 'input#otp_email_no');
        toggleOppositeCheckbox('input#otp_email_no', 'input#otp_email_yes');

        toggleOppositeCheckbox('#otp_mobile_yes', '#otp_mobile_no');
        toggleOppositeCheckbox('#otp_mobile_no', '#otp_mobile_yes');

        toggleOppositeCheckbox('#default_selection_yes', '#default_selection_no');
        toggleOppositeCheckbox('#default_selection_no', '#default_selection_yes');

        toggleOppositeCheckbox('#default_selection_yes', '#default_selection_no');
        toggleOppositeCheckbox('#default_selection_no', '#default_selection_yes');

        toggleOppositeCheckbox('#accessibility_yes', '#accessibility_no');
        toggleOppositeCheckbox('#accessibility_no', '#accessibility_yes');

        //PREVIEW USER IMAGE UPLOAD
        $('#file').on('change', function() {
            const file = $(this).prop('files')[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#preview').attr('src', e.target.result).addClass('w-100 h-100');
                };
                reader.readAsDataURL(file);
            } else {
                $('#preview').attr('src', '');
            }
        });

        // SUBMIT USER INFOR
        $(document).on('submit', 'form#form_user_info', function (e) {
            e.preventDefault();

            const $form = $(this);

            let first_name = $form.find('#first_name').val();
            let last_name = $form.find('#last_name').val();
            let title = $form.find('#suffix').val();
            let phone_no = $form.find('#phone_no').val();
            let email = $form.find('#email').val();
            let confirm_email = $form.find('#confirm_email').val();
            let timezones = $form.find('#timezones').val();
            let date_format = $form.find('#date_format').val();
            let time_format = $form.find('#time_format').val();
            let image_file = null;
            const fileInput = $form.find('input#file');
            if (fileInput.prop('files') && fileInput.prop('files').length > 0) {
                image_file = fileInput.prop('files')[0].name;
            }


            // FRONT END SECURITY
            $form.find('.text-danger').remove();
            $form.find('.border-danger').removeClass('border-danger');

            let firstInvalid = null;

            const fields = [
                { field: 'first_name', message: 'First name is required' },
                { field: 'last_name',  message: 'Last name is required' },
                { field: 'email',      message: 'Email is required' },
                { field: 'confirm_email',      message: 'Confirm Email is required' },
            ];

            fields.forEach(({ field, message }) => {
                const $input = $form.find('#' + field);
                const value = $input.val();

                if (!value || !value.trim()) {
                    appendError($input, message);

                    if (!firstInvalid) {
                        firstInvalid = $input;
                    }
                }
            });

            // focus first invalid field
            if (firstInvalid) {
                firstInvalid.focus();
                return false;
            }

            const emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/;

            // JS VALIDATE EMAIL INPUT
            if (!emailRegex.test(email)) {
                appendError($form.find('#email'), 'Invalid email format');
                return;
            }
            if (!emailRegex.test(confirm_email)) {
                appendError($form.find('#confirm_email'), 'Invalid Confirm email format');
                return;
            }

            if(email != confirm_email){
                appendError($form.find('#confirm_email'), 'Email and Confirm Email do not match');
                return;
            }

            // API REQUEST
            const formData = new FormData();
            formData.append('first_name', first_name);
            formData.append('last_name', last_name);
            formData.append('title', title);
            formData.append('phone_no', phone_no);
            formData.append('email', email);
            formData.append('confirm_email', confirm_email);
            formData.append('timezones', timezones);
            formData.append('date_format', date_format);
            formData.append('time_format', time_format);
            formData.append('image_file', image_file);

            $.ajax({
                url: '../pages/api_pages/api_save_user_info.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: () => {
                    $form.find('button#btn_save_profileinfo').html('Saving...').prop('disabled', true);
                },
                success: (data) => {
                    console.log(data);
                },
                error:  (xhr, status, error) => {
                    console.log(error);
                },
                complete: () => {
                    $form.find('button#btn_save_profileinfo').html('Save').prop('disabled', false);
                }

            });

        });

        $(document).on('input', 'input', function () {
            const $input = $(this);
            const $container = $input.closest('.input-group').length
                ? $input.closest('.input-group')
                : $input;

            $input.removeClass('border-danger');
            $container.next('.text-danger').remove();
        });
    
    });

    function toggleOppositeCheckbox(activeSelector, oppositeSelector) {
        $(activeSelector).on('change', function () {
            $(oppositeSelector).prop('checked', !this.checked);
        });
    }

    function appendError($input, message) {
        const $container = $input.closest('.input-group').length
            ? $input.closest('.input-group')
            : $input;

        $container.next('.text-danger').remove();
        $input.addClass('border-danger');
        $container.after(
            '<span class="text-danger yyestate-fs-small">' + message + '</span>'
        );
    }



</script>
