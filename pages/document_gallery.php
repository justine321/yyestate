<?php
try {

    require('../app/app.php');
    view('pages/document_gallery', 'default-layout.view.php');

    log_executing_time('document_gallery', date('m/d/Y H:i:s'));

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
