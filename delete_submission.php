<?php
include 'config.php';

$department_id = $_POST['department_id'];
$submission_id = $_POST['submission_id'];

$stmt = $conn->prepare("SELECT file_path FROM submission_records WHERE department_id=? AND submission_id=?");
$stmt->bind_param("ii", $department_id, $submission_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

if ($result && file_exists($result['file_path'])) {
    unlink($result['file_path']); // delete file
}

// delete record from database
$del = $conn->prepare("DELETE FROM submission_records WHERE department_id=? AND submission_id=?");
$del->bind_param("ii", $department_id, $submission_id);
$del->execute();

// Redirect
$dept_code = $_POST['dept_code'] ?? '';
header("Location: department.php?dept=".$dept_code);
exit;
