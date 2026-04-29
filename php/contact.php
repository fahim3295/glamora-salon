<?php
// php/contact.php - Booking Form Handler

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// ===== SANITIZE INPUTS =====
function clean($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

$name    = clean($_POST['name']    ?? '');
$phone   = clean($_POST['phone']   ?? '');
$service = clean($_POST['service'] ?? '');
$date    = clean($_POST['date']    ?? '');
$time    = clean($_POST['time']    ?? '');
$message = clean($_POST['message'] ?? '');

// ===== VALIDATION =====
$errors = [];

if (empty($name))    $errors[] = "Name is required.";
if (empty($phone))   $errors[] = "Phone number is required.";
if (empty($service)) $errors[] = "Please select a service.";
if (empty($date))    $errors[] = "Please choose a date.";
if (empty($time))    $errors[] = "Please choose a time.";

// If validation fails, go back
if (!empty($errors)) {
    $error_string = implode(' | ', $errors);
    header("Location: ../index.html#contact?error=" . urlencode($error_string));
    exit;
}

// ===== SAVE BOOKING TO FILE (Simple database alternative) =====
$booking = [
    'id'      => uniqid('BK-'),
    'name'    => $name,
    'phone'   => $phone,
    'service' => $service,
    'date'    => $date,
    'time'    => $time,
    'message' => $message,
    'created' => date('Y-m-d H:i:s'),
];

// Save to a JSON file (acts like a simple database)
$bookings_file = '../bookings.json';
$bookings = [];

if (file_exists($bookings_file)) {
    $existing = file_get_contents($bookings_file);
    $bookings = json_decode($existing, true) ?? [];
}

$bookings[] = $booking;
file_put_contents($bookings_file, json_encode($bookings, JSON_PRETTY_PRINT));


// ===== SEND EMAIL (Optional - uncomment when hosting) =====

$to      = "fahimswati2003@gmail.com";
$subject = "New Booking - Glamora Salon";
$body    = "
New Appointment Booking
=======================
Booking ID : {$booking['id']}
Name       : {$name}
Phone      : {$phone}
Service    : {$service}
Date       : {$date}
Time       : {$time}
Message    : {$message}
Received   : {$booking['created']}
";
$headers = "From: noreply@glamora.com\r\nReply-To: {$phone}";
mail($to, $subject, $body, $headers);


// ===== SUCCESS REDIRECT =====
header('Location: ../index.html?success=1#contact');
exit;
?>
