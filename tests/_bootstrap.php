<?php


$dotenv = new Symfony\Component\Dotenv\Dotenv();

// loads .env, .env.local, and .env.$APP_ENV.local or .env.$APP_ENV
$dotenv->loadEnv(__DIR__ . '/Support/Data/.env');
