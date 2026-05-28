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
                    <h5 class="page-title"><i class=" yyestate-text-primary la la-key"></i> <span>Change Password</span></h5>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
    
        <div class="row">
            <div class="container">
                <div class="card dash-widget border-0">
                    <div class="card-body">                        
                        <form  id="form_user_auth_info" >

                            <div class="align-items-center form-group row">
                                <label for="current_pass" class="col-sm-2 text-end col-form-label">Current Password <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input type="password" class="form-control req" id="current_pass" name="current_pass" placeholder="Current Password">
                                </div>
                            </div>
                            
                            <div class="align-items-center form-group row">
                                <label for="new_password" class="col-sm-2 text-end col-form-label">New Password <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input type="password" class="form-control req" id="new_password" name="new_password" placeholder="New Password">
                                </div>
                            </div>
                            
                            <div class="align-items-center form-group row">
                                <label for="con_password" class="col-sm-2 text-end col-form-label">Confirm Password <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input type="password" class="form-control" id="con_password" name="con_password" placeholder="Confirm Password">
                                </div>
                            </div>
                        
                            <hr>

                            <div class="form-group float-end">
                                <button type="submit" class="btn btn-sm yyestate-text-white yyestate-bg-primary" id="btn_save_changepassword" name="btn_save_changepassword">Save</button>
                                <button type="submit" class="btn btn-sm yyestate-hover border" id="btn_cancel_changepassword" name="btn_cancel_changepassword">Cancel</button>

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
    const changePasswordA = document.getElementById('change-pass');
    changePasswordA.classList.add('active');

    $(document).ready(function(){


        $('#new_password').on('input', function () {
            const $input = $(this);
            const password = $input.val();
            const result = validatePasswordStrength(password);

            clearFieldMessages($input);

            if (!result.isValid) {
                result.errors.forEach(msg => {
                    appendError($input, msg);
                });
            } else {
                appendSuccess($input, 'Password is strong ✅');
                $(this).removeClass('border-danger').addClass('border-success');
            }
        });

        $('#con_password').on('input', function () {
            const $inputNewPassword = $('#new_password').val();
            const $input = $(this).val();
            const $inputs = $(this);

            clearFieldMessages($inputs);
            
            if ($input !== $inputNewPassword) {
                appendError($inputs, 'Password does not match');
                $(this).removeClass('border-success').addClass('border-danger');
            } else {
                appendSuccess($inputs, 'Password Match ✅');
                $(this).removeClass('border-danger').addClass('border-success');
            }
        });


        $(document).on('submit', 'form#form_user_auth_info', function (e) {
            e.preventDefault();

            const $form = $(this);

            let current_pass = $form.find('#current_pass').val();
            let new_password = $form.find('#new_password').val();
            let con_password = $form.find('#con_password').val();


            // FRONT END SECURITY
            $form.find('.text-danger').remove();
            $form.find('.border-danger').removeClass('border-danger');

            let firstInvalid = null;

            const fields = [
                { field: 'current_pass', message: 'Current Password is required.' },
                { field: 'new_password',  message: 'Confirm Password is required.' },
                { field: 'con_password',      message: 'Confirm Email is required.' },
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


            if(new_password != con_password){
                appendError($form.find('#con_password'), 'New Password and Confirm Password does not match.');
                return;
            }

            // API REQUEST
            const formData = new FormData();
            formData.append('current_pass', current_pass);
            formData.append('con_password', new_password);

            $.ajax({
                url: '../pages/api_pages/api_save_change_password.php',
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

    });

    function clearFieldMessages($input) {
        $input.nextAll('.text-success, .text-danger').remove();
    }


    function validatePasswordStrength(password) {
        const errors = [];

        if (password.length < 8) {
            errors.push('Password must be at least 8 characters long.');
        }
        if (!/[A-Z]/.test(password)) {
            errors.push('Password must contain at least one uppercase letter.');
        }
        if (!/[a-z]/.test(password)) {
            errors.push('Password must contain at least one lowercase letter.');
        }
        if (!/\d/.test(password)) {
            errors.push('Password must contain at least one number.');
        }
        if (!/[!@#$%^&*(),.?":{}|<>]/.test(password)) {
            errors.push('Password must contain at least one special character.');
        }
        if (!password) {
            errors.push('New Password is required.');
        }

        return {
            isValid: errors.length === 0,
            errors
        };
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

    function appendSuccess($input, message) {
        const $container = $input.closest('.input-group').length
            ? $input.closest('.input-group')
            : $input;

        $container.next('.text-success').remove();
        $input.addClass('border-success');
        $container.after(
            '<span class="text-success yyestate-fs-small">' + message + '</span>'
        );
    }



</script>