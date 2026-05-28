<?php
try {

    require('../app/app.php');
    view('pages/company', 'default-layout.view.php');

    log_executing_time('company', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
