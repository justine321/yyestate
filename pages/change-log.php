<?php
try {

    require('../app/app.php');
    view('pages/change-log', 'default-layout.view.php');

    log_executing_time('change-log', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
