<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

try {
    \Illuminate\Database\Eloquent\Model::setConnectionResolver(
        new \Illuminate\Database\ConnectionResolver([
            'default' => $app->make('db.connection')
        ])
    );

    $users = \App\Models\User::all();
    echo "Users in database: " . count($users) . "\n";
    if (count($users) > 0) {
        echo "First user: " . $users[0]->name . "\n";
    } else {
        echo "No users found!\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
