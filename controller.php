<?php

include 'db.php';
// Get user IP (handle proxies if needed)
// $ip = $_SERVER['REMOTE_ADDR'];

// // Check existing record
// $stmt = $pdo->prepare("SELECT rate_count, last_request FROM rate_limits WHERE ip = ?");
// $stmt->execute([$ip]);
// $row = $stmt->fetch();

// $error = null;
// $limit = 3;
// $period = 3600;

// if ($row) {
//     $time_diff = time() - strtotime($row['last_request']);
//     if ($row['rate_count'] >= $limit) {
//             $error = "You've reached the limit. Try again later!";
//         }
//     else {    // Increment count
//         $new_count = $row['rate_count'] + 1;
//         $pdo->prepare("UPDATE rate_limits SET rate_count = ?, last_request = NOW() WHERE ip = ?")
//             ->execute([$new_count, $ip]);
//         }
// } else {
//     // New IP, insert
//     $pdo->prepare("INSERT INTO rate_limits (rate_count, last_request, ip) VALUES (1, NOW(), ?)")
//         ->execute([$ip]);
// }


function generateRandomString($length = 10) {
    $char = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charLength = strlen($char);
    $randomString = "";

    for ($i = 0; $i <= $length; $i++) {
        $randomString .= $char[random_int(0, $charLength -1)];
    }

    return $randomString;
}