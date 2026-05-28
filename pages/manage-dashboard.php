<?php
try {

    require('../app/app.php');
    view('pages/manage-dashboard', 'default-layout.view.php');

    log_executing_time('manage-dashboard', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
