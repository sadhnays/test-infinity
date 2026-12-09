<?php

// Called after the website has accepted the lead and attempted the existing emails.
function send_chatbot_telegram_alert(?string $leadId, bool $emailSent): void
{
    $url = getenv('INFINITY_HERMES_LEAD_WEBHOOK_URL');
    $secret = getenv('INFINITY_HERMES_LEAD_WEBHOOK_SECRET');
    $queueDirectory = null;

    // Shared hosting can keep alert configuration beside the document root, with mode 0600.
    if (!$url && !$secret) {
        $privateDirectory = dirname(__DIR__, 2);
        $configPath = $privateDirectory . '/.infinity-hermes-leads.json';
        $permissions = @fileperms($configPath);
        if (is_int($permissions) && ($permissions & 0077) === 0 && is_file($configPath) && !is_link($configPath) && is_readable($configPath)) {
            $config = json_decode(file_get_contents($configPath), true);
            $url = $config['url'] ?? '';
            $secret = $config['secret'] ?? '';
            if (($config['transport'] ?? null) === 'ssh_queue') {
                $queueDirectory = $privateDirectory . '/.infinity-hermes-queue';
            }
        }
    }

    if ($queueDirectory === null && (!is_string($url) || $url === '' || !is_string($secret) || $secret === '')) {
        return;
    }

    $reference = $leadId ?? 'email-' . bin2hex(random_bytes(8));
    $payload = json_encode([
        'event_type' => 'chatbot.lead.created',
        'lead_reference' => $reference,
        'email_status' => $emailSent ? 'accepted' : 'unavailable',
    ], JSON_THROW_ON_ERROR);

    if ($queueDirectory !== null) {
        queue_chatbot_telegram_alert($queueDirectory, $payload);
        return;
    }

    $endpoint = parse_url($url);
    $scheme = $endpoint['scheme'] ?? '';
    $host = $endpoint['host'] ?? '';
    $loopback = $scheme === 'http' && in_array($host, ['127.0.0.1', '[::1]'], true);
    if (!filter_var($url, FILTER_VALIDATE_URL) || ($scheme !== 'https' && !$loopback) || !function_exists('curl_init')) {
        error_log('Hermes lead alert configuration is invalid.');
        return;
    }

    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    }

    $timestamp = (string) time();
    $signature = hash_hmac('sha256', $timestamp . '.' . $payload, $secret);

    $request = curl_init($url);
    curl_setopt_array($request, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'X-Webhook-Timestamp: ' . $timestamp,
            'X-Webhook-Signature-V2: ' . $signature,
            'X-Request-ID: infinity-chatbot-' . $reference,
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_CONNECTTIMEOUT_MS => 650,
        CURLOPT_TIMEOUT_MS => 2000,
    ]);
    if ($loopback) {
        curl_setopt($request, CURLOPT_NOPROXY, '*');
    }
    $response = curl_exec($request);
    $statusCode = curl_getinfo($request, CURLINFO_HTTP_CODE);
    curl_close($request);

    $delivery = is_string($response) ? json_decode($response, true) : null;
    if ($statusCode !== 200 || !in_array($delivery['status'] ?? null, ['delivered', 'duplicate'], true)) {
        error_log('Hermes lead alert delivery was not confirmed.');
    }
}

function queue_chatbot_telegram_alert(string $directory, string $payload): void
{
    $permissions = @fileperms($directory);
    if (!is_int($permissions) || ($permissions & 0777) !== 0700 || !is_dir($directory) || is_link($directory)) {
        throw new RuntimeException('Hermes lead queue directory is unavailable.');
    }

    $destination = $directory . '/' . bin2hex(random_bytes(16)) . '.json';
    $temporary = @tempnam($directory, '.pending-');
    if ($temporary === false) {
        throw new RuntimeException('Could not create a Hermes lead queue entry.');
    }

    try {
        if (dirname($temporary) !== $directory
            || @file_put_contents($temporary, $payload) !== strlen($payload)
            || !@rename($temporary, $destination)
        ) {
            throw new RuntimeException('Could not write a Hermes lead queue entry.');
        }
    } finally {
        if (is_file($temporary)) {
            @unlink($temporary);
        }
    }
}
