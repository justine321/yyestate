<?php
// include('../config.php');
require_once("interfaceController.class.php");
require_once("DatabaseController.class.php");
date_default_timezone_set('Asia/Manila');

try {

    class ODBCJobApplication implements JobApplicationControllerInterface
    {

        private $connection;
        private $source;

        function __construct($source)
        {
            $this->source = $source;
            $this->connection = new ODBCSql($this->source);
        }

        public function begin_transaction()
        {
            $this->connection->begin_transaction();
        }

        public function commit()
        {
            $this->connection->commit();
        }

        public function rollback()
        {
            $this->connection->rollback();
        }


        public function getdatedb()
        {
            $stmt = "SELECT  (convert(char(10), getdate(), 101) || ' ' || convert(char(15), getdate(), 108)) AS current_date";
            $data = $this->connection->query($stmt, array());

            foreach ($data as $row) {
                if ($data == NULL) {
                    break;
                }
                $date = $row['current_date'];
            }

            return $date;
        }


    }
} catch (ErrorException  $e) {
    throw $e;
}
