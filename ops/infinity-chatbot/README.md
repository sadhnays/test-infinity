# Website chatbot deployment

The public widget uses the site's existing enquiry form. It handles greetings, contact requests, and questions outside Infinity SoftHub Technologies locally. Eligible agency questions enter a short-lived private queue. Hermes' website worker makes one model-only SenseNova request to select approved website facts and enquiry prompts. It has no inbound listener or agent tools.

## Enable the worker

On the Hermes host, as the Hermes service account, create a private working directory and generate a dedicated signing key.

```sh
umask 077
install -d -m 700 /var/lib/hermes/.hermes/infinity-chatbot
cd /var/lib/hermes/.hermes/infinity-chatbot
openssl genpkey -algorithm RSA -pkeyopt rsa_keygen_bits:2048 -out worker.pem
openssl pkey -in worker.pem -pubout -out worker-public.pem
```

Install this directory's `worker.py` into that working directory. Keep `worker.pem` and Hermes' provider key on the Hermes host. Copy only `worker-public.pem` to an operator-owned staging path on the website host.

On the website host, write `.infinity-chatbot.json` **beside** `public_html`, never inside it. Run this from the domain directory. Update the staged public PEM path as needed.

```sh
umask 077
php -r '$pem = file_get_contents($argv[1]); if ($pem === false || openssl_pkey_get_public($pem) === false) { exit(1); } echo json_encode(["enabled" => true, "worker_public_key" => $pem, "daily_limit" => 90], JSON_THROW_ON_ERROR), PHP_EOL;' /path/to/worker-public.pem > .infinity-chatbot.json
chmod 600 .infinity-chatbot.json
```

The website PHP process creates a mode `0700` queue directory beside that file. Use a supervisor to run the Python worker as the Hermes service account with these arguments.

```sh
python3 /var/lib/hermes/.hermes/infinity-chatbot/worker.py \
  --key-file /var/lib/hermes/.hermes/infinity-chatbot/worker.pem \
  --env-file /var/lib/hermes/.hermes/.env
```

The worker expects `SENSENOVA_API_KEY` in the private Hermes environment file. The only provider destination is SenseNova's international chat endpoint and the model is `sensenova-6.8-flash-lite`.

A missing worker or private configuration activates the fixed local replies automatically. The configurable default daily budget is 90 eligible jobs, with an additional rate cap per visitor IP. Set `"enabled": false` in the private configuration to suspend new AI requests. The chatbot enquiry endpoint, email and private Telegram alert remain independent.
