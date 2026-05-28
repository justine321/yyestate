<?php
try {

    require('../app/app.php');
    view('dashboard/index', 'default-layout.view.php');

    
} catch (ErrorException $th) {
    logs_message('ERROR', $th->getMessage(), 500 );
}
