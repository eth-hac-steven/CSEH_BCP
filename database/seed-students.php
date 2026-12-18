
<?php

// Run from CLI only.
if (PHP_SAPI != 'cli') {
    header('HTTP/1.0 404 Not Found');
    exit;
}

require_once dirname(__FILE__) . '/../includes/database.php';

$count = db()->query(
    "SELECT COUNT(*) AS total FROM students"
)->fetch();

if ((int)$count['total'] > 0) {
    exit("Student records already exist. No records changed.\n");
}

$first_names = array(
    'Daniel', 'Michael', 'Samuel', 'David', 'James',
    'John', 'Joseph', 'Peter', 'Joshua', 'Benjamin',
    'Grace', 'Sarah', 'Esther', 'Mary', 'Deborah',
    'Elizabeth', 'Faith', 'Ruth', 'Joy', 'Rebecca',
    'Emmanuel', 'Victor', 'Daniela', 'Victoria',
    'Christopher', 'Nathan', 'Paul', 'Anthony'
);

$last_names = array(
    'Johnson', 'Williams', 'Brown', 'Davis', 'Miller',
    'Wilson', 'Anderson', 'Thomas', 'Jackson', 'White',
    'Harris', 'Martin', 'Thompson', 'Garcia', 'Robinson',
    'Lewis', 'Walker', 'Hall', 'Allen', 'Young',
    'King', 'Wright', 'Scott', 'Green', 'Baker'
);

$departments = array(
    'Computer Science',
    'Information Technology',
    'Software Engineering',
    'Cybersecurity',
    'Computer Engineering',
    'Data Science'
);

$levels = array('100L', '200L', '300L', '400L', '500L');

$statuses = array(
    'Active',
    'Active',
    'Active',
    'Pending',
    'Graduated'
);

$sql = "INSERT INTO students
        (student_id, first_name, last_name,
         email, department, level, status, internal_note)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = db()->prepare($sql);

$created = 0;

for ($i = 1; $i <= 2100; $i++) {

    $first = $first_names[mt_rand(
        0, count($first_names) - 1
    )];

    $last = $last_names[mt_rand(
        0, count($last_names) - 1
    )];

    $department = $departments[mt_rand(
        0, count($departments) - 1
    )];

    $level = $levels[mt_rand(
        0, count($levels) - 1
    )];

    $status = $statuses[mt_rand(
        0, count($statuses) - 1
    )];

    $student_id = sprintf('CSEH2026-%04d', $i);

    $email = strtolower(
        $first . '.' . $last . $i .
        '@students.cseh-bcp.example'
    );

    $note = NULL;

    // Examiner challenge record.
    if ($i == 1042) {
        $note = 'CSEH-BCP{student_record_discovery}';
    }

    $stmt->execute(array(
        $student_id,
        $first,
        $last,
        $email,
        $department,
        $level,
        $status,
        $note
    ));

    $created++;
}

echo $created . " fictional student records created.\n";
