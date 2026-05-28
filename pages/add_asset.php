<?php
try {

    require('../app/app.php');
    view('pages/add_asset', 'default-layout.view.php');

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
