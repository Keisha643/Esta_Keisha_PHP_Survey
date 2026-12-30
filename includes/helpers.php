<?php


// It checks if a field 
// has been filled out.
function checkRequired($value) {
    if (empty(trim($value))) {
        return false;
    }

    return true;
}

// It checks if the answer has 
// the correct number of characters.
function checkLength($value, $min, $max) {
    if (strlen($value) < $min || strlen($value) > $max) {
        return false;
    }

    return true;
}

// It checks if an email address is valid.
function checkEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    return true;
}

// It checks whether an option is valid.
function checkOption($value, $allowedOptions) {
    if (!in_array($value, $allowedOptions, true)) {
        return false;
    }

    return true;
}


// ATYPICAL FIELDS

// Checks if a phone number contains 7 to 15 digits.
function checkPhone($phone) {
    if (strlen($phone) < 7 || strlen($phone) > 15) {
        return false;
    }

    if (!ctype_digit($phone)) {
        return false;
    }

    return true;
}

// Checks if a meeting date is valid.
function checkMeetingDate($meetingDate) {
    $date = DateTime::createFromFormat('!Y-m-d', $meetingDate);

    if (!$date || $date->format('Y-m-d') !== $meetingDate) {
        return false;
    }

    if ($meetingDate < date('Y-m-d')) {
        return false;
    }

    return true;
}
