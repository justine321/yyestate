<?php
try {

    require('../app/app.php');
    view('pages/reviews', 'default-layout.view.php');

    log_executing_time('reviews', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
