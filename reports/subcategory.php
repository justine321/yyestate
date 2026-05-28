
<?php
try {

    require('../app/app.php');
    view('reports/subcategory', 'default-layout.view.php');

    log_executing_time('subcategory', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}