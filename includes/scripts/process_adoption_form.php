<?php

session_start();

//This is where your helper functions would go, 
// inside the helpers.php file.
require_once __DIR__ . '/../helpers.php';

// It only accept POST requests.
$requestType = $_SERVER['REQUEST_METHOD'];

if ($requestType !== 'POST') {
    http_response_code(500);
    exit('Must be a POST request!');
}

// This retrieves submitted data forms.
$formInput = $_POST;


// Stores validation errors.
$errors = [];

// Retrieve submitted values for the email.
$firstName = $formInput['firstName'] ?? '';
$lastName = $formInput['lastName'] ?? '';
$email = $formInput['email'] ?? '';
$country = $formInput['country'] ?? '';
$city = $formInput['city'] ?? '';
$occupation = $formInput['occupation'] ?? '';
$phone = $formInput['phone'] ?? '';
$meetingDate = $formInput['meeting_date'] ?? '';


// SECTION 1: SHORT-TEXT QUESTIONS
if (empty($formInput['firstName'])) {
    $errors['firstName'] = 'First Name must be filled out!';
} elseif (strlen($formInput['firstName']) < 3 || strlen($formInput['firstName']) > 50) {
    $errors['firstName'] = 'First Name must be between 2 and 15 characters.';
}

if (empty($formInput['lastName'])) {
    $errors['lastName'] = 'Last Name must be filled out!';
} elseif (strlen($formInput['lastName']) < 3 || strlen($formInput['lastName']) > 50) {
    $errors['lastName'] = 'Last Name must be between 2 and 15 characters.';
}

if (empty($formInput['email'])) {
    $errors['email'] = 'Email must be filled out!';
} elseif (strlen($formInput['email']) < 5 || strlen($formInput['email']) > 100) {
    $errors['email'] = 'Email must be between 5 and 100 characters.';
}

if (empty($formInput['country'])) {
    $errors['country'] = 'Must pick a Country!';
} elseif (strlen($formInput['country']) < 2 || strlen($formInput['country']) > 100) {
    $errors['country'] = 'Country must be between 2 and 100 characters.';
}

if (empty($formInput['city'])) {
    $errors['city'] = 'Must pick a City!';
} elseif (strlen($formInput['city']) < 2 || strlen($formInput['city']) > 100) {
    $errors['city'] = 'City must be between 2 and 100 characters.';
}

if (empty($formInput['occupation'])) {
    $errors['occupation'] = 'Must pick an Occupation!';
} elseif (strlen($formInput['occupation']) < 2 || strlen($formInput['occupation']) > 100) {
    $errors['occupation'] = 'Occupation must be between 2 and 100 characters.';
}

if (empty($formInput['phone'])) {
    $errors['phone'] = 'Phone must be filled out!';
} elseif (strlen($formInput['phone']) < 2 || strlen($formInput['phone']) > 100) {
    $errors['phone'] = 'Phone must have at least 7 characters.';
}

if (empty($formInput['meetingDate'])) {
    $errors['meetingDate'] = 'Date must be filled out!';
} elseif (strlen($formInput['meetingDate']) < 2 || strlen($formInput['meetingDate']) > 100) {
    $errors['meetingDate'] = 'Must choose either Today or a Date.';
}


// $_SESSION is a special array variable that persists between pages if session_start()
// is called at the top of the page
$_SESSION['form_errors'] = $errors;

if (count($errors) === 0) {
    $to = 'anyname@email.com';
    $subject = 'New Adoption Request';
    
    $message = '';
    $message .= '<h1>New Adoption Request</h1>';
    $message .= '<ul>';
    $message .= '<li>First Name: ' . $firstName . '</li>';
    $message .= '<li>Last Name:' . $lastName . '</li>';
    $message .= '<li>Email: ' . $email . '</li>';
    $message .= "Country: " . $country . "\n";
    $message .= "City: " . $city . "\n";
    $message .= "Occupation: " . $occupation . "\n";
    $message .= "Phone: " . $phone . "\n";
    $message .= "Meeting Date: " . $meetingDate . "\n";
    $message .= '</ul>';

    // On local setups (MAMP/WAMP, etc.), mail() typically does NOT actually
    // send email; because this requires a local mail server to be set up.
    // WAMP / MAMP DO NOT include a local mail server;
    // Hosting servers will typically include a mail server, allowing this method to work!
    $mailSent = mail($to, $subject, $message);

    $_SESSION['success'] = $mailSent;

     if ($mailSent) {
        $_SESSION['formMessage'] =
            'Your adoption application was submitted successfully.';
    } else {
        $_SESSION['formMessage'] =
            'Your application passed validation, but the email could not be sent.';
    }
}


// The header() sets a header in the response.
// The "Location:" header causes 
// the browser to redirect.
header('Location: ../../index.php');
