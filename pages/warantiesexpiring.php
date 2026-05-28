<?php
try {

    require('../app/app.php');
    view('pages/warantiesexpiring', 'default-layout.view.php');

    log_executing_time('warantiesexpiring', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
