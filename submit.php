<?php
declare(strict_types=1);

const ALLOWED_ISSUES = [
    'Roads and Infrastructure', 'Water Supply', 'Waste and Sanitation',
    'Street Lighting', 'Drainage', 'Other'
];
const ALLOWED_PRIORITIES = ['Low', 'Medium', 'High'];
const MAX_UPLOAD_BYTES = 2097152;

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function page(string $title, string $body): void
{
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>' . e($title) . '</title><link rel="stylesheet" href="vendor/bootstrap.min.css">'
        . '<link rel="stylesheet" href="style.css"></head><body>'
        . '<header class="page-header"><div class="container"><h1>Public Grievances Submission Form</h1>'
        . '<p>Submit a complaint about public services or civic issues in your area.</p></div></header>'
        . '<main class="container form-container"><div class="form-box">' . $body . '</div></main>'
        . '<footer class="page-footer"><p>Web Programming Lab &middot; Assignment 2</p></footer></body></html>';
    exit;
}

function errorPage(string $message): void
{
    page('Submission error', '<div class="alert alert-danger"><h2 class="h4">Submission could not be completed</h2><p>'
        . e($message) . '</p></div><a class="btn btn-primary" href="index.html">Back to form</a>');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorPage('Please submit the grievance using the form.');
}

$required = ['full_name', 'email', 'mobile', 'city', 'subject', 'issue_location', 'priority', 'description'];
$values = [];
foreach ($required as $field) {
    $values[$field] = trim((string)($_POST[$field] ?? ''));
}

$limits = ['full_name' => 100, 'email' => 150, 'city' => 100, 'subject' => 120, 'issue_location' => 200, 'description' => 1500];
$errors = [];
foreach ($limits as $field => $limit) {
    if ($values[$field] === '') {
        $errors[] = 'All required fields must be filled in.';
        break;
    }
    if (mb_strlen($values[$field]) > $limit) {
        $errors[] = ucfirst(str_replace('_', ' ', $field)) . " must be {$limit} characters or fewer.";
    }
}
if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
if (!preg_match('/^[0-9]{10}$/', $values['mobile'])) {
    $errors[] = 'Mobile number must contain exactly 10 digits.';
}
if (mb_strlen($values['description']) < 20) {
    $errors[] = 'Description must contain at least 20 characters.';
}
if (!in_array($values['priority'], ALLOWED_PRIORITIES, true)) {
    $errors[] = 'Select a valid priority.';
}

$issues = $_POST['issue_types'] ?? [];
$invalidIssues = !is_array($issues) || count($issues) < 1;
if (!$invalidIssues) {
    foreach ($issues as $issue) {
        if (!is_string($issue) || !in_array($issue, ALLOWED_ISSUES, true)) {
            $invalidIssues = true;
            break;
        }
    }
}
if ($invalidIssues) {
    $errors[] = 'Select at least one valid issue type.';
} else {
    $issues = array_values(array_unique($issues));
}

$uploadedFilename = null;
$storedPath = null;
$file = $_FILES['attachment'] ?? null;
if (is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errors[] = 'The attachment upload failed.';
    } elseif (($file['size'] ?? 0) > MAX_UPLOAD_BYTES) {
        $errors[] = 'Attachment must be 2 MB or smaller.';
    } elseif (!is_uploaded_file($file['tmp_name'] ?? '')) {
        $errors[] = 'The attachment could not be verified.';
    } else {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $allowedMimes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
        if (!isset($allowedMimes[$mime])) {
            $errors[] = 'Attachment must be a JPG, PNG or PDF file.';
        } else {
            $uploadedFilename = bin2hex(random_bytes(16)) . '.' . $allowedMimes[$mime];
            $uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'uploads';
            if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0700, true)) {
                $errors[] = 'The upload directory is not available.';
            } else {
                $storedPath = $uploadDirectory . DIRECTORY_SEPARATOR . $uploadedFilename;
                if (!move_uploaded_file($file['tmp_name'], $storedPath)) {
                    $errors[] = 'The attachment could not be saved.';
                    $storedPath = null;
                }
            }
        }
    }
}

if ($errors) {
    if ($storedPath && is_file($storedPath)) {
        unlink($storedPath);
    }
    errorPage(implode(' ', array_unique($errors)));
}

$transactionStarted = false;
try {
    require __DIR__ . '/db.php';
    if (!$db->begin_transaction()) {
        throw new RuntimeException('Could not start the grievance transaction.');
    }
    $transactionStarted = true;

    $issueJson = json_encode($issues, JSON_THROW_ON_ERROR);
    $insert = $db->prepare('INSERT INTO grievances (full_name, email, mobile, city, subject, issue_location, issue_types, priority, description, attachment_filename) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    if (!$insert) {
        throw new RuntimeException('Could not prepare the grievance record.');
    }
    $insert->bind_param('ssssssssss', $values['full_name'], $values['email'], $values['mobile'], $values['city'], $values['subject'], $values['issue_location'], $issueJson, $values['priority'], $values['description'], $uploadedFilename);
    if (!$insert->execute()) {
        throw new RuntimeException('Could not save the grievance record.');
    }
    $id = $db->insert_id;
    $insert->close();

    $select = $db->prepare('SELECT id, full_name, email, mobile, city, subject, issue_location, issue_types, priority, description, attachment_filename, submitted_at FROM grievances WHERE id = ?');
    if (!$select || !$select->bind_param('i', $id) || !$select->execute()) {
        throw new RuntimeException('Could not query the saved grievance.');
    }
    $result = $select->get_result();
    $record = $result ? $result->fetch_assoc() : null;
    $select->close();
    if (!$record) {
        throw new RuntimeException('The saved grievance could not be retrieved.');
    }

    // Keep the insert pending until the saved record is available for confirmation.
    if (!$db->commit()) {
        throw new RuntimeException('Could not commit the grievance record.');
    }
    $transactionStarted = false;
} catch (Throwable $exception) {
    $canRemoveAttachment = !$transactionStarted;
    if ($transactionStarted) {
        try {
            $canRemoveAttachment = $db->rollback();
        } catch (Throwable $rollbackException) {
            error_log($rollbackException->getMessage());
        }
        if (!$canRemoveAttachment) {
            error_log('Grievance rollback failed. Keeping the attachment because the database state could not be confirmed.');
        }
    }
    if ($canRemoveAttachment && $storedPath && is_file($storedPath) && !unlink($storedPath)) {
        error_log('Could not remove the attachment after the grievance failed.');
    }
    error_log($exception->getMessage());
    errorPage('There was a problem saving your grievance. Please try again later.');
}

$recordIssues = json_decode((string)$record['issue_types'], true) ?: [];
$attachmentText = $record['attachment_filename'] ? 'Attached file received.' : 'No attachment provided.';
$body = '<div class="alert alert-success"><h2 class="h4">Grievance submitted successfully</h2><p>Keep this reference number for your records.</p></div>'
    . '<dl class="row"><dt class="col-sm-4">Reference number</dt><dd class="col-sm-8">GRV-' . e((string)$record['id']) . '</dd>'
    . '<dt class="col-sm-4">Submitted</dt><dd class="col-sm-8">' . e((string)$record['submitted_at']) . '</dd>'
    . '<dt class="col-sm-4">Applicant</dt><dd class="col-sm-8">' . e($record['full_name']) . '</dd>'
    . '<dt class="col-sm-4">Email</dt><dd class="col-sm-8">' . e($record['email']) . '</dd>'
    . '<dt class="col-sm-4">Mobile</dt><dd class="col-sm-8">' . e($record['mobile']) . '</dd>'
    . '<dt class="col-sm-4">City</dt><dd class="col-sm-8">' . e($record['city']) . '</dd>'
    . '<dt class="col-sm-4">Subject</dt><dd class="col-sm-8">' . e($record['subject']) . '</dd>'
    . '<dt class="col-sm-4">Location</dt><dd class="col-sm-8">' . e($record['issue_location']) . '</dd>'
    . '<dt class="col-sm-4">Issue types</dt><dd class="col-sm-8">' . e(implode(', ', $recordIssues)) . '</dd>'
    . '<dt class="col-sm-4">Priority</dt><dd class="col-sm-8">' . e($record['priority']) . '</dd>'
    . '<dt class="col-sm-4">Description</dt><dd class="col-sm-8">' . nl2br(e($record['description'])) . '</dd>'
    . '<dt class="col-sm-4">Attachment</dt><dd class="col-sm-8">' . e($attachmentText) . '</dd></dl>'
    . '<a class="btn btn-primary" href="index.html">Submit another grievance</a>';
page('Grievance submitted', $body);
