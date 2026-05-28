<?php
try {

    require('../app/app.php');
    view('pages/changepassword', 'default-layout.view.php');

} catch (ErrorException $th) {
   logs_message('ERROR', $th->getMessage(), 500 );
}
