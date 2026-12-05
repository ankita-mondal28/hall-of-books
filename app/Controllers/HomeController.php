<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;

class HomeController
{
    public function index(): void
    {
        $stats = [
            'halls'         => Database::fetchValue('SELECT COUNT(*) FROM halls'),
            'books'         => Database::fetchValue('SELECT COUNT(*) FROM books'),
            'readers'       => Database::fetchValue('SELECT COUNT(*) FROM students'),
            'books on loan' => Database::fetchValue('SELECT COUNT(*) FROM loans WHERE returned_on IS NULL'),
            'overdue'       => Database::fetchValue(
                'SELECT COUNT(*) FROM loans WHERE returned_on IS NULL AND due_on < CURDATE()'
            ),
        ];

        view('home', ['stats' => $stats]);
    }
}
