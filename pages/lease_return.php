<?php
try {

    require('../app/app.php');
    view('pages/lease_return', 'default-layout.view.php');

    log_executing_time('lease_return', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
