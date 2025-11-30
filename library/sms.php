<?php  
function sendSMS($number, $message) {

    $apikey = "30bab527d9ebd7f3b4eebf7f7791a0c8"; // <- put your Semaphore API key here

    $postData = array(
        'apikey' => $apikey,
        'number' => $number,
        'message' => $message,
        'sendername' => 'SEMAPHORE' // max 11 chars
    );

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://semaphore.co/api/v4/messages");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $output = curl_exec($ch);
    curl_close($ch);

    return $output;
}
?>
