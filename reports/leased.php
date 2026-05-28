<?php
try {

    require('../app/app.php');
    view('reports/leased', 'default-layout.view.php');

    log_executing_time('leased', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
