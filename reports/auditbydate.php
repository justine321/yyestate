
<?php
try {

    require('../app/app.php');
    view('reports/auditbydate', 'default-layout.view.php');

    log_executing_time('auditbydate', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
