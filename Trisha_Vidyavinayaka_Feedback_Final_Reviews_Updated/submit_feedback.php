<?php
session_start();
require_once 'db.php';

function clean($v){ return trim((string)$v); }

$user_type = clean($_POST['user_type'] ?? '');
$name = clean($_POST['name'] ?? '');
$course = null;
$section = null;

$allowed = ['Student','Staff','Non-Teaching Staff'];

if (!in_array($user_type, $allowed, true) || $name === '') {
    $_SESSION['error'] = 'Please enter your name and select your category.';
    header('Location: feedback.php');
    exit;
}

if ($user_type === 'Student') {
    $course = clean($_POST['course'] ?? '');
    $section = clean($_POST['section'] ?? '');

    if ($course === '' || $section === '') {
        $_SESSION['error'] = 'Please select Course / Class and Section.';
        header('Location: feedback.php');
        exit;
    }
}

$ratings = [];
for ($i = 1; $i <= 5; $i++) {
    $v = filter_var($_POST['q'.$i] ?? null, FILTER_VALIDATE_INT);

    if ($v === false || $v < 1 || $v > 5) {
        $_SESSION['error'] = 'Please answer all five review questions using the star rating.';
        header('Location: feedback.php');
        exit;
    }

    $ratings[] = $v;
}

$sql = "INSERT INTO feedback
        (user_type, name, course, section, q1, q2, q3, q4, q5)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    $_SESSION['error'] = 'Database error: unable to prepare the submission.';
    header('Location: feedback.php');
    exit;
}

$stmt->bind_param(
    'ssssiiiii',
    $user_type,
    $name,
    $course,
    $section,
    $ratings[0],
    $ratings[1],
    $ratings[2],
    $ratings[3],
    $ratings[4]
);

if (!$stmt->execute()) {
    $_SESSION['error'] = 'Unable to save feedback. Please try again.';
    header('Location: feedback.php');
    exit;
}

$stmt->close();
$conn->close();

header('Location: success.php');
exit;
?>
