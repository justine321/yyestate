<?php
try {

    require('../app/app.php');
    view('reports/auditbysitelocation', 'default-layout.view.php');

    log_executing_time('auditbysitelocation', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
