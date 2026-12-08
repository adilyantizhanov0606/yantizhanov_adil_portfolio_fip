<?php

session_start();

require_once('includes/scripts/database.php');

$data = $_POST;


$errors = [];

// validating text inputs

function validateText($value, $fieldName, $minLength, $maxLength) {

    if (empty($value)) {
        return $fieldName . ' cannot be empty';
    }

    if (strlen($value) < $minLength) {
        return $fieldName . ' must be at least ' . $minLength . ' characters';
    }

    if (strlen($value) > $maxLength) {
        return $fieldName . ' cannot exceed ' . $maxLength . ' characters';
    }

    return null;
}

// validate name

$name = $data['name'] ?? '';
$nameError = validateText($name, 'Name', 2, 50);

if ($nameError) {
    $errors['name'] = $nameError;
}

// validate email

$email = $data['email'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address';
}

// validate details

$details = $data['details'] ?? '';
$detailsError = validateText($details, 'Details', 10, 2000);

if ($detailsError) {
    $errors['details'] = $detailsError;
}

// Print errors on the session

$_SESSION['errors'] = $errors;


if (count($errors) > 0) {
    header('Location: index.php#contact');
    exit;
}

$connection = getConnection();

$nameDB = mysqli_real_escape_string($connection, $name);
$emailDB = mysqli_real_escape_string($connection, $email);
$detailsDB = mysqli_real_escape_string($connection, $details);

$query = "INSERT INTO contact_form (name, email, details)
VALUES ('$nameDB', '$emailDB', '$detailsDB')";

if (!mysqli_query($connection, $query)) {
    $_SESSION['errors']['database'] = 'Could not save your message';
    header('Location: index.php#contact');
    exit;
}

mysqli_close($connection);

// Send answers to my email

$to = 'adkyant@gmail.com';
$subject = 'New Portfolio Message';

$message = "New Portfolio Inquiry\n\n";

$message .= "Name: " . $name . "\n";
$message .= "Email: " . $email . "\n";
$message .= "Details: " . $details . "\n";

$_SESSION['success'] = mail($to, $subject, $message);


header('Location: success.html');
exit;