
<?php
try {

    require('../app/app.php');
    view('reports/maintenancehistorybyasset', 'default-layout.view.php');

    log_executing_time('maintenancehistorybyasset', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
