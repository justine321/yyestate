<?php
try {
    ini_set('memory_limit', '512M');//ini_set('memory_limit', '-1');
    require('constant.php');
    //define('APP_PATH', dirname(__FILE__) . '/../');
    require('config.php');
    require(APP_PATH . '/popo/popo.php');
    require('helper.php');
    //require('data/data.class.php');
    //require('data/odbcdataprovider.class.php');

    scan_php_file_performance(urlencode($_SERVER['REQUEST_URI']), 0.5);
} catch (Exception $e) {
    // header('Location: /hris/error-page/server-error.php?error=' . urlencode($e->getMessage()) . '&current_page=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}
