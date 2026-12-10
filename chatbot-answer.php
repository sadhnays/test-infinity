<?php

declare(strict_types=1);

require __DIR__ . '/includes/chatbot-answer.php';

$request = chatbot_answer_request();
if ($request === null || !chatbot_answer_same_origin()) {
    chatbot_answer_json(400, ['available' => false]);
    return;
}

[, $data] = $request;
if (array_key_exists('ticket', $data)) {
    $ticket = $data['ticket'];
    if (!is_string($ticket) || !preg_match('/\A[a-f0-9]{48}\z/', $ticket) || count($data) !== 1) {
        chatbot_answer_json(400, ['available' => false]);
        return;
    }

    $config = chatbot_answer_config();
    $result = $config === null ? null : chatbot_answer_poll($config, $ticket);
    chatbot_answer_json(200, $result ?? ['available' => false]);
    return;
}

$question = chatbot_answer_text($data['question'] ?? null, 400);
if ($question === null) {
    chatbot_answer_json(400, ['available' => false]);
    return;
}

$knowledge = require __DIR__ . '/includes/chatbot-knowledge.php';
$scope = chatbot_answer_scope($question, $knowledge);
if (isset($scope['local'])) {
    chatbot_answer_json(200, ['available' => false, 'local' => $scope['local']]);
    return;
}

$config = chatbot_answer_config();
$result = $config === null ? null : chatbot_answer_publish($data, $config, $knowledge, $question, $scope['ids']);
chatbot_answer_json(isset($result['ticket']) ? 202 : 200, $result ?? ['available' => false]);
