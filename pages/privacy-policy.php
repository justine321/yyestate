<?php
try {

    require('../app/app.php');
    view('pages/privacy-policy', 'default-layout.view.php');

    log_executing_time('privacy-policy', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
