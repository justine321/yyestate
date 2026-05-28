<?php
try {

    require('../app/app.php');
    view('pages/audit', 'default-layout.view.php');

    log_executing_time('audit', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
