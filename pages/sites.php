<?php
try {

    require('../app/app.php');
    view('pages/sites', 'default-layout.view.php');

    log_executing_time('sites', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
