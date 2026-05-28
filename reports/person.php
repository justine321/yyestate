
<?php
try {

    require('../app/app.php');
    view('reports/person', 'default-layout.view.php');

    log_executing_time('person', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}