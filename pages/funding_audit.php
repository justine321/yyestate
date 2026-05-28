<?php
try {

    require('../app/app.php');
    view('pages/funding_audit', 'default-layout.view.php');

    log_executing_time('funding_audit', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
