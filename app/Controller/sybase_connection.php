 <?php

    require "../config.php";


    class SybaseConnect
    {
        private static $instance = null;
        private $conn;

        private function __construct($source)
        {
            $this->conn = sybase_connect($source, SYBASE_DB_USER, SYBASE_DB_PASSWORD);
            if (!$this->conn) {
                die("Connection failed.");
            }

            if (!sybase_select_db(SYBASE_DB_NAME, $this->conn)) {
                die("Database selection failed.");
            }
        }

        public static function get_instance($source)
        {
            if (!self::$instance) {
                self::$instance = new SybaseConnect($source);
            }

            return self::$instance;
        }

        public function get_connection()
        {
            return $this->conn;
        }
    }

    final class SybaseSql
    {
        private $source;
        private $db;

        public function __construct($source)
        {
            $this->source = $source;
            $instance = SybaseConnect::get_instance($this->source);
            $this->db = $instance->get_connection();
        }

        function __destruct()
        {
            $this->db = null;
        }

        public function begin_transaction()
        {
            return sybase_query("BEGIN TRANs", $this->db);
        }

        public function commit()
        {
            return sybase_query("COMMIT TRANs", $this->db);
        }

        public function rollback()
        {
            return sybase_query("ROLLBACK TRANs", $this->db);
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
            trigger_error("Transaction Failed: " . " SQL: $sql in " . __FILE__ . " on line " . __LINE__ . ": " . sybase_get_last_message(), E_USER_ERROR);
            return false;
        }

        public function query($sql, $sql_parms = array())
        {
            $data = array();
            if (!$this->db) return $data;

            // Substitute parameters safely
            if (!empty($sql_parms)) {
                foreach ($sql_parms as $key => $value) {
                    $escaped = str_replace("'", "''", $value); // escape single quotes

                    if (strpos($sql, "'$key'") !== false) {
                        // Placeholder is already quoted in SQL
                        $sql = str_replace("'$key'", "'" . $escaped . "'", $sql);
                    } else {
                        // Not quoted in SQL, add quotes for strings
                        if (is_numeric($value)) {
                            $sql = str_replace($key, "'" . $value . "'", $sql);
                        } else {
                            $sql = str_replace($key, "'" . $escaped . "'", $sql);
                        }
                    }
                }
            }

            $query = sybase_query($sql, $this->db);
            if (!$query) {
                trigger_error("Transaction Failed: " . sybase_get_last_message(), E_USER_ERROR);
                // " SQL: $sql in " . __FILE__ . " on line " . __LINE__,
                return false;
            }

            if (!$query) return false;
            while ($row = sybase_fetch_assoc($query)) {
                $data[] = $row;
            }

            sybase_free_result($query);
            return $data;
        }
    }



    class ADMSConnect
    {
        private static $instance = null;
        private $conn;

        private function __construct($source)
        {

            // echo $source;
            $this->conn = new PDO($source, ADMS_USER, ADMS_PASSWORD);
            $this->conn->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);
        }

        public static function get_instance($source)
        {
            if (!self::$instance) {
                self::$instance = new ADMSConnect($source);
            }

            return self::$instance;
        }

        public function get_connection()
        {
            return $this->conn;
        }
    }

    final class ADMSODBCSql
    {

        private $source;
        private $db;

        public function __construct($source)
        {
            $this->source = $source;
            $instance = ADMSConnect::get_instance($this->source);
            $this->db = $instance->get_connection();
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }

        function __destruct()
        {
            $this->db = null;
        }

        public function execute($sql, $sql_parms)
        {
            if ($this->db == null) {
                return;
            }
            $smt = $this->db->prepare($sql);
            $smt->execute($sql_parms);

            $smt = null;
        }

        public function begin_transaction()
        {
            $this->db->beginTransaction();
        }

        public function commit()
        {
            $this->db->commit();
        }

        public function rollback()
        {
            $this->db->rollback();
        }

        public function query($sql, $sql_parms = array())
        {
            $instance = ADMSConnect::get_instance($this->source);
            $ldb = $instance->get_connection();

            if ($ldb == null) {
                return array();
            }

            $query = null;

            if (empty($sql_parms)) {
                $query = $ldb->query($sql);
            } else {
                $query = $ldb->prepare($sql);
                $query->execute($sql_parms);
            }

            $data = $query->fetchAll(PDO::FETCH_ASSOC);

            $query = null;
            $ldb = null;

            return $data;
        }
    }



    //POPULATING DATA
    class getData
    {
        private $connection;
        private $source;

        function __construct($source)
        {
            $this->source = $source;
            $this->connection = new SybaseSql($this->source);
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


        public function getEmployeeContact($employee_id)
        {
            $sql = "SELECT DISTINCT
                    MAX(cm.country_code) AS country_code,
                    MAX(cm.contact_no) AS contact_no
                FROM party_contact_mechanism pcm
                LEFT JOIN contact_mechanism cm
                ON pcm.con_mech_id = cm.con_mech_id
                WHERE pcm.party_id = :emp_id";

            return $this->connection->query($sql, array(':emp_id' => $employee_id));
        }


        // FOR EXAMPLE I HAVE THIS KIND OF PARAMER party_id = :emp_id BUT THIS PARAMTER TYPE IS A STRING THEN WHY IT WONT FETCH, IT MUST BE FLEXIBLE
        public function getEmployeeUserLogins($emp_id)
        {

            try {

                $this->connection->begin_transaction();

                $sql = "SELECT  * FROM user_logins WHERE party_id = :emp_id";
                $params = array(
                    ':emp_id' => $emp_id,
                );

                $data = $this->connection->query($sql, $params);

                $this->connection->commit();

                return $data;
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed. ' . $e->getMessage();
            }
        }


        public function getEmployeeDayoff($off_id)
        {

            try {

                $this->connection->begin_transaction();

                $sql = "SELECT  * FROM day_off WHERE off_id = CONVERT(INT, :off_id)";
                $params = array(
                    ':off_id' => $off_id,
                );

                $data = $this->connection->query($sql, $params);

                $this->connection->commit();

                return $data;
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed. ' . $e->getMessage();
            }
        }



        // here is my example query
        public function insert_memos($data_arr)
        {
            try {
                $this->connection->begin_transaction();

                $sql = "INSERT INTO memos (party_id, emp_party_id, memo_id, memo_name, description, filename_loc) VALUES (:party_id, :emp_id, :memo_id, :memo_name, :memo_desc, :memo_file_loc)";

                $params = array(
                    ':party_id'      => $data_arr['party_id'],
                    ':emp_id'        => $data_arr['emp_id'],
                    ':memo_id'       => $data_arr['memo_id'],
                    ':memo_name'     => $data_arr['memo_name'],
                    ':memo_desc'     => $data_arr['memo_desc'],
                    ':memo_file_loc' => $data_arr['memo_file_loc'],
                );

                $this->connection->execute($sql, $params);

                $this->connection->commit();

                return '1|Transaction Completed';
            } catch (Exception $e) {
                $this->connection->rollback();
                return '0|Transaction Failed. ' . $e->getMessage();
            }
        }

        public function update_memo($data_arr)
        {
            try {
                $this->connection->begin_transaction();
                $stmt_query = "UPDATE memos SET memo_name = :memo_name, description = :memo_desc WHERE emp_party_id = :emp_id";
                $stmt_params = array(
                    ':memo_name' => $data_arr['memo_name'],
                    ':memo_desc' => $data_arr['memo_desc'],
                    ':emp_id' => $data_arr['emp_id'],
                );

                $this->connection->execute($stmt_query, $stmt_params);
                $this->connection->commit();
                return '1|Transaction Completed ';
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction ';
            }
        }

        public function get_person($id)
        {
            try {
                $this->connection->begin_transaction();
                $stmt_query = "SELECT * FROM employee JOIN party ON party.party_id = employee.party_id WHERE party.party_id = :party_id";
                $arr_parms = array(':party_id' => $id);

                $data = $this->connection->query($stmt_query, $arr_parms);
                $this->connection->commit();
                if (empty($data)) {
                    return;
                }
                return $data[0];
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }

        public function get_party()
        {
            try {
                $this->connection->begin_transaction();
                $stmt_query = "SELECT * FROM party";
                $data = $this->connection->query($stmt_query, array());
                $this->connection->commit();
                if (empty($data)) {
                    return;
                }
                return $data[0];
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }

        private function generate_bio_id()
        {
            $statement = $this->connection->query("SELECT MAX(bio_id) as max_biod_id FROM company_employees");
            $next_key = "";
            $next_int = 0;

            if (empty($statement)) {
                return "000000001";
            } else {
                $max_no = $statement[0]["max_biod_id"];
                $next_int = $max_no + 1;
                $next_key = substr("000000000", 0, 9 - strlen($next_int . "")) . $next_int;
            }

            return $next_key;
        }

        public function generate_primary_key()
        {
            $statement = $this->connection->query("SELECT MAX(party_id) as max_party_id FROM party");
            $next_key = "";
            $next_int = 0;

            if (empty($statement)) {
                return "00000001";
            } else {
                $max_no = $statement[0]["max_party_id"];
                $next_int = $max_no + 1;
                $next_key = substr("00000000", 0, 8 - strlen($next_int . "")) . $next_int;
            }

            return $next_key;
        }


        public function add_new_employee($data_party_array, $data_emp_array)
        {
            try {

                $this->connection->begin_transaction();

                $stmt_query = "INSERT INTO party (party_id,tax_id,last_name,first_name,middle_name,personal_title,suffix,nickname,sex,birthdate,prev_lastname,sss_no,phic_no,hdmf_no,rec_status) VALUES (:party_id,:tax_id,:last_name,:first_name,:middle_name,:personal_title,:suffix,:nickname,:sex,:birthdate,:prev_lastname,:sss_no,:phic_no,:hdmf_no,:rec_status)";
                $stmt_param_arr = array(
                    ':party_id' => $data_party_array['emp_party_id'],
                    ':tax_id' => $data_party_array['tax_id'],
                    ':last_name' => $data_party_array['last_name'],
                    ':first_name' => $data_party_array['first_name'],
                    ':middle_name' => $data_party_array['middle_name'],
                    ':personal_title' => $data_party_array['personaltitle'],
                    ':suffix' => $data_party_array['suffix'],
                    ':nickname' => $data_party_array['nickname'],
                    ':sex' => $data_party_array['sex'],
                    ':birthdate' => $data_party_array['birthdate'],
                    ':prev_lastname' => $data_party_array['prevlastname'],
                    ':sss_no' => $data_party_array['sssno'],
                    ':phic_no' => $data_party_array['phicno'],
                    ':hdmf_no' => $data_party_array['hdmfno'],
                    ':rec_status' => $data_party_array['rec_status']
                );
                $this->connection->execute($stmt_query, $stmt_param_arr);

                $stmt_query_emp = "INSERT INTO employee (party_id,employee_code,status_remarks) VALUES (:partyid,:empcode,:status_remarks)";
                $stmt_param_emp_arr = array(
                    ':partyid' => $data_emp_array['emp_party_id'],
                    ':empcode' => $data_emp_array['empcode'],
                    ':status_remarks' => $data_emp_array['status_remarks']
                );

                $this->connection->execute($stmt_query_emp, $stmt_param_emp_arr);
                $this->connection->commit();
                return '1|Successful! Employee has been successfully added.';
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }

        public function add_new_employee_company_detail($emp_comp_detail)
        {
            try {

                $this->connection->begin_transaction();

                $bio_id = $this->generate_bio_id();
                // $bio_id = '00';
                $stmt_query_empdetail = "INSERT INTO company_employees (party_id, emp_party_id, bio_id, from_date, rec_status, designation, hired_date, emp_status, punching, regularization_date, civil_status, gen_status, probationary_date, holiday_pay) VALUES (:compartyid, :empid, :bioid, :fromdate, :recstatus, :designation, :hired_date, :emp_status, :punching, :regularization_date, :civil_status, :gen_status, :probationary_date, :holiday_pay)";
                $stmt_param_arr = array(
                    ':compartyid' => $emp_comp_detail['party_id'],
                    ':empid' => $emp_comp_detail['emp_party_id'],
                    ':bioid' => $bio_id,
                    ':fromdate' => $emp_comp_detail['from_date'],
                    ':recstatus' => $emp_comp_detail['rec_status'],
                    ':designation' => $emp_comp_detail['designation'],
                    ':hired_date' => $emp_comp_detail['hired_date'],
                    ':emp_status' => $emp_comp_detail['emp_status'],
                    ':punching' => $emp_comp_detail['punching'],
                    ':regularization_date' => $emp_comp_detail['regularization_date'],
                    ':civil_status' => $emp_comp_detail['civil_status'],
                    ':gen_status' => $emp_comp_detail['gen_status'],
                    ':probationary_date' => $emp_comp_detail['probationary_date'],
                    ':holiday_pay' => $emp_comp_detail['holiday_pay']
                );

                $this->connection->execute($stmt_query_empdetail, $stmt_param_arr);
                $this->connection->commit();
                return '1|Successful! Employee has been successfully added.|' . $bio_id;
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }


        //GET MAX GPR OR TRACE NO.
        public function get_max_gpr_no()
        {


            $statement = $this->connection->query("SELECT MAX(gpr_no) as traceno FROM gen_payslip_request");
            $next_key = "";
            $next_int = 0;

            if (empty($statement)) {
                return "000000000001";
            } else {
                $max_no = $statement[0]["traceno"];
                $next_int = $max_no + 1;
                $next_key = substr("00000000", 0, 12 - strlen($next_int . "")) . $next_int;
            }

            return $next_key;
        }
        public function add_generate_payslip_request($gprno, $compartyid, $currentdate, $branchid, $deptid, $subdeptno, $emppartyid, $payslipdate, $cutofffromdate, $cutoffthrudate, $dayno, $freqcd, $schedid, $remarks, $usepartyid)
        {

            try {

                $this->connection->begin_transaction();
                $status = 'RDY';
                $gpr_dtl_no = 1;
                $stmt = "INSERT INTO gen_payslip_request (gpr_no, com_party_id, request_date,branch_id, dept_id, sub_dept_no, emp_party_id, payslip_date, cutoff_fromdate, cutoff_thrudate,day_no,freq_cd, sched_id, remarks,requested_by, status ) VALUES
            (:gprno, :compartyid, :currentdate, :branchid, :deptid, :subdeptno, :emppartyid, :payslipdate, :cutofffromdate, :cutoffthrudate, :dayno, :freqcd, CONVERT(INT, :schedid), :remarks,:usepartyid, :status)";

                $stmt_parm_array = array(
                    ':gprno' => $gprno,
                    ':compartyid' => $compartyid,
                    ':currentdate' => $currentdate,
                    ':branchid' => $branchid,
                    ':deptid' => $deptid,
                    ':subdeptno' => $subdeptno,
                    ':emppartyid' => $emppartyid,
                    ':payslipdate' => $payslipdate,
                    ':cutofffromdate' => $cutofffromdate,
                    ':cutoffthrudate' => $cutoffthrudate,
                    ':dayno' => $dayno,
                    ':freqcd' => $freqcd,
                    ':schedid' => $schedid,
                    ':remarks' => $remarks,
                    ':usepartyid' => $usepartyid,
                    ':status' => $status,
                );

                $this->connection->execute($stmt, $stmt_parm_array);

                $this->connection->commit();

                return '1|Transaction Completed';

                // $this->add_gen_payslip_req_dtl($gprno, $compartyid, $gpr_dtl_no, $currentdate, $status, $remarks);
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }


        public function add_employee_department($company_id, $emp_id, $dept_id, $dept_date)
        {

            try {
                $this->connection->begin_transaction();

                $query = "INSERT INTO comp_emp_dept (party_id,emp_party_id,dept_id,from_date,rec_status) VALUES ('$company_id','$emp_id','$dept_id','$dept_date','1')";

                $this->connection->execute($query, array());

                $this->connection->commit();

                return '1|Transaction Completed';
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }


        public function insert_company_applicants($data_array)
        {
            try {
                $this->connection->begin_transaction();


                $stmt_query_1 = "INSERT INTO party (party_id, first_name, last_name, email_add) VALUES (:party_id,:firstname, :lastname, :email_address)";
                $stmt_param_arr_1 = array(
                    ':party_id' => $data_array['emp_party_id'],
                    ':firstname' => $data_array['empfirstname'],
                    ':lastname' => $data_array['emplastname'],
                    ':email_address' => $data_array['email_add']
                );

                $this->connection->execute($stmt_query_1, $stmt_param_arr_1);

                $stmt_query_2 = "INSERT INTO applicants (party_id, applicant_code, applicant_status, rec_status) VALUES (:party_id, :applicant_code, :applicant_status, :rec_status)";

                $this->connection->execute($stmt_query_2, array(
                    ':party_id' => $data_array['emp_party_id'],
                    ':applicant_code' => $data_array['applicant_code'],
                    ':applicant_status' => $data_array['applicant_status'],
                    ':rec_status' => $data_array['app_rec_status'],
                ));

                $stmt_query_3 = "INSERT INTO company_applicants ( party_id,
                        app_party_id,
                        date_applied,
                        source_of_application,
                        is_resume_att,
                        is_cover_letter_sub,
                        other_docs,
                        recruiter_assigned,
                        initial_screen_status,
                        phone_interv_sched,
                        tech_interv_sched,
                        assessment_test_status,
                        overall_interv_score,
                        final_status,
                        offer_extended,
                        offer_extended_text,
                        offer_accepted,
                        offer_accepted_text,
                        start_date,
                        recruiters_comment,
                        hiring_manager_feedback,
                        next_step )
                    VALUES (:party_id,:app_party_id,:date_applied,:source_of_application,:is_resume_att,:is_cover_letter_sub,:other_docs,:recruiter_assigned,:initial_screen_status,:phone_interv_sched,:tech_interv_sched,:assessment_test_status,:overall_interv_score,:final_status, :offer_extendeds, :offer_extended_texts, :offer_accepteds, :offer_accepted_texts, :start_dates, :recruiters_comments, :hiring_manager_feedbacks, :next_steps)";

                $stmt_param_arr_3 = array(
                    ':party_id' => $data_array['company_id'],
                    ':app_party_id' => $data_array['emp_party_id'],
                    ':date_applied' => $data_array['date_applied'],
                    ':source_of_application' => $data_array['source_of_application'],
                    ':is_resume_att' => $data_array['is_resume_att'],
                    ':is_cover_letter_sub' => $data_array['is_cover_letter_sub'],
                    ':other_docs' => $data_array['other_docs'],
                    ':recruiter_assigned' => $data_array['recruiter_assigned'],
                    ':initial_screen_status' => $data_array['initial_screen_status'],
                    ':phone_interv_sched' => $data_array['phone_interv_sched'],
                    ':tech_interv_sched' => $data_array['tech_interv_sched'],
                    ':assessment_test_status' => $data_array['assessment_test_status'],
                    ':overall_interv_score' => $data_array['overall_interv_score'],
                    ':final_status' => $data_array['final_status'],
                    ':offer_extendeds' => $data_array['offer_extended'],
                    ':offer_extended_texts' => $data_array['offer_extended_text'],
                    ':offer_accepteds' => $data_array['offer_accepted'],
                    ':offer_accepted_texts' => $data_array['offer_accepted_text'],
                    ':start_dates' => $data_array['start_date'],
                    ':recruiters_comments' => $data_array['recruiters_comment'],
                    ':hiring_manager_feedbacks' => $data_array['hiring_manager_feedback'],
                    ':next_steps' => $data_array['next_step']
                );

                $this->connection->execute($stmt_query_3, $stmt_param_arr_3);


                $this->connection->commit();

                return '1|Transaction Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }

        public function update_company_applicants($data_array)
        {
            try {
                $this->connection->begin_transaction();

                $stmt_query_1 = "UPDATE party SET first_name = :empfirstname, last_name = :emplastname, email_add = :email_address WHERE party_id = :emp_party_id";

                $this->connection->execute($stmt_query_1, array(
                    ':emp_party_id' => $data_array['emp_party_id'],
                    ':empfirstname' => $data_array['empfirstname'],
                    ':emplastname' => $data_array['emplastname'],
                    ':email_address' => $data_array['email_add']
                ));


                $smst_query_2 = "UPDATE applicants SET applicant_code = :applicant_codes, applicant_status = :app_status, rec_status = :rec_status WHERE party_id = :party_id";

                $this->connection->execute($smst_query_2, array(
                    ':party_id' => $data_array['emp_party_id'],
                    ':applicant_codes' => $data_array['applicant_code'],
                    ':app_status' => $data_array['applicant_status'],
                    ':rec_status' => $data_array['app_rec_status']
                ));



                $stmt_query_3 = "UPDATE company_applicants SET
                        date_applied = :date_applied,
                        source_of_application = :source_of_application,
                        is_resume_att = :is_resume_att,
                        is_cover_letter_sub = :is_cover_letter_sub,
                        other_docs = :other_docs,
                        recruiter_assigned = :recruiter_assigneds,
                        initial_screen_status = :initial_screen_statuses,
                        phone_interv_sched = :phone_interv_scheds,
                        tech_interv_sched = :tech_interv_scheds,
                        assessment_test_status = :assessment_test_statuses,
                        overall_interv_score = :overall_interv_scores,
                        final_status = :final_statuses,
                        offer_extended = :offer_extendeds,
                        offer_extended_text = :offer_extended_texts,
                        offer_accepted = :offer_accepteds,
                        offer_accepted_text = :offer_accepted_texts,
                        start_date = :start_dates,
                        recruiters_comment = :recruiters_comments,
                        hiring_manager_feedback = :hiring_manager_feedbacks,
                        next_step = :next_steps
                WHERE party_id = :company_id and app_party_id = :emp_party_id";

                $stmt_param_arr_3 = array(
                    ':company_id' => $data_array['company_id'],
                    ':emp_party_id' => $data_array['emp_party_id'],
                    ':date_applied' => $data_array['date_applied'],
                    ':source_of_application' => $data_array['source_of_application'],
                    ':is_resume_att' => $data_array['is_resume_att'],
                    ':is_cover_letter_sub' => $data_array['is_cover_letter_sub'],
                    ':other_docs' => $data_array['other_docs'],
                    ':recruiter_assigneds' => $data_array['recruiter_assigned'],
                    ':initial_screen_statuses' => $data_array['initial_screen_status'],
                    ':phone_interv_scheds' => $data_array['phone_interv_sched'],
                    ':tech_interv_scheds' => $data_array['tech_interv_sched'],
                    ':assessment_test_statuses' => $data_array['assessment_test_status'],
                    ':overall_interv_scores' => $data_array['overall_interv_score'],
                    ':final_statuses' => $data_array['final_status'],
                    ':offer_extendeds' => $data_array['offer_extended'],
                    ':offer_extended_texts' => $data_array['offer_extended_text'],
                    ':offer_accepteds' => $data_array['offer_accepted'],
                    ':offer_accepted_texts' => $data_array['offer_accepted_text'],
                    ':start_dates' => $data_array['start_date'],
                    ':recruiters_comments' => $data_array['recruiters_comment'],
                    ':hiring_manager_feedbacks' => $data_array['hiring_manager_feedback'],
                    ':next_steps' => $data_array['next_step']
                );


                $this->connection->execute($stmt_query_3, $stmt_param_arr_3);


                $this->connection->commit();

                return '1|Transaction Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }


        public function get_company_applicants($company_id, $rec_status)
        {

            try {
                // $this->connection->begin_transaction();
                $stmt_query = "SELECT p.first_name, p.last_name, ca.*, a.* FROM company_applicants ca
                    LEFT JOIN applicants a ON ca.app_party_id = a.party_id
                    LEFT JOIN party p ON a.party_id = p.party_id
                    where ca.party_id = :company_id and a.rec_status = :rec_status";
                $data = $this->connection->query($stmt_query, array(':company_id' => $company_id, ':rec_status' => $rec_status));
                // $this->connection->commit();
                return $data;
            } catch (Exception $e) {
                $this->connection->rollback();
                return '0|Transaction Failed' . $e->getMessage();
            }
        }

        private function generate_address_id()
        {
            $statement = $this->connection->query("SELECT MAX(address_id) as max_address_id FROM address");
            $next_key = "";
            $next_int = 0;

            if (empty($statement)) {
                return "00000001";
            } else {
                $max_no = $statement[0]["max_address_id"];
                $next_int = $max_no + 1;
                $next_key = substr("00000000", 0, 8 - strlen($next_int . "")) . $next_int;
            }

            return $next_key;
        }

        public function insert_contact_mechanism($data_array)
        {
            try {
                $this->connection->begin_transaction();

                $contact_mech_id = $this->generate_con_mech_id();
                //add contact_mechanism
                $query = "INSERT contact_mechanism (con_mech_id, type_code, country_code,contact_no) VALUES (:con_id, :t_code, :c_code, :con)";
                $param = array(
                    ':con_id' => $contact_mech_id,
                    ':t_code' => 1,
                    ':c_code' => $data_array['country_code'],
                    ':con' => $data_array['contact_no'],

                );
                $this->connection->execute($query, $param);

                //add party_contact_mechanism
                $query = "INSERT party_contact_mechanism (party_id, con_mech_id, seq_no, from_date, status_remarks) VALUES (:pid, :con_id, CONVERT(INT,:seq_no), :fdate, :stat_rem)";
                $param = array(
                    ':pid' => $data_array['emp_party_id'],
                    ':con_id' => $contact_mech_id,
                    ':seq_no' => 1,
                    ':fdate' => $data_array['curr_date'],
                    ':stat_rem' => 1,

                );
                $this->connection->execute($query, $param);
                $this->connection->commit();
                return '1|Transaction Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }


        public function update_contact_mechanism($data_array)
        {
            try {
                $this->connection->begin_transaction();

                // update contact_mechanism
                $stmt_query_4 = "UPDATE contact_mechanism SET country_code = :c_code, contact_no = :c_no WHERE con_mech_id = :con_mech_id";

                $stmt_param_arr_4 = array(
                    ':con_mech_id' => $data_array['con_mech_id'],
                    ':c_code' => $data_array['country_code'],
                    ':c_no' => $data_array['contact_no']
                );

                $this->connection->execute($stmt_query_4, $stmt_param_arr_4);

                $stmt_query_4 = "UPDATE party_contact_mechanism SET country_code = :c_code, contact_no = :c_no WHERE party_id = :emp_id and con_mech_id = :con_mech_id";

                $stmt_param_arr_4 = array(
                    ':emp_id' => $data_array['emp_party_id'],
                    ':con_mech_id' => $data_array['con_mech_id'],
                    ':c_code' => $data_array['country_code'],
                    ':c_no' => $data_array['contact_no']
                );

                $this->connection->execute($stmt_query_4, $stmt_param_arr_4);
                $this->connection->commit();
                return '1|Transaction Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }

        public function insert_company_applicants_party_address($data_array)
        {
            try {
                //add address
                $address = $data_array['applicant_address'];
                $address_id = $this->generate_address_id();

                // Check if string length is greater than 100
                if (strlen($address) > 100) {
                    $address_line1 = substr($address, 0, 100);  // First 100 characters
                    $address_line2 = substr($address, 100); // Remaining characters
                } else {
                    $address_line1 = $address; // If less than 100, keep it as is
                    $address_line2 = ''; // No remaining part
                }

                $query = "INSERT address (address_id, address_type_code, address_line1, address_line2) VALUES (:add_id, :addtype_code, :add1, :add2 )";
                $param = array(
                    ':add_id' => $address_id,
                    ':addtype_code' => 1,
                    ':add1' => $address_line1,
                    ':add2' => $address_line2,

                );
                $this->connection->execute($query, $param);

                //add party_address
                $query = "INSERT party_address (party_id, address_id, seq_no, from_date, status_remarks) VALUES (:pid, :add_id, CONVERT(INT, :seq_no), :fdate, :stat_rem)";
                $param = array(
                    ':pid' => $data_array['emp_party_id'],
                    ':add_id' => $address_id,
                    ':seq_no' => 1,
                    ':fdate' => $data_array['curr_date'],
                    ':stat_rem' => 1,
                );
                $this->connection->execute($query, $param);

                return '1|Transaction Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }

        public function update_company_applicants_party_address($data_array)
        {
            try {
                //add address
                $address = $data_array['applicant_address'];
                $address_id = $data_array['address_id'];

                // Check if string length is greater than 100
                if (strlen($address) > 100) {
                    $address_line1 = substr($address, 0, 100);  // First 100 characters
                    $address_line2 = substr($address, 100); // Remaining characters
                } else {
                    $address_line1 = $address; // If less than 100, keep it as is
                    $address_line2 = ''; // No remaining part
                }

                $query = "UPDATE address SET address_line1 = :add1, address_line2 = :add2 WHERE address_id = :add_id";
                $param = array(
                    ':add_id' => $address_id,
                    ':add1' => $address_line1,
                    ':add2' => $address_line2,

                );
                $this->connection->execute($query, $param);

                return '1|Transaction Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }

        public function app_overtim1e($partyid, $emp_party_id, $date_now, $overtimedate, $mins, $newtimein, $newtimeout, $remarks, $status)
        {
            $instance = ODBCConnect::get_instance($this->source);
            $db = $instance->get_connection();
            if ($db == null) {
                return;
            }

            $sql = "INSERT INTO com_emp_overtime_app (party_id, emp_party_id , date_applied , ot_date , mins , time_in , tiem_out , remarks , status) VALUES (:party_id , :emp_party_id , :date_now , :overtimedate , convert(int,:mins) , :timein , :timeout , :remarks ,:status)";
            $smt = $db->prepare($sql);

            if ($smt->execute(array(':party_id' => $partyid, ':emp_party_id' => $emp_party_id, ':date_now' => $date_now, ':overtimedate' => $overtimedate, ':mins' => $mins, ':timein' => $newtimein, ':timeout' => $newtimeout, ':remarks' => $remarks, ':status' => $status))) {
                return 1;
            } else {
                return 0;
            }
        }

        public function app_overtime($data_array)
        {
            try {
                $this->connection->begin_transaction();
                //add party_address
                $query = "INSERT INTO com_emp_overtime_app (party_id, emp_party_id , date_applied , ot_date , mins , time_in , tiem_out , remarks , status) VALUES (:party_id , :emp_party_id, :date_now ,:overtimedate , CONVERT(INT,:mins) , :timein , :timeout , :remarks ,:status)";
                $param = array(
                    ':party_id' => $data_array['company_id'],
                    ':emp_party_id' => $data_array['emp_party_id'],
                    ':date_now' => $data_array['date_now'],
                    ':overtimedate' => $data_array['overtimedate'],
                    ':mins' => $data_array['ot_mins'],
                    ':timein' => $data_array['timein'],
                    ':timeout' => $data_array['timeout'],
                    ':remarks' => $data_array['remarks'],
                    ':status' => $data_array['status'],
                );
                $data = $this->connection->execute($query, $param);

                $this->connection->commit();

                return $data ? 1 : 0;
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }

        public function get_deduction_list_by_company($company_id)
        {


            try {
                // BEGIN TRANSACTION

                $this->connection->begin_transaction();
                $stmt = "SELECT * FROM deduction JOIN company_deduction ON deduction.deduction_id = company_deduction.deduction_id WHERE company_deduction.party_id = :comp_id ORDER BY ded_code ASC";
                $stmt_param_array = array(':comp_id' => $company_id);

                $data = $this->connection->query($stmt, $stmt_param_array);

                $this->connection->commit();

                return $data;
            } catch (PDOException $th) {
                $this->connection->rollBack();
                return '0|Transaction Failed' . $th;
            }
        }

        //SERVICE CHARGE
        public function get_emp_service_charge_slip($company_id, $emp_id, $datefrom, $datethru)
        {

            try {

                $this->connection->begin_transaction();

                $stmt = "SELECT sc_date, sc_amount_per_share, sc_amount FROM sc_per_employee WHERE party_id = :company_id
                        AND emp_party_id = :emp_id
                        AND sc_date >= :datefrom
                        AND sc_date <= :datethru";
                $stmt_param_arr = array(
                    ':company_id' => $company_id,
                    ':emp_id' => $emp_id,
                    ':datefrom' => $datefrom,
                    ':datethru' => $datethru
                );
                $data = $this->connection->query($stmt, $stmt_param_arr);

                $this->connection->commit();

                return $data;
            } catch (PDOException $e) {
                $this->connection->rollback();
                return "0|Transaction Failed " . $e->getMessage();
            }
        }

        public function get_employee_attendance_bydate($company_id, $date_from, $date_thru)
        {
            try {


                $this->connection->begin_transaction();

                $stmt = "SELECT DISTINCT
                            ce.party_id,
                            ce.emp_party_id,
                            ea.in1,
                            ea.in2,
                            s.in1,
                            p.first_name,
                            p.last_name,
                        CASE
                            WHEN (
                                (
                                    SELECT
                                        COALESCE(SUM(CASE WHEN cet.is_tardy = '1' THEN cet.mins ELSE 0 END), 0)
                                    FROM com_emp_tardiness cet
                                    WHERE cet.party_id = :party_id
                                    AND cet.date_tardy BETWEEN :fromdate AND :thrudate
                                    AND cet.emp_party_id = ce.emp_party_id
                                ) = 0
                            ) THEN
                                CASE WHEN ea.in1 > s.in1 THEN 'Duty'
                                    ELSE 'Late'
                                END
                            ELSE 'Late'
                        END AS status,
                        (
                            SELECT
                                COALESCE(SUM(CASE WHEN cet.is_tardy = '1' THEN cet.mins ELSE 0 END), 0)
                            FROM com_emp_tardiness cet
                            WHERE cet.party_id = :party_id
                            AND cet.date_tardy BETWEEN :fromdate AND :thrudate
                            AND cet.emp_party_id = ce.emp_party_id
                        )  tardy_min,
                        (
                            SELECT COALESCE(SUM(CASE WHEN cet.is_tardy = '0' THEN cet.mins ELSE 0 END), 0) FROM com_emp_tardiness cet
                            WHERE cet.party_id = :party_id
                            AND cet.date_tardy BETWEEN :fromdate AND :thrudate
                            AND cet.emp_party_id = ce.emp_party_id
                        )  undertime_min,
                        (
                            SELECT DATEDIFF(HOUR, s.in1, ea.in1) FROM com_emp_shift ces
                            INNER JOIN shift s ON ces.shift_id = s.shift_id
                            WHERE ces.party_id = :party_id
                            AND ces.emp_party_id = ce.emp_party_id
                            AND ces.rec_status = '1'
                        )  realtime_min
                    FROM company_employees ce
                    INNER JOIN
                        com_emp_shift ces ON ce.party_id = ces.party_id AND ce.emp_party_id = ces.emp_party_id and ces.rec_status = '1'
                    LEFT JOIN
                        shift s ON ces.shift_id = s.shift_id
                    LEFT JOIN party p
                        ON ce.emp_party_id = p.party_id
                    LEFT JOIN emp_attendance ea
                        ON ce.party_id = ea.party_id
                        AND ce.emp_party_id = ea.emp_party_id
                    WHERE ce.party_id = :party_id
                    AND ea.att_date BETWEEN :fromdate AND :thrudate
                    AND ce.rec_status = '1'
                    AND ce.emp_status = 'Regular' ORDER BY s.in1 desc
                ";
                $stmt_param_arr = array(
                    ':party_id' => $company_id,
                    ':fromdate' => $date_from,
                    ':thrudate' => $date_thru
                );
                $data = $this->connection->query($stmt, $stmt_param_arr);

                $this->connection->commit();

                return $data;
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return "0|Transaction Failed " . $e->getMessage();
            }
        }

        public function update_employee_access_type($data_array)
        {
            try {
                $this->connection->begin_transaction();

                // update contact_mechanism
                $stmt_query_4 = "UPDATE user_logins SET user_type = CONVERT(INT, :user_type) WHERE party_id = :emp_id";

                $stmt_param_arr_4 = array(
                    ':emp_id' => $data_array['emp_party_id'],
                    ':user_type' => $data_array['user_access_type'],
                );

                $this->connection->execute($stmt_query_4, $stmt_param_arr_4);

                $this->connection->commit();
                return '1|Transaction Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }

        public function get_employee_user_access_type()
        {

            try {

                $this->connection->begin_transaction();

                $stmt = "SELECT * FROM user_login_type";
                $stmt_param_arr = array();
                $data = $this->connection->query($stmt, $stmt_param_arr);

                $this->connection->commit();

                return $data;
            } catch (PDOException $e) {
                $this->connection->rollback();
                return "0|Transaction Failed " . $e->getMessage();
            }
        }



        public function get_company_device_serial_no($company_id)
        {
            try {
                $stmt = "SELECT * FROM company_device WHERE party_id = :company_id";
                $stmt_arr_param = array(
                    ':company_id' => $company_id
                );
                $data = $this->connection->query($stmt, $stmt_arr_param);
                return $data;
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return "0|Transaction Failed " . $e->getMessage();
            }
        }


        public function get_stat_schedule_by_company_id($company_id)
        {
            try {

                $this->connection->begin_transaction();

                $stmt = "SELECT * FROM com_stat_ded_sched csds LEFT JOIN stat_schedule st ON csds.sched_id = st.sched_id WHERE csds.party_id = :company_id AND csds.rec_status = :status";
                $data = $this->connection->query($stmt, array(
                    ':company_id' => $company_id,
                    ':status' => '1'
                ));

                if (empty($data)) {
                    $this->connection->rollback();
                    return '0|No Statutory Schedule Found';
                }

                $this->connection->commit();

                return $data;
            } catch (PDOException $th) {
                $this->connection->rollback();
                return '0|Transaction Failed: ' . $th->getMessage();
            }
        }



        public function generate_training_id()
        {
            $statement = $this->connection->query("SELECT MAX(training_id) as training_id FROM training");
            $next_key = "";
            $next_int = 0;

            if (empty($statement)) {
                return "1";
            } else {
                $max_no = $statement[0]["training_id"];
                $next_int = $max_no + 1;
                $next_key = substr("0", 0, 1 - strlen($next_int . "")) . $next_int;
            }

            return $next_key;
        }

        public function generate_sched_id()
        {
            $statement = $this->connection->query("SELECT MAX(sched_id) as sched_id FROM scheduled_trainings");
            $next_key = "";
            $next_int = 0;

            if (empty($statement)) {
                return "1";
            } else {
                $max_no = $statement[0]["sched_id"];
                $next_int = $max_no + 1;
                $next_key = substr("0", 0, 1 - strlen($next_int . "")) . $next_int;
            }

            return $next_key;
        }



        public function get_training_by_company_id($company_id)
        {
            try {
                $this->connection->begin_transaction();
                $stmt = "SELECT * FROM training WHERE party_id = :company_id";
                $stmt_arr_param = array(
                    ':company_id' => $company_id
                );
                $data = $this->connection->query($stmt, $stmt_arr_param);
                $this->connection->commit();
                return $data;
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return "0|Transaction Failed " . $e->getMessage();
            }
        }


        public function insert_actual_training($data_array)
        {
            try {
                $this->connection->begin_transaction();

                $schedid = $this->generate_sched_id();
                //add contact_mechanism
                $query = "INSERT INTO actual_trainings (training_id,party_id, emp_party_id, sched_id,ver_of_train_eff_name_loc, post_train_eva_name_loc, status, date_posted) VALUES (CONVERT(INT, :train_id), :party_id, :emp_party_id, CONVERT(INT,:sched_id), :ver_name_loc, :post_name_loc, :status, :datepost)";
                $param = array(
                    ':train_id' => $data_array['training_id'],
                    ':party_id' => $data_array['company_id'],
                    ':emp_party_id' => $data_array['emp_party_id'],
                    ':sched_id' => $schedid,
                    ':ver_name_loc' => $data_array['ver_of_train_eff_name_loc'],
                    ':post_name_loc' => $data_array['post_train_eva_name_loc'],
                    ':status' => $data_array['status'],
                    ':datepost' => $data_array['date_posted'],
                );
                $this->connection->execute($query, $param);

                $this->connection->commit();
                return '1|Transaction Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }

        public function update_actual_training($data_array)
        {
            try {
                $this->connection->begin_transaction();
                $query = "UPDATE actual_trainings SET status = :status, date_posted = :date_posted WHERE training_id = :training_id AND party_id = :company_id AND emp_party_id = :emp_party_id";
                $param = array(
                    ':training_id' => $data_array['training_id'],
                    ':company_id' => $data_array['company_id'],
                    ':emp_party_id' => $data_array['emp_party_id'],
                    ':status' => $data_array['status'],
                    ':date_posted' => $data_array['date_posted'],
                );
                $this->connection->execute($query, $param);
                $this->connection->commit();
                return '1|Transaction Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }


        public function update_scheduled_training($data_array)
        {
            try {
                $this->connection->begin_transaction();


                // $query1 = "UPDATE scheduled_trainings SET training_id = CONVERT(INT, :train_name), training_type = :train_type, training_date = :train_date, status = :statuses, date_posted = :dateposted WHERE sched_id = CONVERT(INT, :schedid)";
                // $param1 = array(
                //     ':train_name' => $data_array['training_name'],
                //     ':schedid' => $data_array['sched_id'],
                //     ':train_date' => $data_array['training_date'],
                //     ':train_type' => $data_array['training_type'],
                //     ':statuses' => $data_array['status'],
                //     ':dateposted' => $data_array['date_posted'],
                // );


                // $this->connection->execute($query1, $param1);

                $query = "UPDATE ten_training_attendees SET training_id = CONVERT(INT, :train_id1) WHERE party_id = :party_id AND emp_party_id = :emp_id AND sched_id = CONVERT(INT, :schedid1)";
                $param = array(
                    ':train_id1' => $data_array['training_id'],
                    ':party_id' => $data_array['company_id'],
                    ':emp_id' => $data_array['emp_party_id'],
                    ':schedid1' => $data_array['sched_id'],
                );


                $this->connection->execute($query, $param);

                $this->connection->commit();
                return '1|Transaction Completed';
                // return $data_array;
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }



        public function update_company_actual_training($data_array)
        {
            try {
                $this->connection->begin_transaction();

                $query = "";
                $param = array();
                if ($data_array['is_update'] == 0) {
                    $query = "UPDATE actual_trainings SET status = :statuss, date_posted = :dateposted WHERE training_id = CONVERT(INT, :train_id) and sched_id = CONVERT(INT, :schedid) AND party_id = :company_id AND emp_party_id = :emp_id";

                    $param = array(
                        ':train_id' => $data_array['training_id'],
                        ':schedid' => $data_array['sched_id'],
                        ':company_id' => $data_array['company_id'],
                        ':emp_id' => $data_array['emp_party_id'],
                        ':statuss' => $data_array['status'],
                        ':dateposted' => $data_array['date_posted'],
                    );

                } else {
                    $query = "UPDATE actual_trainings SET status = :statuss, date_posted = :dateposted, ver_of_train_eff_name_loc = :ver_name_loc, post_train_eva_name_loc = :post_name_loc WHERE training_id = CONVERT(INT, :train_id) AND sched_id = CONVERT(INT, :schedid1) AND party_id = :company_id AND emp_party_id = :emp_id";

                    $param = array(
                        ':train_id' => $data_array['training_id'],
                        ':schedid1' => $data_array['sched_id'],
                        ':company_id' => $data_array['company_id'],
                        ':emp_id' => $data_array['emp_party_id'],
                        ':statuss' => $data_array['status'],
                        ':dateposted' => $data_array['date_posted'],
                        ':ver_name_loc' => $data_array['verify_name_location'],
                        ':post_name_loc' => $data_array['post_name_location'],
                    );


                }

                $this->connection->execute($query, $param);
                $this->connection->commit();
                return '1|Transaction Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }


        public function get_emp_leave_by_actual_and_schedule_by_date_employee($company_id, $emppartyid, $date)
        {
            $fromdate = date('m/d/Y', strtotime($date));
            $todate = date('m/d/Y', strtotime($date));

            $stmt = "SELECT p.last_name, p.first_name, p.middle_name, l.abbr,l.description, cel.date_from, cel.remarks FROM com_emp_leave cel
                    INNER JOIN party p on cel.emp_party_id = p.party_id
                    INNER JOIN leaves l ON cel.leave_id = l.leave_id WHERE cel.party_id = :companyid and cel.emp_party_id = :emppartyid and cel.date_from >= :datefrom and cel.date_from <= :datethru";
            $param = array(
                ':companyid' => $company_id,
                ':emppartyid' => $emppartyid,
                ':datefrom' => $fromdate  .' 00:00:00',
                ':datethru' => $todate .' 23:59:59',
            );

            return $this->connection->query($stmt, $param);
        }


        public function get_employee_overtime_by_datefrom_datethru($company_id, $emppartyid, $datefrom, $datethru)
        {
            $datefrom1 = $datefrom . ' 00:00:00';
            $datethru1 = $datethru . ' 23:59:59';
            $stmt = "SELECT * FROM com_emp_overtime WHERE party_id = :companyid AND emp_party_id = :emppartyid AND ot_date >= :datefrom AND ot_date <= :datethru";
            $param_str = array(
                ':companyid' => $company_id,
                ':emppartyid' => $emppartyid,
                ':datefrom' => $datefrom1,
                ':datethru' => $datethru1
            );

            return $this->connection->query($stmt, $param_str);
        }


        public function generate_asset_id()
        {
            $statement = $this->connection->query("SELECT MAX(asset_id) as assets_id FROM asset");
            $next_key = "";
            $next_int = 0;

            if (empty($statement)) {
                return "000000000001";
            } else {
                $max_no = $statement[0]["assets_id"];
                $next_int = $max_no + 1;
                $next_key = str_pad($next_int, 12, '0', STR_PAD_LEFT);
            }

            return $next_key;
        }



        public function get_asset_by_employee($emp_party_id)
        {
            try {
                $this->connection->begin_transaction();
                $stmt = "SELECT DISTINCT aa.* FROM party_asset ps
                            INNER JOIN asset_attributes aa
                                ON ps.asset_id = aa.asset_id
                            INNER JOIN asset_type_attributes ata
                                ON aa.att_id = ata.att_id
                            INNER JOIN asset a
                                ON ps.asset_id = a.asset_id
                            INNER JOIN asset_category ac
                                ON a.asset_cat_code = ac.asset_cat_code
                            WHERE ps.party_id = :party_id AND ps.rec_status = :recstatus";
                $data = $this->connection->query($stmt, array(
                    ':party_id' => $emp_party_id,
                    ':recstatus' => '0'
                ));
                $this->connection->commit();
                return $data;
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return "0|Transaction Failed " . $e->getMessage();
            }
        }

        public function get_asset_attributes()
        {
            try {
                $this->connection->begin_transaction();
                $stmt = "SELECT * FROM attributes";
                $data = $this->connection->query($stmt, array());
                $this->connection->commit();
                return $data;
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return "0|Transaction Failed " . $e->getMessage();
            }
        }
        public function get_asset_category()
        {
            try {
                $this->connection->begin_transaction();
                $stmt = "SELECT * FROM asset_category";
                $data = $this->connection->query($stmt, array());
                $this->connection->commit();
                return $data;
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return "0|Transaction Failed " . $e->getMessage();
            }
        }

        public function get_asset_types()
        {
            try {
                $this->connection->begin_transaction();
                $stmt = "SELECT * FROM asset_type";
                $data = $this->connection->query($stmt, array());
                $this->connection->commit();
                return $data;
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return "0|Transaction Failed " . $e->getMessage();
            }
        }


        public function get_employee_asset($emp_party_id)
        {
            try {
                $this->connection->begin_transaction();
                $stmt = "SELECT DISTINCT  ps.asset_id, a.type_code, ast.type_code as asset_type_code, aa.att_id, a.asset_name, attr.attribute_name, ac.asset_code_desc, ast.description, ps.from_date, ps.thru_date, ps.rec_status FROM party_asset ps
                            INNER JOIN asset_attributes aa
                                ON ps.asset_id = aa.asset_id
                            INNER JOIN asset_type_attributes ata
                                ON aa.att_id = ata.att_id
			                INNER JOIN attributes attr
				                ON ata.att_id = attr.att_id
                            INNER JOIN asset a
                                ON ps.asset_id = a.asset_id
                            INNER JOIN asset_category ac
                                ON a.type_code = ac.asset_cat_code
                            INNER JOIN asset_type ast
                                ON a.type_code = ast.type_code
                            WHERE ps.party_id = :party_id
                        ";
                $data = $this->connection->query($stmt, array(
                    ':party_id' => $emp_party_id,
                ));
                $this->connection->commit();
                return $data;
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return "0|Transaction Failed " . $e->getMessage();
            }
        }

        public function insert_assets($data_array)
        {
            try {
                $this->connection->begin_transaction();

                $data_array['asset_id'] = $this->generate_asset_id();

                $query = "INSERT INTO asset (asset_id, type_code, asset_name) VALUES (:assetid, :typecode, :assetname)";
                $param = array(
                    ':assetid' => $data_array['asset_id'],
                    ':typecode' => $data_array['type_code'],
                    ':assetname' => $data_array['asset_name'],
                );
                $this->connection->execute($query, $param);


                $query1 = "INSERT INTO asset_attributes (asset_id, att_id, seq_no, att_values) VALUES (:assetid1, :attid, CONVERT(INT, :seqno), :attvalues)";
                $param1 = array(
                    ':assetid1' => $data_array['asset_id'],
                    ':attid' => $data_array['attr_id'],
                    ':seqno' => $data_array['sequence_no'],
                    ':attvalues' => $data_array['attr_values'],
                );
                $this->connection->execute($query1, $param1);

                $query2 = "INSERT INTO asset_type_attributes ( att_id, type_code, from_date, thru_date, rec_status) VALUES ( :attid2, :typecode2, :fromdate2, :thrudate2, :recstatus2)";
                $param2 = array(
                    ':attid2' => $data_array['attr_id'],
                    ':typecode2' => $data_array['type_code'],
                    ':fromdate2' => $data_array['from_date'],
                    ':thrudate2' => $data_array['thru_date'],
                    ':recstatus2' => $data_array['rec_status'],
                );
                $this->connection->execute($query2, $param2);

                $query3 = "INSERT INTO party_asset (party_id, asset_id, from_date, thru_date, rec_status) VALUES ( :emp_id, :assetid1, :fromdate, :thrudate, :recstatus)";
                $param3 = array(
                    ':emp_id' => $data_array['emp_party_id'],
                    ':assetid1' => $data_array['asset_id'],
                    ':fromdate' => $data_array['from_date'],
                    ':thrudate' => $data_array['thru_date'],
                    ':recstatus' => $data_array['rec_status'],
                );
                $this->connection->execute($query3, $param3);

                $this->connection->commit();
                return '1|Transaction Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }



        public function update_asset($data_array){
            try {
                $this->connection->begin_transaction();
                $query = "UPDATE asset SET type_code = :typecode, asset_name = :assetname WHERE asset_id = :assetid";
                $param = array(
                    ':assetid' => $data_array['asset_id'],
                    ':typecode' => $data_array['type_code'],
                    ':assetname' => $data_array['asset_name'],

                );

                $query = "UPDATE asset_attributes SET att_values = :attvalues WHERE asset_id = :assetid1 and att_id = :attr_id";
                $param = array(
                    ':assetid1' => $data_array['asset_id'],
                    ':attr_id' => $data_array['attr_id'],
                    ':attvalues' => $data_array['attr_values'],
                );

                $query = "UPDATE asset_type_attributes SET type_code = :typecode3, from_date = :fromdate, thru_date = :thrudate, rec_status = :recstatus3 WHERE att_id = :attr_id3";
                $param = array(
                    ':attr_id3' => $data_array['attr_id'],
                    ':typecode3' => $data_array['type_code'],
                    ':fromdate' => $data_array['from_date'],
                    ':thrudate' => $data_array['thru_date'],
                    ':recstatus3' => $data_array['rec_status'],
                );

                $query = "UPDATE party_asset SET from_date = :fromdate, thru_date = :thrudate, rec_status = :recstatus4 WHERE party_id = :emp_id and asset_id = :assetid4";
                $param = array(
                    ':emp_id' => $data_array['emp_party_id'],
                    ':assetid4' => $data_array['asset_id'],
                    ':fromdate' => $data_array['from_date'],
                    ':thrudate' => $data_array['thru_date'],
                    ':recstatus4' => $data_array['rec_status'],

                );
                $this->connection->execute($query, $param);
                $this->connection->commit();

                return '1|Transaction Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }

        public function get_employee_details_by_companies($company_id)
        {

            try {
                $this->connection->begin_transaction();
                // $stmt_query =  "SELECT e.*, ce.*, p.*, ce.rec_status as ce_rec_status
                // FROM party as p JOIN employee as e ON p.party_id = e.party_id JOIN company_employees as ce ON ce.emp_party_id = p.party_id
				// WHERE ce.party_id = :party_id AND ce.rec_status = '1'";


              $stmt_query = "SELECT p.*, ce.*, e.*, ce.rec_status as ce_rec_status FROM company_employees ce
                    INNER JOIN party p ON ce.emp_party_id = p.party_id
                    INNER JOIN employee e ON p.party_id = e.party_id
                    WHERE ce.party_id = :party_id AND ce.rec_status = '1' AND e.status_remarks = 'Regular'";
                $stmt_parms_array = array(
                    ':party_id' => $company_id,
                );


                $data = $this->connection->query($stmt_query, $stmt_parms_array);
                $this->connection->commit();

                if (empty($data)) {
                    return;
                }

                return $data;
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }

        public function get_employe(){
            return $this->connection->query("SELECT * FROM employee WHERE party_id = '00025995'", array());
        }



        public function get_company_user_logins_by_usepartyid_compartyid($companyid,$usepartyid)
        {
            try {
                $this->connection->begin_transaction();
                $stmt = "SELECT * FROM company_user_logins WHERE party_id = :companyid AND use_party_id = :usepartyid";
                $stmt_array_param = array(
                    ':usepartyid' => $usepartyid,
                    ':companyid' => $companyid
                );
                $data = $this->connection->query($stmt, $stmt_array_param);
                $this->connection->commit();

                return $data;
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }


        public function get_holidays($company_id)
        {
            $fromDate = '01/01/' . date('Y');
            $toDate = '12/31/' . date('Y');
            $query = "SELECT cbh.branch_id, hol.code, hol.party_id, hol.month_no, hol.day_no, hol.year_no, hol.description, hol.holiday_type, hol.holiday_sched, hol.is_paid
            FROM holidays hol INNER JOIN com_br_holiday cbh on hol.party_id = cbh.party_id and hol.code = cbh.code
            WHERE hol.party_id = '$company_id' and hol.holiday_sched >= '$fromDate' and hol.holiday_sched <= '$toDate' order by hol.holiday_sched desc";

            return $this->connection->query($query, array());
        }



        public function get_employee_by_name($company_id, $emp_name)
        {

            $name = $emp_name == '*' ? '%%' : '%' . $emp_name . '%';

            $query = "SELECT *,
                ce.rec_status AS ce_rec_status,
                b.description as b_description,
                d.description as d_description
            FROM company_employees AS ce
            INNER JOIN employee AS e
                ON ce.emp_party_id = e.party_id
            INNER JOIN party AS p
                ON ce.emp_party_id = p.party_id
            LEFT JOIN comp_emp_branch AS ceb
                ON ceb.emp_party_id = ce.emp_party_id
            LEFT JOIN branch AS b
                ON ceb.branch_id = b.branch_id
                AND ceb.party_id = :company_id
            LEFT JOIN comp_emp_dept AS ced
                ON ced.emp_party_id = ce.emp_party_id
            LEFT JOIN department AS d
                ON ced.dept_id = d.dept_id
                AND ced.party_id = :company_id
            WHERE
                ce.party_id = :company_id
                AND (
                    LOWER(e.employee_code) LIKE :employee_code
                    OR LOWER(p.first_name) LIKE :first_name
                    OR LOWER(p.middle_name) LIKE :middle_name
                    OR LOWER(p.last_name) LIKE :last_name
                    OR LOWER(p.suffix) LIKE :suffix
                    OR LOWER(ce.designation) LIKE :designation
                    OR p.party_id IN (
                        SELECT cean.account_no
                        FROM com_emp_account_no AS cean
                        WHERE cean.emp_party_id = ce.emp_party_id
                        AND cean.party_id = :company_id
                        AND cean.rec_status = '1'
                        AND LOWER(cean.account_no) LIKE :account_no
                    )
                )
            ORDER BY p.last_name, p.first_name";

            $param = array(
                ':company_id' => $company_id,
                ':first_name' => $name,
                ':last_name' => $name,
                ':middle_name' => $name,
                ':suffix' => $name,
                ':employee_code' => $name,
                ':designation' => $name,
                ':account_no' => $name

            );
            return $this->connection->query($query, $param);
        }


        public function get_employee_by_company($company_id){
            try {
                $datebirthfrom = date('m').'/'.'01/'.date('Y');
                $lastDayOfTheMonth = date('t', mktime(0, 0, 0, date('m'), 1, date('Y')));
                $datebirththru = date('m').'/'.$lastDayOfTheMonth.'/'.date('Y');
                $this->connection->begin_transaction();
                $stmt = "SELECT p.first_name, p.last_name, p.birthdate, p.middle_name FROM company_employees ce
                INNER JOIN party p ON ce.emp_party_id = p.party_id WHERE ce.party_id = :company_id and p.birthdate between :bdatefrom and :bdatethru and ce.rec_status = '1'";
                $stmt_array_param = array(
                    ':company_id' => $company_id,
                    ':bdatefrom' => $datebirthfrom,
                    ':bdatethru' => $datebirththru
                );
                $data = $this->connection->query($stmt, $stmt_array_param);
                $this->connection->commit();

                return $data;
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $e->getMessage();
            }
        }


        public function remove_com_br_holidays($company_id, $holidayCode)
        {
            try {
                $this->connection->begin_transaction();
                $query = "DELETE FROM com_br_holiday WHERE code = :code AND party_id = :party_id";
                $this->connection->execute($query, array(':code' => $holidayCode, ':party_id' => $company_id));

                $query = "DELETE FROM holidays WHERE code = :code AND party_id = :party_id";
                $this->connection->execute($query, array(':code' => $holidayCode, ':party_id' => $company_id));

                $this->connection->commit();

                 return '1|Transaction Completed!';
            } catch (Exception $th) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $th->getMessage();
            }

        }


        public function get_holiday_by_date($company_id, $from, $to)
        {
            $fromdate1 = $from . ' 00:00:00';
            $fromdate2 = $to . ' 23:59:59';
            $stmt = "SELECT * FROM holidays hol INNER JOIN com_br_holiday cbh ON hol.code = cbh.code AND hol.party_id = cbh.party_id
                WHERE hol.party_id = '$company_id'
                and hol.holiday_sched >= '$fromdate1'
                and hol.holiday_sched <= '$fromdate2'";
            return $this->connection->query($stmt, array());
        }

        public function update_employee_leave_credits_dole($data_arr)
        {
            try {

                $this->connection->begin_transaction();
                $stmt_update = "UPDATE com_emp_leave_credits SET
                no_days = CONVERT(DECIMAL(18,2), :nodays),
                used = CONVERT(DECIMAL(18,2), :usedleave),
                left = CONVERT(DECIMAL(10,2), :leftleave),
                sched_reset_date = :schedresetdate
                WHERE party_id = :companyid
                AND emp_party_id = :empid
                AND leave_id = CONVERT(INT, :leaveid)";

                $param_update = array(
                    ':companyid' => $data_arr['company_id'],
                    ':empid' => $data_arr['emp_id'],
                    ':leaveid' => $data_arr['leave_id'],
                    ':nodays' => $data_arr['no_of_days'],
                    ':usedleave' => $data_arr['used_leave'],
                    ':leftleave' => $data_arr['left_leave'],
                    ':schedresetdate' => $data_arr['sched_reset_date'],
                );

                $this->connection->execute($stmt_update, $param_update);
                $this->connection->commit();

                return '1|Transaction Successfully Completed';
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '-1|There was a problem while saving the data leave' . $e->getMessage();
            }
        }

        public function get_leave_credits($company_id, $emp_id, $leaveid){
            try{
                $this->connection->begin_transaction();
                $stmt = "SELECT * FROM com_emp_leave_credits WHERE party_id = :companyid AND emp_party_id = :empid AND leave_id = CONVERT(INT, :leaveid)";
                $param_str = array(
                    ':companyid' => $company_id,
                    ':empid' => $emp_id,
                    ':leaveid' => $leaveid,
                );
                $data = $this->connection->query($stmt, $param_str);
                return $data;
            }catch(ErrorException $e){
                return '0|Transaction Failed' . $e->getMessage();
            }
        }

        public function get_emp_leave_credits($comp_id,$emp_id)
        {
                $this->connection->begin_transaction();

            $stmt = "SELECT * FROM com_emp_leave_credits as celc JOIN leaves as l ON l.leave_id = celc.leave_id WHERE celc.party_id = :comp_id AND celc.emp_party_id = :emp_id";
            $param_str = array(
                ':comp_id' => $comp_id,
                ':emp_id' => $emp_id
            );
            $data = $this->connection->query($stmt, $param_str);

            $this->connection->commit();

            return $data;
        }



        public function get_emp_monthly_total_hours_summary_report($company_id, $branchid, $departmentid, $subdepartmentno, $emppartyid)
        {
            try {
                $query = "
                    SELECT
                        party.party_id AS partyId,
                        employee.employee_code AS emp_code,
                        party.last_name,
                        party.first_name,
                        comp_emp_branch.branch_id,
                        branch.description AS branch_description,
                        comp_emp_dept.dept_id,
                        department.description AS dept_description,
                        com_emp_sub_dept.sub_dept_no,
                        sub_department.description AS sub_desc
                    FROM
                        party
                    JOIN
                        employee ON employee.party_id = party.party_id
                    JOIN
                        company_employees ON company_employees.emp_party_id = employee.party_id
                    LEFT JOIN
                        comp_emp_branch ON comp_emp_branch.party_id = company_employees.party_id
                                        AND comp_emp_branch.emp_party_id = company_employees.emp_party_id
                                        AND comp_emp_branch.rec_status = '1'
                    LEFT JOIN
                        branch ON branch.branch_id = comp_emp_branch.branch_id
                    LEFT JOIN
                        comp_emp_dept ON comp_emp_dept.party_id = company_employees.party_id
                                    AND comp_emp_dept.emp_party_id = company_employees.emp_party_id
                                    AND comp_emp_dept.rec_status = '1'
                    LEFT JOIN
                        department ON department.dept_id = comp_emp_dept.dept_id
                    LEFT JOIN
                        com_emp_sub_dept ON com_emp_sub_dept.party_id = company_employees.party_id
                                        AND com_emp_sub_dept.emp_party_id = company_employees.emp_party_id
                                        AND com_emp_sub_dept.rec_status = '1'
                    LEFT JOIN
                        sub_department ON sub_department.sub_dept_no = com_emp_sub_dept.sub_dept_no
                    WHERE
                        company_employees.rec_status = '1'
                        AND company_employees.party_id = :company_id
                ";

                // Initialize an array to hold query parameters
                $params = array(
                    ':company_id' => $company_id
                );

                // Apply filters based on provided conditions
                if ($branchid !== 'ALL') {
                    $query .= " AND comp_emp_branch.branch_id = :branch_id";
                    $params[':branch_id'] = $branchid;
                }
                if ($departmentid !== 'ALL') {
                    $query .= " AND comp_emp_dept.dept_id = :dept_id";
                    $params[':dept_id'] = $departmentid;
                }
                if ($subdepartmentno !== 'ALL') {
                    $query .= " AND com_emp_sub_dept.sub_dept_no = :sub_dept_no";
                    $params[':sub_dept_no'] = $subdepartmentno;
                }
                if ($emppartyid !== 'ALL') {
                    $query .= " AND company_employees.emp_party_id = :emp_party_id";
                    $params[':emp_party_id'] = $emppartyid;
                }

                // Execute the query
                return $this->connection->query($query, $params);
            } catch (ErrorException $e) {
                echo "Error: " . $e->getMessage();
            }
        }

        public function get_emp_monthly_total_hours($emp_id, $fromdate, $enddate)
        {
            $this->connection->begin_transaction();
            $stmt = "SELECT SUM(b.total_mins) AS totalMins
                FROM com_emp_payslip a
                INNER JOIN com_emp_det_mins b
                    ON a.emp_party_id = b.emp_party_id
                    AND b.party_id = a.party_id
                    AND b.payslip_date = a.payslip_date
                WHERE a.emp_party_id = :emp_id
                AND a.payslip_date >= :fromdate
                AND a.payslip_date <= :enddate
            ";
            $params = array(
                ':emp_id' => $emp_id,
                ':fromdate' => $fromdate,
                ':enddate' => $enddate
            );
            $data = $this->connection->query($stmt, $params);
            $this->connection->commit();
            return $data;
        }

        public function insert_com_emp_unfiled_force_leave($data_array){
            try {
                $this->connection->begin_transaction();
                $stmt = "INSERT INTO com_emp_leave (party_id,
                        emp_party_id,
                        leave_id,
                        date_from,
                        leave_sched,
                        remarks,
                        date_encoded
                        ) VALUES (
                        :party_id,
                        :emp_party_id,
                        CONVERT(INT, :leave_id),
                        :date_from, CONVERT(INT, :leave_sched),
                        :remarks,
                        :date_encoded
                        )";

                $param = array(
                    ':party_id' => $data_array['company_id'],
                    ':emp_party_id' => $data_array['emp_id'],
                    ':leave_id' => $data_array['leave_id'],
                    ':date_from' => $data_array['date_from'],
                    ':leave_sched' => $data_array['leave_sched'],
                    ':remarks' => $data_array['remarks'],
                    ':date_encoded' => $data_array['date_encoded'],
                );

                $this->connection->execute($stmt, $param);
                $this->connection->commit();

                return '1|Transaction Successfully Completed';
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|There was a problem while saving the data leave' . $e->getMessage();
            }
        }



        public function get_employee_earlyin_earlyout(
            $company_id,
            $branchid,
            $departmentid,
            $subdepartmentno,
            $fromdate,
            $todate,
            $earlyinout
        ) {
            $filters = array();

            // Early-in / Early-out condition
            if ($earlyinout === 'earlyin') {
                $filters[] = "ea.in1 IS NOT NULL";
            } else {
                $filters[] = "ea.out2 IS NOT NULL";
            }

            // Branch filter
            $branchJoin = "";
            if ($branchid !== 'ALL') {
                $branchJoin = "
                    INNER JOIN comp_emp_branch ceb
                        ON ceb.emp_party_id = ea.emp_party_id
                        AND ceb.party_id = ea.party_id
                        AND ceb.rec_status = '1'
                        AND ceb.branch_id = '{$branchid}'
                ";
            }

            // Department filter
            $deptCondition = $departmentid !== 'ALL'
                ? "AND ced.dept_id = '{$departmentid}'"
                : "";

            // Sub-department filter
            $subDeptJoin = "";
            if ($subdepartmentno !== 'ALL') {
                $subDeptJoin = "
                    INNER JOIN (
                        com_emp_sub_dept cesd
                        INNER JOIN sub_department sdept
                            ON cesd.sub_dept_no = sdept.sub_dept_no
                    )
                    ON cesd.emp_party_id = ce.emp_party_id
                    AND cesd.party_id = ce.party_id
                    AND cesd.rec_status = '1'
                    AND cesd.sub_dept_no = '{$subdepartmentno}'
                ";
            }

            $filters[] = "ea.att_date >= '{$fromdate}'";
            $filters[] = "ea.att_date <= '{$todate}'";
            $filters[] = "ea.party_id = '{$company_id}'";

            $where = "WHERE " . implode("\nAND ", $filters);

            $stmt = "
                SELECT DISTINCT
                    p.first_name AS fname,
                    UPPER(p.last_name) AS lname,
                    p.suffix AS p_suffix,
                    p.middle_name AS mname,
                    ce.emp_party_id,
                    ea.in1, ea.out1, ea.in2, ea.out2, ea.att_date, ea.use_party_id,
                    ep.first_name, ep.last_name, ep.middle_name, ep.suffix,
                    e.employee_code,
                    d.dept_code, d.description AS deptdescript,
                    sd.sub_dept_code, sd.description AS subdeptdescript,
                    s.shift_code AS s_shift_code, s.description AS s_description,
                    s.in1 AS s_in1, s.out1 AS s_out1, s.in2 AS s_in2, s.out2 AS s_out2,
                    sp.shift_code AS sp_shift_code,
                    sp.description AS sp_description,
                    sp.in1 AS sp_in1, sp.out1 AS sp_out1,
                    sp.in2 AS sp_in2, sp.out2 AS sp_out2,
                    cess.day_no, s.max_ot_hrs
                FROM emp_attendance ea
                INNER JOIN (
                    company_employees ce
                    LEFT JOIN employee e
                        ON e.party_id = ce.emp_party_id
                ) ON ce.emp_party_id = ea.emp_party_id
                AND ce.party_id = ea.party_id
                AND ce.rec_status = '1'

                INNER JOIN party p ON p.party_id = ea.emp_party_id

                {$branchJoin}

                INNER JOIN (
                    comp_emp_dept ced
                    LEFT JOIN department d ON ced.dept_id = d.dept_id
                ) ON ced.emp_party_id = ea.emp_party_id
                AND ced.party_id = ea.party_id
                AND ced.rec_status = '1'
                {$deptCondition}

                {$subDeptJoin}

                LEFT JOIN (
                    com_emp_sub_dept cesd2
                    INNER JOIN sub_department sd
                        ON cesd2.sub_dept_no = sd.sub_dept_no
                ) ON cesd2.emp_party_id = ce.emp_party_id
                AND cesd2.party_id = ce.party_id
                AND cesd2.rec_status = '1'

                LEFT JOIN party ep ON ep.party_id = ea.use_party_id

                LEFT JOIN (
                    com_emp_shift ces
                    INNER JOIN shift s ON s.shift_id = ces.shift_id
                ) ON ces.emp_party_id = ea.emp_party_id
                AND ces.party_id = ea.party_id
                AND ces.from_date <= (CONVERT(char(10), ea.att_date, 101) + ' 23:59:59')
                AND (ces.thru_date >= (CONVERT(char(10), ea.att_date, 101) + ' 00:00:00')
                        OR ces.thru_date IS NULL)

                LEFT JOIN (
                    comp_emp_special_shift cess
                    INNER JOIN shift sp ON sp.shift_id = cess.shift_id
                ) ON cess.emp_party_id = ea.emp_party_id
                AND cess.party_id = ea.party_id
                AND cess.from_date <= (CONVERT(char(10), ea.att_date, 101) + ' 23:59:59')
                AND (cess.thru_date >= (CONVERT(char(10), ea.att_date, 101) + ' 00:00:00')
                        OR cess.thru_date IS NULL)
                AND cess.day_no = DATEPART(dw, ea.att_date)

                {$where}

                ORDER BY lname, fname ASC, ea.att_date, ces.from_date DESC
            ";

            return $this->connection->query($stmt, array());
        }

        public function get_company_employee_shift_report($company_id, $branchid, $departmentid, $subdepartmentno, $emppartyid)
        {
            $where = array("ce.rec_status = '1'", "ce.party_id = :company_id");

            $params = array(
                ':company_id' => $company_id,
            );

            if ($branchid !== 'ALL') {
                $where[] = "ceb.branch_id = :branchid";
                $params[':branchid'] = $branchid;
            }

            if ($departmentid !== 'ALL') {
                $where[] = "ced.dept_id = :departmentid";
                $params[':departmentid'] = $departmentid;
            }

            if ($subdepartmentno !== 'ALL') {
                $where[] = "cesd.sub_dept_no = :subdept";
                $params[':subdept'] = $subdepartmentno;
            }

            if ($emppartyid !== 'ALL') {
                $where[] = "ce.emp_party_id = :empid";
                $params[':empid'] = $emppartyid;
            }

            $stmt = "
                SELECT
                    p.first_name AS fname, UPPER(p.last_name) AS lname, p.suffix, p.middle_name AS mname,
                    d.dept_code, d.description AS deptdescript, e.employee_code,
                    sd.sub_dept_code, sd.description AS subdeptdescript,
                    ce.emp_party_id,
                    ces.from_date, ces.thru_date, ces.rec_status AS shift_status,
                    s.shift_id, s.shift_code, s.description AS shift_desc,
                    ceb.branch_id, ce.*
                FROM company_employees ce
                INNER JOIN party p ON p.party_id = ce.emp_party_id
                LEFT JOIN employee e ON e.party_id = p.party_id
                INNER JOIN comp_emp_branch ceb
                    ON ceb.emp_party_id = ce.emp_party_id
                    AND ceb.party_id = ce.party_id
                    AND ceb.rec_status = '1'
                INNER JOIN comp_emp_dept ced
                    ON ced.emp_party_id = ce.emp_party_id
                    AND ced.party_id = ce.party_id
                    AND ced.rec_status = '1'
                LEFT JOIN department d ON ced.dept_id = d.dept_id
                LEFT JOIN com_emp_sub_dept cesd
                    ON cesd.emp_party_id = ce.emp_party_id
                    AND cesd.party_id = ce.party_id
                    AND cesd.rec_status = '1'
                LEFT JOIN sub_department sd ON sd.sub_dept_no = cesd.sub_dept_no
                LEFT JOIN com_emp_shift ces
                    ON ces.emp_party_id = ce.emp_party_id
                    AND ces.party_id = ce.party_id
                LEFT JOIN shift s ON s.shift_id = ces.shift_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY lname, fname ASC, ces.from_date DESC
            ";

            return $this->connection->query($stmt, $params);
        }


        //CONTACT

        public function get_all_employee_contact($employee_id)
        {
            $query = "SELECT * FROM party_contact_mechanism JOIN contact_mechanism ON party_contact_mechanism.con_mech_id = contact_mechanism.con_mech_id
                        JOIN contact_mechanism_type ON contact_mechanism_type.type_code = contact_mechanism.type_code
                        WHERE party_contact_mechanism.party_id = :emp_id and party_contact_mechanism.status_remarks = '1'";
            return $this->connection->query($query, array(":emp_id" => $employee_id));
        }

        public function generate_con_mech_id()
        {
            $statement = $this->connection->query("SELECT MAX(con_mech_id) as max_con_mech_id FROM contact_mechanism");
            $next_key = "";
            $next_int = 0;

            if (empty($statement)) {
                return "00000001";
            } else {
                $max_no = $statement[0]["max_con_mech_id"];
                $next_int = $max_no + 1;
                $next_key = substr("00000000", 0, 8 - strlen($next_int . "")) . $next_int;
            }

            return $next_key;
        }


        public function generate_sequence_no_party_contact_mechanism()
        {
            $statement = $this->connection->query("SELECT MAX(seq_no) as max_seq_no FROM party_contact_mechanism");
            $next_key = "";
            $next_int = 0;

            if (empty($statement)) {
                return "1";
            } else {
                $max_no = $statement[0]["max_seq_no"];
                $next_int = $max_no + 1;
                $next_key = substr("0", 0, 1 - strlen($next_int . "")) . $next_int;
            }

            return $next_key;
        }

        public function update_party_contact_mechanism($data_array){
            try {
                $this->connection->begin_transaction();
                $query = "UPDATE party_contact_mechanism SET thru_date = :currentDate, status_remarks = '0' WHERE party_id = :employee_id AND con_mech_id = :con_mech_id";
                $param = array(
                    ':employee_id' => $data_array['emp_party_id'],
                    ':con_mech_id' => $data_array['con_mech_id'],
                    ':seq_no' => $data_array['seq_no'],
                    ':currentDate' => $data_array['currentDate']
                );
                $data_pcm = $this->connection->execute($query, $param);
                if(!$data_pcm){
                    $this->connection->rollback();
                    return '0|Transaction not completed';
                }

                $this->connection->commit();
                return '1|Transaction Successfully Completed';
            } catch (Throwable $th) {
                $this->connection->rollback();
                return '0|Transaction not completed';
            }
        }

        public function insert_contact_mechanism_1($data_array){

            try {
                $this->connection->begin_transaction();

                $con_mech_id = $this->generate_con_mech_id();

                //INSERT TO CONTACT MECHANISM
                $query = "INSERT INTO contact_mechanism (con_mech_id, type_code, area_code, contact_no, country_code, electronic_address) VALUES (:con_mech_id,:type_code,:area_code,:contact_no,:country_code, :electronic_address)";
                $param = array(
                    ':con_mech_id' => $con_mech_id,
                    ':type_code' => $data_array['type_code'],
                    ':contact_no' => $data_array['contact_no'],
                    ':area_code' => $data_array['area_code'],
                    ':country_code' => $data_array['country_code'],
                    ':electronic_address' => $data_array['electronic_address']
                );
                $data_cm = $this->connection->execute($query, $param);

                if(!$data_cm){
                    $this->connection->rollback();
                    return '0|Transaction not completed';
                }

                $this->connection->commit();
                return '1|Transaction Successfully Completed';

            } catch (Throwable $th) {
                $this->connection->rollback();
                return '0|Transaction not completed';
            }

        }

        public function insert_party_contact_mechanism($data_array){

            try {
                $this->connection->begin_transaction();

                $con_mech_id = $this->generate_con_mech_id();
                $seq_no = $this->generate_sequence_no_party_contact_mechanism();

                //INSERT TO CONTACT MECHANISM
                $query = "INSERT INTO party_contact_mechanism (party_id, con_mech_id, seq_no, from_date, status_remarks) VALUES (:emp_party_id,:con_mech_id, CONVERT(INT, :seq_no), :from_date, :status_remarks)";
                $param = array(
                    ':emp_party_id' => $data_array['emp_party_id'],
                    ':con_mech_id' => $con_mech_id,
                    ':seq_no' => $seq_no,
                    ':from_date' => trim($data_array['currentDate']),
                    ':status_remarks' => '1'
                );
                $data_cm = $this->connection->execute($query, $param);

                if(!$data_cm){
                    $this->connection->rollback();
                    return '0|Transaction not completed';
                }

                $this->connection->commit();
                return '1|Transaction Successfully Completed';

            } catch (Throwable $th) {
                $this->connection->rollback();
                return '0|Transaction not completed';
            }

        }



        public function get_company_employees_by_idno($company_id, $idno)
        {
            $idnum = trim($idno);
            $stmt = "SELECT ce.emp_party_id, ce.* FROM company_employees ce INNER JOIN employee e on ce.emp_party_id = e.party_id WHERE ce.party_id = '$company_id' and e.employee_code = '$idnum'";
            return $this->connection->query($stmt, array());
        }

       public function get_employee_shift_by_dayno_and_otdateformat($company_id, $emppartyid, $dayno, $otdateformat)
        {
            $stmt = "SELECT s.* FROM comp_emp_special_shift cess
            INNER JOIN shift s ON cess.shift_id = s.shift_id
            WHERE cess.party_id = '$company_id' and cess.emp_party_id = '$emppartyid' and cess.day_no = $dayno and cess.from_date <= '" . $otdateformat . " 23:59:59' and ( cess.from_date >= '" . $otdateformat . " 00:00:00' OR cess.from_date IS NULL)";

            return $this->connection->query($stmt, array());
        }


                
        public function get_employee_attendance_by_datefrom_datethru($company_id, $emppartyid, $datefrom, $datethru)
        {
            $datefrom = $datefrom . ' 00:00:00';
            $datethru = $datethru . ' 23:59:59';

            $stmt = "SELECT * FROM emp_attendance WHERE party_id = :company_id AND emp_party_id = :emppartyid AND att_date >= :datefrom AND att_date <= :datethru ORDER BY att_date DESC";
            $param_str = array(
                ':company_id' => $company_id,
                ':emppartyid' => $emppartyid,
                ':datefrom' => $datefrom,
                ':datethru' => $datethru
            );

            return $this->connection->query($stmt, $param_str);
        }


        public function insert_com_emp_overtime_1($data_arr)
        {
            try {

                //BEGIN TRANSACTION
                $this->connection->begin_transaction();
                $stmt = "INSERT INTO com_emp_overtime (party_id, emp_party_id, ot_date, mins, time_in, time_out, remarks, status)
                VALUES (:companyid, :empid, :otdate, CONVERT(INT, :mins1), :timein, :timeout, :remarks, :status)";

                $param_str = array(
                    ':companyid' => $data_arr['companyid'],
                    ':empid' => $data_arr['empid'],
                    ':otdate' => $data_arr['otdate'],
                    ':mins1' => $data_arr['mins'],
                    ':timein' => $data_arr['timein'],
                    ':timeout' => $data_arr['timeout'],
                    ':remarks' => $data_arr['remarks'],
                    ':status' => $data_arr['status'],
                );


                $this->connection->execute($stmt, $param_str);



                $this->connection->commit();
                return '1|Transaction Successfully Completed';

                // return $param_str;
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '-1|There was a problem while saving the data not peba' . $e->getMessage();
            }
        }


        public function insert_employee_leave(){

            $this->connection->begin_transaction();
           $stmt = "INSERT INTO com_emp_leave (party_id, emp_party_id, leave_id, date_from, leave_sched, remarks, date_encoded) VALUES ('00004177', '00006264', CONVERT(INT, '14'), '12/18/2025', CONVERT(INT, '1'), 'fadsf', '12/17/2025 09:05:15')";

             $this->connection->execute($stmt, array());
    
            $this->connection->commit();
            return '1|Transaction Successfully Completed';
        }

        public function get_employee_active_allowances($company_id, $employee_id)
        {
       

            $this->connection->begin_transaction();

            $sqlquery = "SELECT ceal.*,
                CONVERT(VARCHAR(10), ceal.start_date, 101) + ' ' +CONVERT(VARCHAR(8), ceal.start_date, 108) AS startdates, a.*, ss.*
                FROM com_emp_all_list as ceal JOIN allowance as a ON ceal.allowance_id = a.allowance_id JOIN stat_schedule as ss ON ceal.sched_id = ss.sched_id
				WHERE ceal.party_id = :party_id AND ceal.emp_party_id = :emp_party_id AND ceal.status = '1' ORDER BY ceal.start_date DESC ";

            $data = $this->connection->query(
                $sqlquery,
                array(
                    ':emp_party_id' => $employee_id,
                    ':party_id' => $company_id
                )
            );

            $this->connection->commit();

            return $data;
        }


        public function get_no_end_of_month_salary($company_id, $branch, $department, $subdepartmentno, $emppartyid, $salsched, $paydate)
        {
            $longmonth = date('F', strtotime($paydate));
            $mmonth = (int) date('m', strtotime('-5 days', strtotime($paydate)));
            $myear = (int) date('Y', strtotime('-5 days', strtotime($paydate)));

            $month = (int) date('m', strtotime($paydate));
            $year = (int) date('Y', strtotime($paydate));
            $day = (int) date('d', strtotime($paydate));

            $ifbranch = $branch <> 'ALL' ? "
			AND
				ceb.branch_id = '" . $branch . "'" : "";

            $ifdepartment = $department <> 'ALL' ? "
			AND
				ced.dept_id = '" . $department . "'" : "";

            $ifsubdept = $subdepartmentno <> 'ALL' ? "
            INNER JOIN
					com_emp_sub_dept as cesd
				ON
					cesd.emp_party_id = cessr.emp_party_id
				AND
					cesd.party_id = cessr.party_id
				AND
					cesd.rec_status = '1'
				AND
					cesd.sub_dept_no = '" . $subdepartmentno . "'" : "";

            $ifempartyid = $emppartyid <> 'ALL' ? "
            AND
				cessr.emp_party_id = '" . $emppartyid . "'" : "";

            $this->connection->begin_transaction();

            $stmt = "SELECT DISTINCT
							p.first_name as fname, upper(p.last_name)as lname, p.suffix p_suffix, p.middle_name as mname,
							d.dept_code,d.description as deptdescript,sd.sub_dept_code, sd.description as subdeptdescript,
							e.employee_code,
							cessr.emp_party_id,
							cessr.sss_base_salary, 
							cessr.sss_ee,
							cessr.sss_er,
							cessr.sss_ec,
							cessr.hdmf,
							cessr.hdmf_er,
							cessr.phic,
							cessr.phic_er,cessr.month_covered
						FROM
							com_emp_stat_sum_report  as cessr

							INNER JOIN 
									company_employees as ce 
								ON 
									ce.emp_party_id = cessr.emp_party_id
								AND 
									ce.party_id = cessr.party_id

							INNER JOIN
									(party as p
										LEFT JOIN
											employee as e
										ON
											e.party_id = p.party_id)
								ON
									p.party_id = cessr.emp_party_id
							INNER JOIN
									comp_emp_branch as ceb
								ON
									ceb.emp_party_id = cessr.emp_party_id
								AND
									ceb.party_id = cessr.party_id
								AND
									ceb.rec_status = '1'
										" . $ifbranch . "

							INNER JOIN
									(comp_emp_dept as ced
										LEFT JOIN
											department as d
										ON
											ced.dept_id = d.dept_id)
								ON
									ced.emp_party_id = cessr.emp_party_id
								AND
									ced.party_id = cessr.party_id
								AND
									ced.rec_status = '1'
										" . $ifdepartment . "
										" . $ifsubdept . "
							INNER JOIN 
									com_emp_salary_sched as cess 
								ON 
									cess.party_id = cessr.party_id
								AND 
									cess.emp_party_id = cessr.emp_party_id
								AND 
									cess.rec_status = '1'
								AND 
									cess.day_no = '" . $salsched . "'

							LEFT JOIN
									(com_emp_sub_dept as cesd2
										INNER JOIN
											sub_department as sd
										ON
											cesd2.sub_dept_no = sd.sub_dept_no)
								ON
									cesd2.emp_party_id = cessr.emp_party_id
								AND
									cesd2.party_id =  cessr.party_id
								AND
									cesd2.rec_status =  '1'

						WHERE
							cessr.party_id = '" . $company_id . "'
                            ". $ifempartyid . "
						AND 
							cessr.sss_base_salary > 0
						AND 
							DATEPART(month, cessr.month_covered) = " . $mmonth . "
						AND
							DATEPART(year, cessr.month_covered) = " . $myear . "
						AND 
						NOT EXISTS
								(SELECT cp.emp_party_id
							FROM 
								com_emp_payslip as cp
							WHERE 
								cessr.emp_party_id = cp.emp_party_id
							AND
								cessr.party_id = cp.party_id
							AND 
								cp.net_pay > 0
							AND 
								DATEPART(month, cp.payslip_date) = " . $month . "
							AND 
								DATEPART(year, cp.payslip_date) = " . $year . "
							AND 
								DATEPART(day, cp.payslip_date) = " . $day . " )
						ORDER BY
							lname, fname ASC";

            $data = $this->connection->query($stmt, array());
            if(!$data){
                $this->connection->rollback();
                return array();
                exit;
            }

            $this->connection->commit();

            return $data;


        }

        public function get_com_salary_schedule_no_month_earnings($company_id)
        {
            $stmt = "SELECT * FROM com_salary_schedule csc 
            INNER JOIN days_dtl dd ON csc.day_no = dd.day_no 
            INNER JOIN frequency f ON csc.freq_cd = f.freq_cd AND f.freq_cd = dd.freq_cd
            WHERE csc.party_id = '$company_id' and csc.rec_status = '1'";
            return $this->connection->query($stmt, array());
        }

        public function get_absences_realtime_reports($company_id, $branchid, $departmentid, $subdepartmentno, $emppartyid)
        {

            try {
                if ($branchid <> 'ALL') {
                    $ifbranch = "
                AND
                    ceb.branch_id = '" . $branchid . "'";
                } else {
                    $ifbranch = "";
                }

                if ($departmentid <> 'ALL') {
                    $ifdepartment = "
                AND
                    ced.dept_id = '" . $departmentid . "'";
                } else {
                    $ifdepartment = "";
                    $ifdepartmentdec = "";
                }

                if ($subdepartmentno <> 'ALL') {
                    $ifsubdept = "
                    INNER JOIN
                            com_emp_sub_dept as cesd
                        ON
                            cesd.emp_party_id = ce.emp_party_id
                        AND
                            cesd.party_id = ce.party_id
                        AND
                            cesd.rec_status = '1'
                        AND
                            cesd.sub_dept_no = '" . $subdepartmentno . "'";
                } else {
                    $ifsubdept = "";
                }
                if ($emppartyid <> 'ALL') {
                    $ifempparty = "
                        AND
                            ce.emp_party_id = '" . $emppartyid . "'";
                } else {
                    $ifempparty = "";
                }

                $stmt = "SELECT
                    e.employee_code,
                    p.first_name as fname, upper(p.last_name) as lname, p.suffix as s, p.middle_name as mname,
                    d.dept_code,d.description as deptdescript,
                    sd.sub_dept_code, sd.description as subdeptdescript,
                    ce.emp_party_id
                FROM
                    company_employees as ce
                INNER JOIN
                        (party as p
                            LEFT JOIN
                                employee as e
                            ON
                                e.party_id = p.party_id)
                    ON
                        p.party_id = ce.emp_party_id

                INNER JOIN
                        comp_emp_branch as ceb
                    ON
                        ceb.emp_party_id = ce.emp_party_id
                    AND
                        ceb.party_id = ce.party_id
                    AND
                        ceb.rec_status = '1'
                            " . $ifbranch . "

                INNER JOIN
                        (comp_emp_dept as ced
                            LEFT JOIN
                                department as d
                            ON
                                ced.dept_id = d.dept_id)
                    ON
                        ced.emp_party_id = ce.emp_party_id
                    AND
                        ced.party_id = ce.party_id
                    AND
                        ced.rec_status = '1'
                            " . $ifdepartment . "
                            " . $ifsubdept . "

                LEFT JOIN
                        (com_emp_sub_dept as cesd2
                            INNER JOIN
                                sub_department as sd
                            ON
                                cesd2.sub_dept_no = sd.sub_dept_no)
                    ON
                        cesd2.emp_party_id = ce.emp_party_id
                    AND
                        cesd2.party_id =  ce.party_id
                    AND
                        cesd2.rec_status =  '1'

                WHERE
                    ce.rec_status = '1'
                AND
                    ce.party_id  = '" . $company_id . "'
                        " . $ifempparty . "
                ORDER BY
                    lname,fname ASC";
                    return $this->connection->query($stmt, array());
            } catch (PDOException $e) {
                echo "Error" . $e->getMessage();
            }
        }

        public function get_company_department_byuserid($companyid, $userid)
        {
            try {
                $this->connection->begin_transaction();
                $stmt_query = "SELECT ced.dept_id FROM company_employees ce LEFT JOIN comp_emp_dept ced ON ce.party_id = ced.party_id AND ce.emp_party_id = ced.emp_party_id WHERE ce.party_id = :company_id AND ce.emp_party_id = :userid AND ce.rec_status = '1'";
                $stmt_param_arr = array(
                    ':company_id' => $companyid,
                    ':userid' => $userid
                );

                $data = $this->connection->query($stmt_query, $stmt_param_arr);
                $this->connection->commit();

                return $data;
            } catch (PDOException $th) {
                $this->connection->rollback();
                return '0|Transaction Failed ' . $th->getMessage();
            }
        }

        public function get_emp_leave_by_actual_and_schedule_by_month($company_id, $fromdate, $todate)
        {
            $stmt = "SELECT p.last_name, p.first_name, p.middle_name, l.abbr, cel.date_from FROM com_emp_leave cel
                    INNER JOIN party p on cel.emp_party_id = p.party_id
                    INNER JOIN leaves l ON cel.leave_id = l.leave_id WHERE cel.party_id = '$company_id' and cel.date_from >= '" . $fromdate . " 00:00:00' and cel.date_from <= '" . $todate . " 23:59:59'";
            return $this->connection->query($stmt, array());
        }
        //MEMOS
        public function get_memos_by_company($company_id)
        {
            $stmt = "SELECT DISTINCT * FROM memos WHERE party_id = :companyid GROUP BY memo_id";
            $stmt_param_array = array(
                ':companyid' => $company_id,
            );
            return $this->connection->query($stmt, $stmt_param_array);
        }

        public function get_leave_application_by_companyid($company_id)
        {
            try {
                $dates = $this->getdatedb();
                $dateStart = date('m/d/Y', strtotime('monday this week'));// sample day start is monday which is 01/12/2026
                $dateEnd = date('m/d/Y', strtotime($dates));  //sample day end is 13 days after monday which is 01/25/2026
                $this->connection->begin_transaction();
                $stmt = "SELECT p.first_name, p.last_name, cela.date_applied, cela.status FROM com_emp_leave_app cela left join party p ON cela.emp_party_id = p.party_id WHERE cela.party_id = :companyid AND cela.date_applied >= :dateStart AND cela.date_applied <= :dateEnd";
                $param_str = array(
                    ':companyid' => $company_id,
                    ':dateStart' => $dateStart,
                    ':dateEnd' => $dateEnd
                );
                $data = $this->connection->query($stmt, $param_str);
                $this->connection->commit();
                return array(
                    'datestart' => $dateStart,
                    'dateend' => $dateEnd,
                    'data' => $data
                );
            } catch (ErrorException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed' . $e->getMessage();
            }
        }



    }

    class AdmsDataProvider
    {

        private $connection;
        private $source;


        function __construct($source)
        {
            $this->source = $source;
            $this->connection = new ADMSODBCSql($this->source);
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

        public function getUserInfo()
        {

            try {
                $this->connection->begin_transaction();
                $stmt_query = "SELECT * FROM userinfo ORDER BY badgenumber desc";
                $data = $this->connection->query($stmt_query, array());
                $this->connection->commit();
                return $data;
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed';
            }
        }

        public function iclock($devivce_serial_no)
        {

            try {
                $this->connection->begin_transaction();
                $stmt_query = "SELECT * FROM iclock WHERE sn = :sn";
                $data = $this->connection->query($stmt_query, array(
                    ':sn' => $devivce_serial_no
                ));
                $this->connection->commit();
                return $data;
            } catch (PDOException $e) {
                $this->connection->rollback();
                return '0|Transaction Failed';
            }
        }






    }

    $getData = new getData(CONFIG_SYBASE);

    $getAdmsData = new AdmsDataProvider(CONFIG_ADMS);




    // generate payslipo

    $getData = new getData(CONFIG_SYBASE);

    $currentdate = $getData->getdatedb(); //current date from db 006



    date_default_timezone_set('Asia/Manila');

    $datesh = date("Y-m-d", strtotime('12/04/2025'));
    $dayno = date("w", strtotime($datesh)) + 1;
    // $data =$getData->get_employee_active_allowances('00004177', '00006264');

    // foreach ($data as $value) {

    //     echo $value['startdates'].'</br>';
    // }

    // echo json_encode($getData->get_no_end_of_month_salary('00004177','ALL','ALL','ALL','ALL','057', '12/05/2025')).'</br>';
    // echo json_encode($getData->get_absences_realtime_reports('00004177', 'ALL','ALL','ALL','ALL')).'</br>';
    // echo json_encode($getData->get_company_department_byuserid('00000049', '00025995')).'</br>';
    // echo json_encode($getData->get_employee_attendance_by_datefrom_datethru('00000049', '00025995', '12/15/2025', '01/14/2026')).'</br>';
    // echo json_encode($getData->get_com_salary_schedule_no_month_earnings('00004177')).'</br>';
    echo json_encode($getData->get_leave_application_by_companyid('00000049')).'</br>';
    // echo $dayno.'</br>';
    // echo json_encode($getData->get_employee_shift_by_dayno_and_otdateformat('00004177', '00006264 ', $dayno, '12/04/2025')).'</br>';
    // echo json_encode($getData->get_employee_attendance_by_datefrom_datethru('00004177', '00006264', '12/01/2025', '12/01/2025')).'</br>';
    // echo "CON_MECH_ID MAX: ".json_encode($getData->generate_con_mech_id()).'</br>';
    // echo "SEQUENCE NO MAX: ".json_encode($getData->generate_sequence_no_party_contact_mechanism()).'</br>';
    // echo "LEAVE CREDITS: ".json_encode($getData->get_emp_leave_credits('00000001','00030973')).'</br>';
    // $data_array = array(
    //     'emp_party_id' => '00020750',
    //     'currentDate' => $currentdate,
    // );


                    //    $data_array = array(
                    //     'companyid' => '00004177',
                    //     'empid' => '00006264',
                    //     'otdate' => '12/13/2025 15:00:00',
                    //     'mins' => 120,
                    //     'timein' =>  '12/13/2025 15:00:00',
                    //     'timeout' =>  '12/13/2025 19:00:00',
                    //     'status' => '0',
                    //     'remarks' => '12312'
                    // );


    // $data = $getData->insert_employee_leave();
    // echo json_encode($data);

    // $retValue = explode('|', $data);
    // if ($retValue[0] == 1) {
    //     echo $retValue[1];
    // } else {
    //     echo  $retValue[1];
    // }


    //  DEBUG QUERY
    // foreach ($param as $key => $value) {
    //     $escaped = str_replace("'", "''", $value); // basic escape

    //     // Handle quoted placeholder e.g. ':emp_id'
    //     if (strpos($sql, "'$key'") !== false) {
    //         $sql = str_replace("'$key'", "'" . $escaped . "'", $sql);
    //     } else {
    //         if (is_numeric($value)) {
    //             $sql = str_replace($key, "'" . $value . "'", $sql);
    //         } else {
    //             $sql = str_replace($key, "'" . $escaped . "'", $sql);
    //         }
    //     }
    // }

    // echo $sql;
