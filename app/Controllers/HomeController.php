<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;

class HomeController
{
    public function index(): void
    {
        Auth::requireLogin();

        $stats = [
            'halls'         => Database::fetchValue('SELECT COUNT(*) FROM halls'),
            'books'         => Database::fetchValue('SELECT COUNT(*) FROM books'),
            'readers'       => Database::fetchValue('SELECT COUNT(*) FROM students'),
            'books on loan' => Database::fetchValue('SELECT COUNT(*) FROM loans WHERE returned_on IS NULL'),
            'overdue'       => Database::fetchValue(
                'SELECT COUNT(*) FROM loans WHERE returned_on IS NULL AND due_on < CURDATE()'
            ),
        ];

        $halls = Database::fetchAll(
            'SELECT h.id, h.code, h.name, COUNT(b.id) AS book_count
             FROM halls h
             LEFT JOIN books b ON b.hall_id = h.id
             GROUP BY h.id, h.code, h.name
             ORDER BY h.id'
        );

        $recent = Database::fetchAll(
            'SELECT b.id, b.title, b.author, b.isbn, h.code AS hall_code
             FROM books b
             JOIN halls h ON h.id = b.hall_id
             ORDER BY b.id DESC
             LIMIT 6'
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
