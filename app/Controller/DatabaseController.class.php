<?php



try {

	class ODBCConnect
	{
		private static $instance = null;
		private $conn;

		private function __construct($source)
		{
			$this->conn = @sybase_connect($source, DB_USER, DB_PASSWORD);
			if (!$this->conn) {
				header('Location: /hris/error-page/server-error.php?error=' . urlencode("Connection failed.") . '&current_page=' . urlencode($_SERVER['REQUEST_URI']));
				exit;
			}

			if (@!sybase_select_db(DB_NAME, $this->conn)) {
				header('Location: /hris/error-page/server-error.php?error=' . urlencode("Database selection failed.") . '&current_page=' . urlencode($_SERVER['REQUEST_URI']));
			}
		}

		public static function get_instance($source)
		{
			if (!self::$instance) {
				self::$instance = new ODBCConnect($source);
			}

			return self::$instance;
		}

		public function get_connection()
		{
			return $this->conn;
		}
	}

	final class ODBCSql
	{
		private $source;
		private $db;

		public function __construct($source)
		{
			$this->source = $source;
			$instance = ODBCConnect::get_instance($this->source);
			$this->db = $instance->get_connection();
		}

		function __destruct()
		{
			$this->db = null;
		}

		public function begin_transaction()
		{
			if ($this->db) {
				sybase_query("BEGIN TRAN", $this->db);
			}
		}

		public function commit()
		{
			if ($this->db) {
				sybase_query("COMMIT TRAN", $this->db);
			}
		}

		public function rollback()
		{
			if ($this->db) {
				sybase_query("ROLLBACK TRAN", $this->db);
			}
		}

		public function execute($sql, $sql_parms = array())
		{
			if (!$this->db) return false;

			if (!empty($sql_parms)) {
				foreach ($sql_parms as $key => $value) {
					$escaped = str_replace("'", "''", $value);

					if (strpos($sql, "'$key'") !== false) {
						$sql = str_replace("'$key'", "'" . $escaped . "'", $sql);
					} else {
						if (is_numeric($value)) {
							$sql = str_replace($key, "'" . $value . "'", $sql);
						} else {
							$sql = str_replace($key, "'" . $escaped . "'", $sql);
						}
					}
				}
			}

			$this->begin_transaction();

			if (sybase_query($sql, $this->db)) {
				$this->commit();
				return true;
			}

			$this->rollback();
			header('Location: /hris/error-page/server-error.php?error=' .trigger_error("Transaction Failed: " . " SQL: $sql in " . __FILE__ . " on line " . __LINE__ . ": " . sybase_get_last_message(), E_USER_ERROR) . '&current_page=' . urlencode($_SERVER['REQUEST_URI']));

			// trigger_error("Transaction Failed: " . " SQL: $sql in " . __FILE__ . " on line " . __LINE__ . ": " . sybase_get_last_message(), E_USER_ERROR);
			return false;
		}

		public function execute_null($sql, $sql_parms = array())
		{
			if (!$this->db) return false;

			if (!empty($sql_parms)) {
				foreach ($sql_parms as $key => $value) {
					if (is_null($value)) {
						$replacement = "NULL";
					} else {
						$escaped = str_replace("'", "''", $value);
						$replacement = "'" . $escaped . "'";
					}

					$sql = str_replace($key, $replacement, $sql);
				}
			}

			// Debug output SQL
			//echo "<pre><strong>DEBUG SQL:</strong>\n$sql\n</pre>";

			$this->begin_transaction();

			if (sybase_query($sql, $this->db)) {
				$this->commit();
				return true;
			}

			$this->rollback();
			header('Location: /hris/error-page/server-error.php?error=' .trigger_error("Transaction Failed: " . " SQL: $sql in " . __FILE__ . " on line " . __LINE__ . ": " . sybase_get_last_message(), E_USER_ERROR) . '&current_page=' . urlencode($_SERVER['REQUEST_URI']));
			logs_message('ERROR', "Transaction Failed: " . " SQL: $sql in " . __FILE__ . " on line " . __LINE__ . ": " . sybase_get_last_message(), 500 );
			// trigger_error(
			// 	"Transaction Failed: SQL: $sql in " . __FILE__ . 
			// 	" on line " . __LINE__ . ": " . sybase_get_last_message(),
			// 	E_USER_ERROR
			// );

			return false;
		}




		public function query($sql, $sql_parms = array())
		{
			$data = array();
			if (!$this->db) return $data;

			if (!empty($sql_parms)) {
				foreach ($sql_parms as $key => $value) {
					$escaped = str_replace("'", "''", $value);

					if (strpos($sql, "'$key'") !== false) {
						$sql = str_replace("'$key'", "'" . $escaped . "'", $sql);
					} else {
						$sql = str_replace($key, "'" . $escaped . "'", $sql);
					}
				}
			}

			$query = @sybase_query($sql, $this->db);

			if ($query === false) {
				$sybError = sybase_get_last_message();

				// Detect tempdb / disk allocation failure
				if (stripos($sybError, 'allocate disk space') !== false) {
					$errorMsg = 'Transaction Failed: ' . $sybError;
				} else {
					$errorMsg = 'Database Error: ' . $sybError;
				}
				error_log($errorMsg . ' | SQL: ' . $sql);
			
				header('Location: /hris/error-page/server-error.php?error=' .
					urlencode($errorMsg) .
					'&current_page=' .
					urlencode($_SERVER['REQUEST_URI'])
				);
				logs_message('ERROR', $errorMsg, 500 );
				exit;
			}

			while ($row = sybase_fetch_assoc($query)) {
				$data[] = $row;
			}

			sybase_free_result($query);
			return $data;
		}

	}



} catch (ErrorException $e) {
	
	header('Location: /hris/error-page/server-error.php?error=' . urlencode($e->getMessage()) . '&current_page=' . urlencode($_SERVER['REQUEST_URI']));
	logs_message('ERROR', $e->getMessage(), 500 );
	exit();
}
