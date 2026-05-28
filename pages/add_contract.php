<?php
try {

    require('../app/app.php');
    view('pages/add_contract', 'default-layout.view.php');

    log_executing_time('add_contract', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
