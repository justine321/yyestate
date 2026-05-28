<?php
try {

    require('../app/app.php');
    view('pages/legal_matters', 'default-layout.view.php');

    log_executing_time('legal_matters', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
