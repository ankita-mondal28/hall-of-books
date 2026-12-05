<?php
// Copy this file to config.php and change the values for your own machine.
// config.php is ignored by git, so your passwords never get pushed.

return [
    'app' => [
        'name'      => 'Hall of Books',
        'debug'     => true,                    // shows errors on screen. Set to false on a live server.
        'base_path' => '/hall-of-books/public', // use '' if the site runs at the root of its domain (Docker)
        'timezone'  => 'Asia/Kolkata',
    ],

    'db' => [
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'name'     => 'hallofbooks',
        'user'     => 'root',
        'password' => '',                       // XAMPP's default root password is empty
        'charset'  => 'utf8mb4',
    ],
];
