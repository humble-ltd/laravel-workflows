<?php

// Whichever database service the workflow started must hold both databases it was asked to create.
$drivers = array_filter(['mysql' => 3306, 'pgsql' => 5432], fn (int $port) => @fsockopen('127.0.0.1', $port, timeout: 2));

foreach ($drivers as $driver => $port) {
    foreach (['app', 'app-testing'] as $name) {
        new PDO("$driver:host=".getenv('DB_HOST').";port=$port;dbname=$name", getenv('DB_USERNAME'), getenv('DB_PASSWORD'));
        echo "Connected to $driver $name\n";
    }
}

echo $drivers ? '' : "No database service, as for sqlite\n";
