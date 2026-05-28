<?php
try {

    require('../app/app.php');
    view('pages/insurancedue', 'default-layout.view.php');

    log_executing_time('insurancedue', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
