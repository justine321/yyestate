<?php
try {

    require('../app/app.php');
    view('pages/about', 'default-layout.view.php');

    log_executing_time('about', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
