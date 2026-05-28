<?php
function view($name, $layout, $model = '')
{
	global $view_bag;
	global $hideHeader;
	global $hideSidebar;
	require(APP_PATH . "views/" . $layout);
}

function is_get()
{
	return $_SERVER['REQUEST_METHOD'] === 'GET';
}

function is_post()
{
	return $_SERVER['REQUEST_METHOD'] === 'POST';
}


//Encrypt AND Decrypt
function encrypt($string, $key)
{
	$result = '';
	for ($i = 0; $i < strlen($string); $i++) {
		$char = substr($string, $i, 1);
		$keychar = substr($key, ($i % strlen($key)) - 1, 1);
		$char = chr(ord($char) + ord($keychar));
		$result .= $char;
	}

	return base64_encode($result);
}

function decrypt($string, $key)
{
	$result = '';
	$string = base64_decode($string);

	for ($i = 0; $i < strlen($string); $i++) {
		$char = substr($string, $i, 1);
		$keychar = substr($key, ($i % strlen($key)) - 1, 1);
		$char = chr(ord($char) - ord($keychar));
		$result .= $char;
	}

	return $result;
}

function sanitize_input($data)
{
    $data = trim($data);
    $data = stripcslashes($data);
    $data = htmlentities($data);
    $data = htmlspecialchars($data);

    return $data;
}

function format_numbers($number)
{
    // Convert the number to a string
    $number_str = (string)$number;

    // Check if the number has a decimal point
    if (strpos($number_str, '.') !== false) {
        // Remove trailing zeros
        $number_str = rtrim(rtrim($number_str, '0'), '.');
    }

    return $number_str;
}

function timeAgo($timestamp, $currentdate)
{
    $diff = strtotime($currentdate) - strtotime($timestamp);

    if ($diff < 60) {
        return "just now";
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return $minutes . " min" . ($minutes > 1 ? "s" : "") . " ago";
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . " hour" . ($hours > 1 ? "s" : "") . " ago";
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . " day" . ($days > 1 ? "s" : "") . " ago";
    } else {
        return date("M d, Y", strtotime($timestamp)); // fallback to date
    }
}


function logs_message($type, $message, $status)
{
	$log_file = '../logs/error_log.txt';
	$time = date('m/d/Y H:i:s');
	$formatted_message = "[$time] [$type] $message [$status]" . PHP_EOL;
	file_put_contents($log_file, $formatted_message, FILE_APPEND);

}



function log_executing_time($label, $start_time)
{
	$execution_time = microtime(true) - $start_time;
	logs_message('INFO', "$label took $execution_time seconds", 200 );
}

function scan_php_file_performance($file, $threshold = 0.5)
{
	if (!file_exists($file)) {
		error_log("File not found: $file");
		return;
	}

	// Start timing
	$start = microtime(true);

	// Turn on output buffering so we don’t print to browser
	ob_start();

	// Include the file (which may run DB operations)
	include $file;

	// Clean buffer (or use ob_get_clean() to fetch content)
	ob_end_clean();

	// End timing
	$end = microtime(true);
	$duration = $end - $start;

	// If it exceeds threshold, log it
	if ($duration > $threshold) {
		$log = date('Y-m-d H:i:s') . " | File: $file | Duration: " . number_format($duration, 4) . "s\n";
		file_put_contents('../app/performance_log.txt', $log, FILE_APPEND);
	}
}

function distributeOT($totalOTHours, $startDate, $maxPerDay = 2, $otStartTime)
{
    $schedule = array();

    $maxMinutes = $maxPerDay * 60;
    $totalMinutes = round($totalOTHours * 60);

    /* TODAY */
    $todayMinutes = min($totalMinutes, $maxMinutes);

    $todayIn  = $startDate . ' ' . $otStartTime;
    $todayOut = date(
        'm/d/Y H:i:s',
        strtotime($todayIn) + ($todayMinutes * 60)
    );

    $schedule[] = array(
        'hours'        => floor($todayMinutes / 60),
        'minutes'      => $todayMinutes % 60,
        'datetime_in'  => $todayIn,
        'datetime_out' => $todayOut
    );

    /* NEXT DAY (ONLY IF EXCESS > 2 HOURS) */
    $remainingMinutes = $totalMinutes - $todayMinutes;

    if ($remainingMinutes > 0) {

        $nextDayMinutes = $remainingMinutes;
        $nextDate = date('m/d/Y', strtotime($startDate));

        $nextIn  = $nextDate . ' ' . $otStartTime;
        $nextOut = date(
            'm/d/Y H:i:s',
            strtotime($nextIn) + ($nextDayMinutes * 60)
        );

        $schedule[] = array(
            'hours'        => floor($nextDayMinutes / 60),
            'minutes'      => $nextDayMinutes % 60,
            'datetime_in'  => $nextIn,
            'datetime_out' => $nextOut
        );
    }


    return $schedule;
}

function getPhpFilesRecursively($dir)
{
	$files = new \RecursiveIteratorIterator(
		new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS),
		\RecursiveIteratorIterator::LEAVES_ONLY
	);


	$phpFiles = array();
	foreach ($files as $file) {
		if ($file->getExtension() === 'php') {
			$phpFiles[] = $file->getFilename();
		}
	}

	return $phpFiles;
}


function getFolderNamesRecursively($dir)
{
    if (!is_dir($dir)) {
        return array(); // return empty if directory not found
    }

    $dirs = new \RecursiveIteratorIterator(
        new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS),
        \RecursiveIteratorIterator::SELF_FIRST
    );

    $folders = array();
    foreach ($dirs as $item) {
        if ($item->isDir()) {
            $folders[] = $item->getFilename(); // only folder name
        }
    }

    return $folders;
}


function removePhpExtension($fileName)
{
	return preg_replace('/\.php$/i', '', $fileName);
}

function removeFileExtension($fileName, $extension){
	return substr($fileName, 0, strrpos($fileName, '.' . $extension));
}


function determineMidOrEndOfTheMonth($dateStr)
{
	// Try to parse MM/DD/YYYY format
	$date = DateTime::createFromFormat('m/d/Y', $dateStr);

	// Handle invalid dates
	if (!$date || $date->format('m/d/Y') !== $dateStr) {
		return "Invalid date: $dateStr";
	}

	$day = (int)$date->format('d');
	$month = $date->format('m');
	$year = $date->format('Y');

	$label = $day < 15 ? 'Mid of the Month' : 'End of the Month';

	// Output as MM/DD/YYYY with label
	return "$month/$day/$year | $label";
}

//convert +6309 to 63909
function convertNumber($number)
{
	return preg_replace('/^630(\d+)/', '63$1', $number);
}

function determineMidOrEndOfTheMonthByScheduled($date, $schedule)
{
	$day = (int)date('d', strtotime($date));
	$year = date('Y', strtotime($date));
	$month = date('m', strtotime($date));

	$mid = "$year-$month-" . str_pad($schedule[0], 2, '0', STR_PAD_LEFT);
	$end = "$year-$month-" . str_pad($schedule[1], 2, '0', STR_PAD_LEFT);

	if ($day >= $schedule[0] && $day <= $schedule[1]) {
		return $end;
	} else {
		return $mid;
	}
}


function checkBirthdate($name, $birthdate) {
	$today = strtotime(date('Y-m-d'));
	$mybirthdate = strtotime($birthdate);

	if (date('m', $today) == date('m', $mybirthdate)) {
		if (date('d', $today) == date('d', $mybirthdate)) {
			return '

					<div class="leave-info-box overflow-hidden" >
						<div id="birthdays"></div>
						<div class="media d-flex align-items-center" >
							<a href="profile.html" class="avatar"><img alt="" src="'.uiAvatatars($name).'"></a>
							<div class="media-body flex-grow-1">
								<div class="text-sm my-0">'.$name.'</div>
							</div>
						</div>
						<div class="row align-items-center mt-3">
							<div class="col-6">
								<h6 class="mb-0">'.date('j M Y', strtotime($birthdate)).'</h6>
								<span class="text-sm text-muted">Todays Birthday</span>
							</div>
							<div class="col-6 text-end" >
								<span class="badge bg-inverse-success">Happy Birthday!</span>
							</div>
						</div>
					</div>

			';
		} elseif (date('d', $mybirthdate) > date('d', $today)) {
			return '
				<div class="leave-info-box">
					<div class="media d-flex align-items-center">
						<a href="profile.html" class="avatar"><img alt="" src="'.uiAvatatars($name).'"></a>
						<div class="media-body flex-grow-1">
							<div class="text-sm my-0">'.$name.'</div>
						</div>
					</div>
					<div class="row align-items-center mt-3">
						<div class="col-6">
							<h6 class="mb-0">'.date('j M Y', strtotime($birthdate)).'</h6>
							<span class="text-sm text-muted">Upcoming Birthday</span>
						</div>
						<div class="col-6 text-end">
							<span class="badge bg-inverse-danger">Upcoming</span>
						</div>
					</div>
				</div>
			';
		}else if (date('d', $mybirthdate) < date('d', $today)) {
			return '
				<div class="leave-info-box">
					<div class="media d-flex align-items-center">
						<a href="profile.html" class="avatar"><img alt="" src="'.uiAvatatars($name).'"></a>
						<div class="media-body flex-grow-1">
							<div class="text-sm my-0">'.$name.'</div>
						</div>
					</div>
					<div class="row align-items-center mt-3">
						<div class="col-6">
							<h6 class="mb-0">'.date('j M Y', strtotime($birthdate)).'</h6>
							<span class="text-sm text-muted">Birthday Passed</span>
						</div>
						<div class="col-6 text-end">
							<span class="badge bg-inverse-warning">Birthday Passed</span>
						</div>
					</div>
				</div>
			';
		}
	} else {
		return `
			<div class="leave-info-box">
				<div class="row align-items-center mt-3">
					<div class="col-6">
						<h6 class="mb-0"></h6>
						<span class="text-sm text-muted">No birthday found on this month</span>
					</div>
					<div class="col-6 text-end">
						<span class="badge bg-inverse-danger">Next Month Upcoming</span>
					</div>
				</div>
			</div>
		`;
	}
}


function uiAvatatars($name){
    $name = "https://ui-avatars.com/api/?name=" . $name;
    return $name;
}


function handleFileUpload($file, $uploadDir, $allowedTypes, $maxSizeMB)
{
    // Basic checks
    if (!isset($file) || !isset($file['tmp_name'])) {
        return array('success' => false, 'error' => 'No file uploaded.');
    }

    if ($file['error'] != 0) {
        return array('success' => false, 'error' => 'Upload error.');
    }

    // File size check
    $maxSize = $maxSizeMB * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        return array('success' => false, 'error' => 'File too large.');
    }

    // Allowed MIME types (fallback-safe)
    if (empty($allowedTypes)) {
        $allowedTypes = array(
            // Images
            'image/jpeg',
            'image/pjpeg',
            'image/png',
            'image/gif',

            // Docs
            'application/pdf',
            'application/msword',
            'application/vnd.ms-excel',
            'application/vnd.ms-powerpoint',
            'text/plain'
        );
    }

    // MIME detection (PHP 5.2 compatible)
    $mime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
    } elseif (function_exists('mime_content_type')) {
        $mime = mime_content_type($file['tmp_name']);
    }

    if (!in_array($mime, $allowedTypes)) {
        return array('success' => false, 'error' => 'Invalid file type.');
    }

    // Create directory if needed
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755);
    }

    // Safe filename
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $newName = uniqid('upload_') . '.' . $ext;
    $destination = rtrim($uploadDir, '/') . '/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return array('success' => false, 'error' => 'Failed to move file.');
    }

    return array(
        'success'  => true,
        'filename' => $newName,
        'path'     => $destination,
        'mime'     => $mime,
        'size_kb'  => round($file['size'] / 1024, 2)
    );
}
