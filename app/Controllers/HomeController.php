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

        $halls = Database::fetchAll('SELECT code, name FROM halls ORDER BY id');

        $recent = Database::fetchAll(
            'SELECT b.id, b.title, b.author, h.code AS hall_code
             FROM books b
             JOIN halls h ON h.id = b.hall_id
             ORDER BY b.id DESC
             LIMIT 8'
        );

        // Books that are out right now, earliest due date first (so overdue ones come on top)
        $dueSoon = Database::fetchAll(
            'SELECT b.title, s.name AS reader, l.due_on
             FROM loans l
             JOIN books b ON b.id = l.book_id
             JOIN students s ON s.id = l.student_id
             WHERE l.returned_on IS NULL
             ORDER BY l.due_on ASC
             LIMIT 5'
        );

        view('home', compact('stats', 'halls', 'recent', 'dueSoon'));
    }
}
