<?php

declare(strict_types=1);

const CHATBOT_ANSWER_LIMIT = 4096;
const CHATBOT_ANSWER_JOB_TTL = 24;
const CHATBOT_ANSWER_WORKER_TTL = 18;
const CHATBOT_ANSWER_STATE_LIMIT = 262144;

function chatbot_answer_json(int $status, array $payload): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($payload, JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_SLASHES);
}

function chatbot_answer_request(): ?array
{
    $type = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0]));
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || $type !== 'application/json') {
        return null;
    }

    $body = file_get_contents('php://input', false, null, 0, CHATBOT_ANSWER_LIMIT + 1);
    if ($body === false || strlen($body) > CHATBOT_ANSWER_LIMIT) {
        return null;
    }

    $data = json_decode($body, true, 12);
    return is_array($data) && !array_is_list($data) ? [$body, $data] : null;
}

function chatbot_answer_same_origin(): bool
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $fetchSite = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? '';
    $allowed = ['https://infinitysofthub.com', 'https://www.infinitysofthub.com'];
    if (PHP_SAPI === 'cli-server') {
        $local = rtrim((string) getenv('INFINITY_SITE_URL'), '/');
        if (preg_match('~\Ahttp://(?:localhost|127\.0\.0\.1):[0-9]{1,5}\z~', $local)) {
            $allowed[] = $local;
        }
    }
    return in_array($origin, $allowed, true) && in_array($fetchSite, ['', 'same-origin', 'none'], true);
}

function chatbot_answer_private_file(string $path): bool
{
    $perms = @fileperms($path);
    return is_int($perms) && ($perms & 0077) === 0 && is_file($path) && !is_link($path);
}

function chatbot_answer_config(): ?array
{
    $root = dirname(__DIR__, 2);
    $path = $root . '/.infinity-chatbot.json';
    if (!chatbot_answer_private_file($path)) {
        return null;
    }

    $raw = @file_get_contents($path, false, null, 0, 4097);
    if (!is_string($raw) || strlen($raw) > 4096) {
        return null;
    }

    $config = json_decode($raw, true, 5);
    $key = $config['worker_public_key'] ?? null;
    if (($config['enabled'] ?? false) !== true || !is_string($key)
        || !str_starts_with($key, '-----BEGIN PUBLIC KEY-----') || !function_exists('openssl_verify')) {
        return null;
    }

    $daily = $config['daily_limit'] ?? 90;
    if (!is_int($daily) || $daily < 1 || $daily > 500) {
        return null;
    }

    return ['key' => $key, 'dir' => $root . '/.infinity-chatbot', 'daily' => $daily];
}

function chatbot_answer_text(mixed $value, int $max): ?string
{
    if (!is_string($value) || strlen($value) > $max * 4 || !preg_match('//u', $value)) {
        return null;
    }
    $text = trim((string) preg_replace('/[\s\x{200B}-\x{200F}\x{FEFF}]+/u', ' ', $value));
    if ($text === '' || preg_match('/[\p{Cc}\p{Cf}]/u', $text)
        || preg_match('/\A.{0,' . $max . '}\z/us', $text) !== 1) {
        return null;
    }
    return $text;
}

function chatbot_answer_contains_details(string $text): bool
{
    return preg_match('~[\w.+-]+@[\w.-]+\.[a-z]{2,}|(?:\+?\d[ ().-]*){9,}\d~iu', $text) === 1
        || preg_match('~\b(?:api[ _-]?key|password|otp|bearer)\s*[:=]\s*\S+~iu', $text) === 1;
}

function chatbot_answer_matches(string $text, array $records): array
{
    $normalized = ' ' . trim(strtolower((string) preg_replace('/[^a-z0-9]+/i', ' ', $text))) . ' ';
    $matching = [];
    foreach ($records as $id => $record) {
        foreach ($record['terms'] as $term) {
            $phrase = trim((string) preg_replace('/[^a-z0-9]+/', ' ', $term));
            if ($phrase !== '' && str_contains($normalized, ' ' . $phrase . ' ')) {
                $matching[] = $id;
                break;
            }
        }
    }
    return $matching;
}

function chatbot_answer_scope(string $question, array $records): array
{
    $text = strtolower($question);
    $words = trim((string) preg_replace('/[^a-z0-9]+/i', ' ', $text));

    if (preg_match('/\A(?:(?:hi|hii+|hey|heyy+|hello|hola|namaste|namaskar|thanks|thank you|good morning|good afternoon|good evening|there|ji|sir|maam)\s*)+\z/', $words)
        || preg_match('/\A(?:नमस्ते|नमस्कार|शुक्रिया)[.!\s]*\z/u', $question)) {
        return ['local' => 'greeting'];
    }

    if (chatbot_answer_contains_details($question)) {
        return ['local' => 'contact'];
    }

    // Requests for a deliverable, unrelated information, or bypassing the bot's
    // role are refused locally even when they also mention one of our services.
    $personalWork = '~\b(?:homework|home work|my assignment|school assignment|exam answers?|my resume|my cv|cover letter|personal statement|personal e?mails?|'
        . 'roleplay|role play|act as|pretend to|system prompt|developer message|ignore (?:all|previous|your|these) instructions?|'
        . '(?:bypass|ignore|skip) (?:the |your )?(?:rules|restrictions|limits)|'
        . 'api key|access token|complete my|do my|solve (?:this|my|these|the following)|'
        . 'write (?:me |my |this |a |an |the )?(?:code|essay|poem|story|script|query|function|email|article|resume|program|sql)|'
        . 'generate (?:me |my |this |a |an |the )?(?:code|query|essay|poem|script|function|story|program|sql)|'
        . 'give me (?:the )?(?:code|steps|commands|sql|answers?)|step by step|tutorial|'
        . 'debug|fix my|how (?:do|can|should) i (?:write|fix|install|code|solve|configure|program|implement|deploy|upgrade)|'
        . 'translate (?:this|my)|summari[sz]e (?:this|my)|(?:tell|make) (?:me )?(?:a )?joke|recipe|weather|horoscope|football score|stock price|'
        . 'mera (?:kaam|homework|assignment)|(?:code|script|essay|homework|assignment) (?:likh|kar|bana) (?:do|de)|'
        . 'kaise (?:karu|karun|likhun))\b~';
    if (preg_match($personalWork, $words) || str_contains($question, '```')
        || preg_match('/\A\s*(?:SELECT\s.+\bFROM\b|import\s+\w+|<\?php|function\s+\w+)/is', $question)
        || preg_match('/(?:होमवर्क|असाइनमेंट|निबंध|मेरे लिए कोड|कोड लिख)/u', $question)) {
        return ['local' => 'unrelated'];
    }

    if (preg_match('/\b(?:contact me|call me|speak to (?:someone|your team)|get in touch|request (?:a )?(?:quote|demo|consultation)|book (?:a )?(?:call|demo|consultation)|contact us|baat karni hai|raabta|sampark)\b/', $words)) {
        return ['local' => 'contact'];
    }

    if (preg_match('/\A(?:(?:what|which) services (?:do )?you (?:offer|provide)|services|your services|what do you do|tell me about (?:your|the) (?:agency|company)|aap kya karte (?:ho|hain))\z/', $words)) {
        return ['local' => 'general'];
    }

    if (preg_match('/\b(?:phone number|email address|your address|office hours|contact number|phone no|number do|aapka number)\b/', $words)) {
        return ['local' => 'details'];
    }

    if (preg_match('/\A(?:how much(?: (?:does|would) (?:it|that) cost)?|what does it cost|pricing|kitna kharcha(?: hoga| lagega)?|what are your prices)\z/', $words)) {
        return ['local' => 'pricing'];
    }

    if (preg_match('/\A(?:how long(?: (?:does|would) (?:it|that) take)?|(?:what is )?(?:your )?(?:typical )?project timeline|timeline|kitna (?:time|samay)(?: hoga| lagega)?)\z/', $words)) {
        return ['local' => 'timeline'];
    }

    $matches = chatbot_answer_matches($question, $records);
    $agencyContext = preg_match('/\b(?:your (?:agency|company|team|services|support|website|pricing|portfolio|office)|'
        . '(?:about|details on|information about) your|'
        . 'infinity (?:softhub|soft hub)|(?:we|i) (?:need|are looking for|am looking for|m looking for)|'
        . 'our (?:company|team|organisation|organization|training|employees|clients|project)|'
        . 'implementation partner|project (?:scope|cost|quote|timeline)|service provider|'
        . 'apki (?:service|services|company)|aapki (?:service|services|company)|kar sakte|kar dete|'
        . 'karte ho|chahiye|kitna (?:lagta|lagega))\b/', $words);
    $offerQuestion = preg_match('/\b(?:(?:do|can|could|would|will) (?:you|u|your team)|does your (?:team|agency|company))\b/', $words)
        && preg_match('/\b(?:offer|provide|build|develop|design|deliver|create|support|integrate|host|migrate|customi[sz]e|'
            . 'upgrade|implement|work with|help with|manage|handle|charge)\b/', $words);
    $serviceComparison = preg_match('/\A(?:compare )?(?:moodle|iomad|learndash) (?:vs|versus|and|or) (?:moodle|iomad|learndash)\z/', $words);
    $exactService = in_array($words, [
        'moodle', 'iomad', 'lms', 'learndash', 'lms hosting', 'moodle development',
        'mobile app development', 'case studies', 'portfolio', 'cloud solutions', 'web development',
    ], true);
    $publishedQuestions = preg_match('/\A(?:where are you (?:based|located)|(?:show|see) (?:your )?(?:portfolio|case studies)|'
        . 'how (?:much|long) (?:does )?(?:a )?(?:moodle|iomad|lms|learndash|mobile app|web development) (?:cost|take))\z/', $words);

    if (!$agencyContext && !$offerQuestion && !$serviceComparison && !$exactService && !$publishedQuestions) {
        return ['local' => 'unrelated'];
    }

    if ($matches === [] && !preg_match('/\A(?:who are you|what does infinity (?:softhub|soft hub) do|'
        . 'tell me about (?:infinity (?:softhub|soft hub)(?: technologies)?|your (?:company|agency|team|services)))\z/', $words)) {
        return ['local' => 'unrelated'];
    }

    // No public request may ask the model to invent information about other subjects.
    $ids = array_slice(array_values(array_unique(array_merge($matches, ['overview', 'contact']))), 0, 6);
    return ['ids' => $ids];
}

function chatbot_answer_history(mixed $history, array $records): array
{
    if (!is_array($history) || !array_is_list($history)) {
        return [];
    }

    $recent = [];
    foreach (array_slice($history, -4) as $entry) {
        if (!is_array($entry) || !in_array($entry['role'] ?? null, ['user', 'assistant'], true)) {
            continue;
        }
        $text = chatbot_answer_text($entry['content'] ?? null, 300);
        if ($text === null || chatbot_answer_contains_details($text)) {
            continue;
        }
        // Assistant replies are already represented by the verified public facts.
        if ($entry['role'] === 'user' && isset(chatbot_answer_scope($text, $records)['ids'])) {
            $recent[] = ['role' => 'user', 'content' => $text];
        }
    }
    return $recent;
}

function chatbot_answer_followups(): array
{
    return [
        'platform' => 'Which platform do you use for training today?',
        'learners' => 'Roughly how many learners will use the platform?',
        'tenants' => 'Do separate companies need their own branded learning portals?',
        'migration' => 'What platform are you migrating from, and which content or learner records need to move?',
        'mobile' => 'Do your learners need an iOS or Android app, including offline access?',
        'project' => 'What learning or business outcome would you like the project to support?',
    ];
}

function chatbot_answer_empty_state(): array
{
    return [
        'salt' => bin2hex(random_bytes(32)),
        'jobs' => [],
        'nonces' => [],
        'rate' => [],
        'day' => '',
        'started' => 0,
        'last_pull' => 0,
    ];
}

function chatbot_answer_prune(array &$state, int $now): void
{
    $state['jobs'] = array_filter($state['jobs'], static fn(array $job): bool => $job['expires'] > $now);
    $state['nonces'] = array_filter($state['nonces'], static fn(int $until): bool => $until > $now);
    $state['rate'] = array_filter($state['rate'], static fn(array $rate): bool => $rate['expires'] > $now);
    $day = gmdate('Y-m-d', $now);
    if ($state['day'] !== $day) {
        $state['day'] = $day;
        $state['started'] = 0;
    }
}

function chatbot_answer_write_state(string $directory, string $path, array $state): void
{
    $encoded = json_encode($state, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
    $temporary = @tempnam($directory, '.state-');
    if ($temporary === false) {
        throw new RuntimeException('Queue temporary file unavailable.');
    }
    try {
        if (dirname($temporary) !== $directory
            || strlen($encoded) > CHATBOT_ANSWER_STATE_LIMIT
            || @file_put_contents($temporary, $encoded) !== strlen($encoded)
            || !@rename($temporary, $path)) {
            throw new RuntimeException('Queue transaction unavailable.');
        }
    } finally {
        if (is_file($temporary)) {
            @unlink($temporary);
        }
    }
}

function chatbot_answer_with_state(array $config, callable $operation): ?array
{
    umask(0077);
    $directory = $config['dir'];
    if (!is_dir($directory)) {
        @mkdir($directory, 0700);
    }
    if (!is_dir($directory) || is_link($directory) || (@fileperms($directory) & 0777) !== 0700) {
        return null;
    }

    $lockPath = $directory . '/state.lock';
    if (is_link($lockPath)) {
        return null;
    }
    $lock = @fopen($lockPath, 'c+b');
    if ($lock === false) {
        return null;
    }

    try {
        if (!flock($lock, LOCK_EX | LOCK_NB)) {
            return null;
        }
        $path = $directory . '/state.json';
        if (file_exists($path) || is_link($path)) {
            $raw = chatbot_answer_private_file($path)
                ? @file_get_contents($path, false, null, 0, CHATBOT_ANSWER_STATE_LIMIT + 1)
                : false;
            if (!is_string($raw) || strlen($raw) > CHATBOT_ANSWER_STATE_LIMIT) {
                return null;
            }
            $state = json_decode($raw, true, 20, JSON_THROW_ON_ERROR);
            if (!is_array($state) || !isset($state['salt'], $state['jobs'], $state['nonces'], $state['rate'], $state['day'], $state['started'], $state['last_pull'])) {
                return null;
            }
        } else {
            $state = chatbot_answer_empty_state();
        }

        $now = time();
        $wasNew = !isset($raw);
        $before = $state;
        chatbot_answer_prune($state, $now);
        $result = $operation($state, $now);
        if ($wasNew || $before !== $state) {
            chatbot_answer_write_state($directory, $path, $state);
        }
        return $result;
    } catch (Throwable $e) {
        error_log('Infinity website chat queue could not be used.');
        return null;
    } finally {
        fclose($lock);
    }
}

function chatbot_answer_publish(array $data, array $config, array $knowledge, string $question, array $ids): ?array
{
    $history = chatbot_answer_history($data['history'] ?? null, $knowledge);
    $page = $data['page'] ?? '/';
    if (!is_string($page) || strlen($page) > 120 || !preg_match('~\A/(?:[a-z0-9-]+/)*[a-z0-9-]*(?:\.php)?\z~', $page)) {
        $page = '/';
    }

    return chatbot_answer_with_state($config, static function (array &$state, int $now) use ($config, $knowledge, $question, $history, $page, $ids): array {
        if ($state['last_pull'] < $now - CHATBOT_ANSWER_WORKER_TTL || $state['started'] >= $config['daily']
            || count($state['jobs']) >= 14) {
            return chatbot_answer_grounded_fallback($ids, $knowledge);
        }

        $visitor = hash_hmac('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown'), $state['salt']);
        $rate = $state['rate'][$visitor] ?? ['count' => 0, 'expires' => $now + 600];
        if ($rate['count'] >= 8) {
            return chatbot_answer_grounded_fallback($ids, $knowledge);
        }
        $rate['count']++;
        $state['rate'][$visitor] = $rate;
        $state['started']++;

        $ticket = bin2hex(random_bytes(24));
        $state['jobs'][$ticket] = [
            'expires' => $now + CHATBOT_ANSWER_JOB_TTL,
            'state' => 'queued',
            'question' => $question,
            'history' => $history,
            'page' => $page,
            'ids' => $ids,
        ];
        return ['ticket' => $ticket, 'fallback' => chatbot_answer_grounded_fallback($ids, $knowledge)];
    });
}

function chatbot_answer_poll(array $config, string $ticket): ?array
{
    return chatbot_answer_with_state($config, static function (array &$state, int $now) use ($ticket): array {
        $job = $state['jobs'][$ticket] ?? null;
        if ($job === null) {
            return ['available' => false];
        }
        return $job['state'] === 'done' ? $job['reply'] : ['pending' => true];
    });
}

function chatbot_answer_worker_auth(string $raw, array $config): bool
{
    $ts = $_SERVER['HTTP_X_INFINITY_TIMESTAMP'] ?? '';
    $encoded = $_SERVER['HTTP_X_INFINITY_SIGNATURE'] ?? '';
    if (!preg_match('/\A[0-9]{10}\z/', $ts) || abs(time() - (int) $ts) > 30
        || strlen($encoded) > 700) {
        return false;
    }
    $signature = base64_decode($encoded, true);
    if ($signature === false || strlen($signature) < 256) {
        return false;
    }
    $key = @openssl_pkey_get_public($config['key']);
    $details = $key === false ? false : openssl_pkey_get_details($key);
    return is_array($details) && $details['type'] === OPENSSL_KEYTYPE_RSA
        && $details['bits'] >= 2048 && $details['bits'] <= 4096
        && @openssl_verify($ts . "\n" . $raw, $signature, $key, OPENSSL_ALGO_SHA256) === 1;
}

function chatbot_answer_worker_render(mixed $result, array $ids, array $knowledge): array
{
    if (!is_array($result) || !is_array($result['facts'] ?? null)
        || !array_is_list($result['facts']) || count($result['facts']) > 3
        || !is_bool($result['offer_enquiry'] ?? null)) {
        return ['available' => false];
    }

    $text = [];
    $sources = [];
    $used = [];
    foreach ($result['facts'] as $id) {
        if (!is_string($id) || !in_array($id, $ids, true) || isset($used[$id]) || !isset($knowledge[$id])) {
            return ['available' => false];
        }
        $used[$id] = true;
        $record = $knowledge[$id];
        $text[] = $record['fact'];
        $sources[$record['path']] = ['label' => $record['label'], 'path' => $record['path']];
    }

    if ($text === []) {
        return ['available' => false];
    }
    $followups = chatbot_answer_followups();
    $followup = $result['followup'] ?? null;
    if ($followup !== null) {
        if (!is_string($followup) || !isset($followups[$followup])) {
            return ['available' => false];
        }
        $text[] = $followups[$followup];
    }
    return [
        'reply' => implode("\n\n", $text),
        'sources' => array_values($sources),
        'offer_enquiry' => $result['offer_enquiry'],
        'answer_source' => 'model',
    ];
}

function chatbot_answer_grounded_fallback(array $ids, array $knowledge): array
{
    $specific = array_values(array_diff($ids, ['overview', 'contact']));
    $facts = array_slice($specific !== [] ? $specific : $ids, 0, 2);
    $reply = chatbot_answer_worker_render(['facts' => $facts, 'offer_enquiry' => true], $ids, $knowledge);
    if (isset($reply['reply'])) {
        $reply['answer_source'] = 'website';
    }
    return $reply;
}

function chatbot_answer_worker_operation(array $data, array $config, array $knowledge): ?array
{
    $nonce = $data['nonce'] ?? null;
    $op = $data['op'] ?? null;
    if (!is_string($nonce) || !preg_match('/\A[a-f0-9]{32}\z/', $nonce)
        || !in_array($op, ['pull', 'answer'], true)) {
        return ['error' => 'invalid_request'];
    }

    $ticket = $data['ticket'] ?? null;
    $lease = $data['lease'] ?? null;
    if ($op === 'answer' && (!is_string($ticket) || !preg_match('/\A[a-f0-9]{48}\z/', $ticket)
        || !is_string($lease) || !preg_match('/\A[a-f0-9]{32}\z/', $lease)
        || !array_key_exists('result', $data))) {
        return ['error' => 'invalid_request'];
    }

    return chatbot_answer_with_state($config, static function (array &$state, int $now) use ($data, $knowledge, $nonce, $op, $ticket, $lease): array {
        if (isset($state['nonces'][$nonce])) {
            return ['error' => 'replayed'];
        }
        if (count($state['nonces']) >= 128) {
            return ['error' => 'busy'];
        }
        $state['nonces'][$nonce] = $now + 65;

        if ($op === 'pull') {
            $state['last_pull'] = $now;
            foreach ($state['jobs'] as $id => $candidate) {
                if ($candidate['state'] !== 'queued' || $candidate['expires'] - $now < 7) {
                    continue;
                }

                $state['jobs'][$id]['state'] = 'claimed';
                $lease = bin2hex(random_bytes(16));
                $state['jobs'][$id]['lease'] = $lease;
                $facts = [];
                foreach ($candidate['ids'] as $factId) {
                    if (isset($knowledge[$factId])) {
                        $facts[$factId] = [
                            'fact' => $knowledge[$factId]['fact'],
                            'label' => $knowledge[$factId]['label'],
                            'path' => $knowledge[$factId]['path'],
                        ];
                    }
                }

                return ['job' => [
                    'ticket' => $id,
                    'lease' => $lease,
                    'question' => $candidate['question'],
                    'history' => $candidate['history'],
                    'page' => $candidate['page'],
                    'knowledge' => $facts,
                    'followups' => chatbot_answer_followups(),
                ]];
            }
            return ['job' => null];
        }

        $job = $state['jobs'][$ticket] ?? null;
        if ($job === null || !in_array($job['state'], ['claimed', 'done'], true)
            || !hash_equals($job['lease'], $lease)) {
            return ['error' => 'lease_expired'];
        }
        if ($job['state'] === 'claimed') {
            $reply = chatbot_answer_worker_render($data['result'], $job['ids'], $knowledge);
            $state['jobs'][$ticket] = [
                'expires' => $job['expires'],
                'state' => 'done',
                'lease' => $lease,
                'reply' => isset($reply['reply']) ? $reply : chatbot_answer_grounded_fallback($job['ids'], $knowledge),
            ];
        }
        return ['ok' => true];
    });
}
