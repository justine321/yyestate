<?php
try {

    require('../app/app.php');
    view('reports/checkoutbyperiod', 'default-layout.view.php');

    log_executing_time('checkoutbyperiod', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
