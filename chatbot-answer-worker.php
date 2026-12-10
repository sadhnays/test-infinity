<?php

declare(strict_types=1);

require __DIR__ . '/includes/chatbot-answer.php';

$request = chatbot_answer_request();
$config = chatbot_answer_config();
if ($request === null || $config === null || !chatbot_answer_worker_auth($request[0], $config)) {
    chatbot_answer_json(403, ['ok' => false]);
    return;
}

$knowledge = require __DIR__ . '/includes/chatbot-knowledge.php';
$result = chatbot_answer_worker_operation($request[1], $config, $knowledge);
if ($result === null) {
    chatbot_answer_json(503, ['ok' => false]);
    return;
}

$status = match ($result['error'] ?? '') {
    'invalid_request' => 400,
    'replayed', 'lease_expired' => 409,
    'busy' => 503,
    default => 200,
};
chatbot_answer_json($status, $result);
