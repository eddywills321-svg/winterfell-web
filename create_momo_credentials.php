<?php

// 1. Create API User
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://payments.sandbox.pawapay.cloud/api/v1/users",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
]);

$createUser = curl_exec($curl);
$codeUser = curl_getinfo($curl, CURLINFO_HTTP_CODE);

if ($codeUser !== 201) {
    die("Failed to create user: $createUser");
}

$apiUser = trim($createUser);

// 2. Generate API Key
curl_setopt_array($curl, [
    CURLOPT_URL => "https://payments.sandbox.pawapay.cloud/api/v1/users/$apiUser/apikey",
    CURLOPT_POST => true,
]);

$createKey = curl_exec($curl);
curl_close($curl);

if (!$createKey) {
    die("Failed to generate API Key");
}

// Save both
file_put_contents("momo_credentials.txt", "API_USER=$apiUser\nAPI_KEY=$createKey");

echo "Generated API User: $apiUser<br>";
echo "Generated API Key: $createKey<br>";