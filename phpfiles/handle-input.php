<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include Twilio SDK
require_once '/var/www/html/mywebsite/mini/vendor/autoload.php';
 // Correct relative path

use Twilio\TwiML\VoiceResponse;

$digit = $_POST['Digits'];  // Get the digit pressed by the user

$response = new VoiceResponse();

switch ($digit) {
    case '1':
        $response->say('You selected to check patient appointments.');
        break;
    case '2':
        $response->say('You selected to contact a doctor.');
        break;
    case '3':
        $response->say('You selected to hear hospital information.');
        break;
    default:
        $response->say('Invalid option. Please try again.');
        $response->redirect('ivrs.php');  // Redirect to the main menu if invalid input
        break;
}

header('Content-Type: application/xml');
echo $response;
?>
