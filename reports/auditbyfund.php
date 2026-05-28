<?php
try {

    require('../app/app.php');
    view('reports/auditbyfund', 'default-layout.view.php');

    log_executing_time('auditbyfund', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
