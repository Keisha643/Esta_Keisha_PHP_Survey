<?php

session_start();


// This retrieves submitted data forms.
$data = $_POST;


// Stores validation errors.
$errors = [];


// SECTION 1: SHORT-TEXT QUESTIONS
$firstName = $data['firstName'];
if (strlen($firstName) < 3) {
    $errors[] = 'First name must be at least 3 characters';
}
if (empty($firstName)) {
    $errors[] = 'First name cannot be empty';
}

$lastName = $data['lastName'];
if (strlen($lastName) < 3) {
    $errors[] = 'Last name must be at least 3 characters';
}
if (empty($lastName)) {
    $errors[] = 'Last name cannot be empty';
}

$email = $data['email'];
if (strlen($email) < 5) {
    $errors[] = 'Email must be at least 5 characters';
}
if (empty($email)) {
    $errors[] = 'Email cannot be empty';
}

$phone = $data['phone'];
if (strlen($phone) < 7) {
    $errors[] = 'Phone must be at least 7 characters';
} 
if (empty($phone)) {
    $errors[] = 'Phone cannot be empty';
}


// SECTION 5: ATYPICAL FIELDS
$meetingDate = trim($data['meeting_date'] ?? '');

if ($meetingDate === '') {
    $errors['meeting_date'] = 'Please select a meeting date.';
} else {
    $date = DateTime::createFromFormat('!Y-m-d', $meetingDate);

    if (!$date || $date->format('Y-m-d') !== $meetingDate) {
        $errors['meeting_date'] = 'Please enter a valid date.';
    } elseif ($meetingDate < date('Y-m-d')) {
        $errors['meeting_date'] = 'Please select today or a future date.';
    }
}


$phone = trim($data['phone'] ?? '');

if ($phone === '') {
    $errors['phone'] = 'Telephone number is required.';
} elseif (!preg_match('/^[0-9()+.\s-]+$/', $phone)) {
    $errors['phone'] = 'Please enter a valid telephone number.';
} else {
    $phoneDigits = preg_replace('/\D/', '', $phone);

    if (strlen($phoneDigits) < 10 || strlen($phoneDigits) > 15) {
        $errors['phone'] = 'Telephone number must contain 10 to 15 digits.';
    }
}


$petColor = trim($data['pet_color'] ?? '');

if ($petColor === '') {
    $errors['pet_color'] = 'Please select a colour.';
} elseif (!preg_match('/^#[0-9a-fA-F]{6}$/', $petColor)) {
    $errors['pet_color'] = 'Please select a valid colour.';
}


$_SESSION['old'] = $data;

if (count($errors) > 0) {

    $_SESSION['errors'] = $errors;

    $_SESSION['formMessage'] =
        'Please correct the highlighted questions before submitting.';

    header('Location: ../../index.php');
    exit;
}


// The email functionality will be added here.
// This does not mark the submission successful until the email
// has actually been sent.
$_SESSION['formMessage'] =
    'Your answers passed validation. Email submission is not configured yet.';

header('Location: ../../index.php');
exit;
