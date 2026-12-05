-- Hall of Books: demo data
-- Run this after schema.sql. Dates are relative to today so the demo always looks current.

USE hallofbooks;
SET NAMES utf8mb4;

-- Demo logins. The password for both accounts is: password
-- Change it straight away on any real install.
INSERT INTO users (id, name, email, password_hash, role) VALUES
(1, 'Head Librarian', 'admin@hallofbooks.test',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(2, 'Guest Viewer',   'viewer@hallofbooks.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'viewer');

INSERT INTO halls (id, code, name, description, shelf_count) VALUES
(1, 'FIC', 'Hall of Stories',      'Novels and classics from around the world', 8),
(2, 'SCI', 'Hall of Discovery',    'Science, technology and programming', 6),
(3, 'HIS', 'Hall of Memory',       'History, biography and big ideas', 5),
(4, 'IND', 'Hall of Indian Voices','Indian writers and Indian stories', 6),
(5, 'KID', 'Little Readers Corner','Picture books and stories for young readers', 4);

INSERT INTO books (id, isbn, title, author, publisher, published_year, hall_id, shelf_code, copies_total, copies_available, description) VALUES
(1,  '9780451524935', '1984', 'George Orwell', 'Signet Classics', 1950, 1, 'FIC-01', 3, 2, 'A man tries to think freely in a world where the state watches everything.'),
(2,  '9780061120084', 'To Kill a Mockingbird', 'Harper Lee', 'Harper Perennial', 2006, 1, 'FIC-01', 2, 2, 'A young girl watches her father defend an innocent man in the American South.'),
(3,  '9780141439518', 'Pride and Prejudice', 'Jane Austen', 'Penguin Classics', 2002, 1, 'FIC-02', 2, 2, 'Elizabeth Bennet and Mr Darcy learn to see past first impressions.'),
(4,  '9780743273565', 'The Great Gatsby', 'F. Scott Fitzgerald', 'Scribner', 2004, 1, 'FIC-02', 2, 2, 'Money, longing and parties on Long Island in the 1920s.'),
(5,  '9780062315007', 'The Alchemist', 'Paulo Coelho', 'HarperOne', 2014, 1, 'FIC-03', 3, 3, 'A shepherd boy travels in search of his personal legend.'),
(6,  '9780062316097', 'Sapiens', 'Yuval Noah Harari', 'Harper', 2015, 3, 'HIS-01', 3, 2, 'A short history of how humans came to rule the planet.'),
(7,  '9780393317558', 'Guns, Germs, and Steel', 'Jared Diamond', 'W. W. Norton', 1999, 3, 'HIS-01', 1, 0, 'Why some societies grew powerful while others did not.'),
(8,  '9780553296983', 'The Diary of a Young Girl', 'Anne Frank', 'Bantam', 1993, 3, 'HIS-02', 2, 2, 'The wartime diary of a girl in hiding in Amsterdam.'),
(9,  '9780553380163', 'A Brief History of Time', 'Stephen Hawking', 'Bantam', 1998, 2, 'SCI-01', 2, 1, 'Black holes, the Big Bang and the nature of time, explained for everyone.'),
(10, '9780345539434', 'Cosmos', 'Carl Sagan', 'Ballantine Books', 2013, 2, 'SCI-01', 2, 2, 'A tour of the universe and our small place in it.'),
(11, '9780132350884', 'Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, 2, 'SCI-04', 2, 2, 'How to write code that other people can read.'),
(12, '9780135957059', 'The Pragmatic Programmer', 'David Thomas, Andrew Hunt', 'Addison-Wesley', 2019, 2, 'SCI-04', 2, 2, 'Practical habits for working programmers.'),
(13, '9780262046305', 'Introduction to Algorithms', 'Thomas H. Cormen et al.', 'MIT Press', 2022, 2, 'SCI-05', 3, 2, 'The standard textbook on algorithms and data structures.'),
(14, '9781593279288', 'Python Crash Course', 'Eric Matthes', 'No Starch Press', 2019, 2, 'SCI-05', 2, 2, 'A hands-on introduction to Python through projects.'),
(15, '9788173711466', 'Wings of Fire', 'A. P. J. Abdul Kalam', 'Universities Press', 1999, 4, 'IND-01', 4, 3, 'The autobiography of the Missile Man of India.'),
(16, '9780143031031', 'The Discovery of India', 'Jawaharlal Nehru', 'Penguin India', 2004, 4, 'IND-02', 1, 0, 'Nehru''s reflections on Indian history and culture.'),
(17, '9781416562603', 'The White Tiger', 'Aravind Adiga', 'Free Press', 2008, 4, 'IND-03', 2, 2, 'A driver from rural India tells his story in letters.'),
(18, '9780812976533', 'Midnight''s Children', 'Salman Rushdie', 'Random House', 2006, 4, 'IND-03', 2, 2, 'A boy born at the moment of India''s independence.'),
(19, '9780590353427', 'Harry Potter and the Sorcerer''s Stone', 'J. K. Rowling', 'Scholastic', 1998, 5, 'KID-01', 3, 2, 'A boy finds out he is a wizard and starts at Hogwarts.'),
(20, '9780156012195', 'The Little Prince', 'Antoine de Saint-Exupéry', 'Harcourt', 2000, 5, 'KID-01', 2, 2, 'A pilot meets a small prince who fell from a distant asteroid.'),
(21, '9780064400558', 'Charlotte''s Web', 'E. B. White', 'HarperCollins', 2012, 5, 'KID-02', 2, 2, 'A pig and a spider become the best of friends.'),
(22, '9780547928227', 'The Hobbit', 'J. R. R. Tolkien', 'Mariner Books', 2012, 1, 'FIC-03', 2, 2, 'Bilbo Baggins leaves home for a dragon-guarded treasure.');

INSERT INTO students (id, card_no, name, email, phone, department, joined_on) VALUES
(1, 'HOB-0001', 'Aarav Sen',       'aarav.sen@example.com',      '9830000001', 'BCA',          '2025-07-14'),
(2, 'HOB-0002', 'Diya Banerjee',   'diya.banerjee@example.com',  '9830000002', 'BCA',          '2025-07-14'),
(3, 'HOB-0003', 'Rohan Das',       'rohan.das@example.com',      '9830000003', 'B.Tech CSE',   '2025-08-02'),
(4, 'HOB-0004', 'Meera Iyer',      'meera.iyer@example.com',     '9830000004', 'BBA',          '2025-08-02'),
(5, 'HOB-0005', 'Kabir Sharma',    'kabir.sharma@example.com',   '9830000005', 'B.Sc Physics', '2025-09-10'),
(6, 'HOB-0006', 'Ananya Ghosh',    'ananya.ghosh@example.com',   '9830000006', 'BA English',   '2025-09-10'),
(7, 'HOB-0007', 'Ishaan Mehta',    'ishaan.mehta@example.com',   '9830000007', 'B.Tech ECE',   '2026-01-20'),
(8, 'HOB-0008', 'Tara Chatterjee', 'tara.chatterjee@example.com','9830000008', 'BCA',          '2026-01-20');

-- Active loans (not returned yet). Three of them are overdue.
INSERT INTO loans (book_id, student_id, issued_by, issued_on, due_on, returned_on, fine_amount) VALUES
(1,  1, 1, DATE_SUB(CURDATE(), INTERVAL 5 DAY),  DATE_ADD(CURDATE(), INTERVAL 9 DAY),  NULL, 0.00),
(9,  2, 1, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_SUB(CURDATE(), INTERVAL 6 DAY),  NULL, 0.00),
(13, 3, 1, DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_ADD(CURDATE(), INTERVAL 4 DAY),  NULL, 0.00),
(15, 4, 1, DATE_SUB(CURDATE(), INTERVAL 18 DAY), DATE_SUB(CURDATE(), INTERVAL 4 DAY),  NULL, 0.00),
(6,  5, 1, DATE_SUB(CURDATE(), INTERVAL 3 DAY),  DATE_ADD(CURDATE(), INTERVAL 11 DAY), NULL, 0.00),
(19, 6, 1, DATE_SUB(CURDATE(), INTERVAL 16 DAY), DATE_SUB(CURDATE(), INTERVAL 2 DAY),  NULL, 0.00),
(7,  7, 1, DATE_SUB(CURDATE(), INTERVAL 7 DAY),  DATE_ADD(CURDATE(), INTERVAL 7 DAY),  NULL, 0.00),
(16, 1, 1, DATE_SUB(CURDATE(), INTERVAL 2 DAY),  DATE_ADD(CURDATE(), INTERVAL 12 DAY), NULL, 0.00);

-- Past loans, already returned. Two came back late and were fined Rs 2 per day.
INSERT INTO loans (book_id, student_id, issued_by, issued_on, due_on, returned_on, fine_amount) VALUES
(5,  1, 1, DATE_SUB(CURDATE(), INTERVAL 40 DAY), DATE_SUB(CURDATE(), INTERVAL 26 DAY), DATE_SUB(CURDATE(), INTERVAL 28 DAY), 0.00),
(11, 3, 1, DATE_SUB(CURDATE(), INTERVAL 35 DAY), DATE_SUB(CURDATE(), INTERVAL 21 DAY), DATE_SUB(CURDATE(), INTERVAL 22 DAY), 0.00),
(17, 2, 1, DATE_SUB(CURDATE(), INTERVAL 50 DAY), DATE_SUB(CURDATE(), INTERVAL 36 DAY), DATE_SUB(CURDATE(), INTERVAL 31 DAY), 10.00),
(14, 8, 1, DATE_SUB(CURDATE(), INTERVAL 30 DAY), DATE_SUB(CURDATE(), INTERVAL 16 DAY), DATE_SUB(CURDATE(), INTERVAL 18 DAY), 0.00),
(20, 6, 1, DATE_SUB(CURDATE(), INTERVAL 45 DAY), DATE_SUB(CURDATE(), INTERVAL 31 DAY), DATE_SUB(CURDATE(), INTERVAL 29 DAY), 4.00),
(2,  5, 1, DATE_SUB(CURDATE(), INTERVAL 60 DAY), DATE_SUB(CURDATE(), INTERVAL 46 DAY), DATE_SUB(CURDATE(), INTERVAL 47 DAY), 0.00);

INSERT INTO activity_log (user_id, action, entity, entity_id, details, created_at) VALUES
(1, 'login',       'user',    1,    'Head Librarian signed in',                   DATE_SUB(NOW(), INTERVAL 6 HOUR)),
(1, 'book.issued', 'loan',    8,    'Discovery of India issued to HOB-0001',      DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 'book.issued', 'loan',    5,    'Sapiens issued to HOB-0005',                 DATE_SUB(NOW(), INTERVAL 3 DAY)),
(1, 'book.issued', 'loan',    1,    'Nineteen Eighty-Four issued to HOB-0001',    DATE_SUB(NOW(), INTERVAL 5 DAY)),
(1, 'student.new', 'student', 8,    'Tara Chatterjee joined as HOB-0008',         DATE_SUB(NOW(), INTERVAL 9 DAY)),
(1, 'book.new',    'book',    22,   'The Hobbit added to Hall of Stories',        DATE_SUB(NOW(), INTERVAL 12 DAY));