<?php
try {

    require('../app/app.php');
    view('pages/fundexpiring', 'default-layout.view.php');

    log_executing_time('fundexpiring', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
