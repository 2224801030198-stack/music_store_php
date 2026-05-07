<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../vendor/autoload.php';
$client = new Google_Client();
$client->setClientId('232154497701-6f6b4gfe9q4u4otcs64lh7hb9ph21ki5.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri(BASE_URL . 'frontend/google-callback.php');
$client->addScope('email');
$client->addScope('profile');
header('Location: ' . $client->createAuthUrl());
exit;
