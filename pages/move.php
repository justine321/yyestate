<?php
try {

    require('../app/app.php');
    view('pages/move', 'default-layout.view.php');

    log_executing_time('move', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
