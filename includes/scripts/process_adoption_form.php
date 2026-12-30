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

// FIRST NAME
if (!checkRequired($firstName)) {
    $errors['firstName'] = 'First Name must be filled out!';
} elseif (!checkLength($firstName, 3, 50)) {
    $errors['firstName'] = 'First Name must be between 3 and 50 characters.';
}

// LAST NAME
if (!checkRequired($lastName)) {
    $errors['lastName'] = 'Last Name must be filled out!';
} elseif (!checkLength($lastName, 3, 50)) {
    $errors['lastName'] = 'Last Name must be between 3 and 50 characters.';
}

// EMAIL
if (!checkRequired($email)) {
    $errors['email'] = 'Email must be filled out!';
} elseif (!checkEmail($email)) {
    $errors['email'] = 'Email must be in a correct format!';
} elseif (!checkLength($email, 5, 100)) {
    $errors['email'] = 'Email must be between 5 and 100 characters.';
}

// COUNTRY
if (!checkRequired($country)) {
    $errors['country'] = 'Must pick a Country!';
} elseif (strlen($formInput['country']) < 2 || strlen($formInput['country']) > 100) {
    $errors['country'] = 'Country must be between 2 and 100 characters.';
}

// CITY
if (!checkRequired($city)) {
    $errors['city'] = 'Must pick a City!';
} elseif (strlen($formInput['city']) < 2 || strlen($formInput['city']) > 100) {
    $errors['city'] = 'City must be between 2 and 100 characters.';
}

// OCCUPATION
if (!checkRequired($occupation)) {
    $errors['occupation'] = 'Must pick an Occupation!';
} elseif (strlen($formInput['occupation']) < 2 || strlen($formInput['occupation']) > 100) {
    $errors['occupation'] = 'Occupation must be between 2 and 100 characters.';
}


// SECTION 2: MULTIPLE CHOICE QUESTIONS

// 1.
$pets = $formInput['pets'] ?? [];

// These are the allowed pets from the form.
$allowedPets = ['Hamster', 'Fish', 'Bird', 'Dog', 'Cat', 'Turtle'];

// Checks if at least one is selected.
if (!is_array($pets) || empty($pets)) {
    $errors['pets'] = 'Please select at least one animal.';
} else {
    // It runs a loop through the pets array 
    // to check if approved animals are selected.
    foreach ($pets as $pet) {
        if (!in_array($pet, $allowedPets, true)) {
            $errors['pets'] = 'Please select only animals from the list.';
            break;
        }
    }
}

// 2.
$petQuality = $formInput['qualities'] ?? [];

$petQualities = ['Playful', 'Calm', 'Affectionate', 'Independent'];

if (!is_array($petQuality) || empty($petQuality)) {
    $errors['qualities'] = 'Please select at least one quality.';
} else {
    foreach ($petQuality as $qualities) {
        if (!in_array($qualities, $petQualities, true)) {
            $errors['qualities'] = 'Please select any qualities from the list.';
            break;
        }
    }
}

// 3.
$petCompanion = $formInput['companions'] ?? [];

$petCompanions = ['One', 'Two', 'Three'];

if (!is_array($petCompanion) || empty($petCompanion)) {
    $errors['companions'] = 'Please select at least one number.';
} else {
    foreach ($petCompanion as $companions) {
        if (!in_array($companions, $petCompanions, true)) {
            $errors['companions'] = 'Please select at least a number from the list.';
            break;
        }
    }
}


// SECTION 3: LONG FORMAT QUESTIONS

// 1.
$whyAdopt = $formInput['why_adopt'] ?? '';
$previousExperience = $formInput['prev_exp'] ?? '';

if (!checkRequired($whyAdopt)) {
    $errors['why_adopt'] = 'Please explain why you want to adopt.';
} elseif (!checkLength($whyAdopt, 10, 1000)) {
    $errors['why_adopt'] = 'Your answer must be between 10 and 1000 characters.';
}

// 2.
if (!checkRequired($previousExperience)) {
    $errors['prev_exp'] = 'Please describe your previous experience with animals.';
} elseif (!checkLength($previousExperience, 10, 1000)) {
    $errors['prev_exp'] = 'Your answer must be between 10 and 1000 characters.';
}


// SECTION 4: SINGLE-SELECT QUESTIONS

// 1.
$petTime = $formInput['pet_time'] ?? '';

$dailyTime = ['2-4 hours daily', '3-6 hours daily', '4-8 hours daily', '10-14 hours daily', 'Other'];

if (!checkOption($petTime, $dailyTime)) {
    $errors['pet_time'] = 'Please select a valid time range.';
}

// 2.
$petSize = $formInput['pet_size'] ?? '';

$allowedSizes = ['Small', 'Medium', 'Large'];

if (!checkOption($petSize, $allowedSizes)) {
    $errors['pet_size'] = 'Please select a valid pet size.';
}

// 3.
$petFinance = $formInput['pet_finance'] ?? '';

$financeExp = ['Yes', 'No'];

if (!checkOption($petFinance, $financeExp)) {
    $errors['pet_finance'] = 'Please select a valid answer.';
}

// 4.
$petApt = $formInput['pet_apt'] ?? '';

$liveApt = ['Yes, I live in an apartment/suite/building that allows pets.', 'No, I live in an apartment/suite/building that does not allow pets.'];

if (!checkOption($petApt, $liveApt)) {
    $errors['pet_apt'] = 'Please select a valid answer.';
}


// SECTION 5: ATYPICAL FIELDS
if (!checkRequired($phone)) {
    $errors['phone'] = 'Phone must be filled out!';
} elseif (!checkPhone($phone)) {
    $errors['phone'] = 'Phone must contain 7 to 15 digits only.';
}

if (!checkRequired($meetingDate)) {
    $errors['meeting_date'] = 'Date must be filled out!';
}  elseif (!checkMeetingDate($meetingDate)) {
    $errors['meeting_date'] = 'Please select either Today or a valid Future Date.';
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
