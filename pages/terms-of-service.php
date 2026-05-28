<?php
try {

    require('../app/app.php');
    view('pages/terms-of-service', 'default-layout.view.php');

    log_executing_time('terms-of-service', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
