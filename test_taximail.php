<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.taximail.com/v2/user/login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "api_key=261a5fbcf56fb34d4b146a8333df817347edc447&secret_key=1e9fd859dd85991a47015d122fc5e377616cbfbb");
$headers = array('Content-Type: application/x-www-form-urlencoded');
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
$result = curl_exec($ch);
curl_close($ch);

$data = json_decode($result, true);
if (isset($data['data']['session_id'])) {
    $session_id = $data['data']['session_id'];
    
    $ch2 = curl_init();
    curl_setopt($ch2, CURLOPT_URL, "https://api.taximail.com/v2/transactional");
    curl_setopt($ch2, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch2, CURLOPT_POST, 1);
    
    $payload = [
        'session_id' => $session_id,
        'transactional_group_id' => 1,
        'to' => 'enx1038@gmail.com', // or maybe 'to_email' => '...'
        'from_name' => 'TXEC Support',
        'from_email' => 'support@txec.sosecure.co.th', // trying a different sender
        'subject' => 'Test OTP',
        'html' => 'Your OTP is 123456'
    ];
    curl_setopt($ch2, CURLOPT_POSTFIELDS, http_build_query($payload));
    $headers2 = array('Content-Type: application/x-www-form-urlencoded');
    curl_setopt($ch2, CURLOPT_HTTPHEADER, $headers2);
    $res2 = curl_exec($ch2);
    echo "SEND RESULT (form): " . $res2 . "\n";
}
