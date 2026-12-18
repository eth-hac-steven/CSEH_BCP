
<?php

// Run from CLI only.
if (PHP_SAPI != 'cli') {
    header('HTTP/1.0 404 Not Found');
    exit;
}

require_once dirname(__FILE__) . '/../includes/database.php';

$count = db()->query(
    "SELECT COUNT(*) AS total FROM staff"
)->fetch();

if ((int)$count['total'] > 0) {
    exit("Staff records already exist. No records changed.\n");
}

$employees = array(
    array('Steve', 'Morgan', 'Chief Executive Officer', 'Management'),
    array('Sarah', 'Johnson', 'Human Resources Manager', 'Human Resources'),
    array('David', 'Williams', 'Finance Director', 'Finance'),
    array('Michael', 'Brown', 'IT Manager', 'Information Technology'),
    array('Grace', 'Davis', 'Accountant', 'Finance'),
    array('Daniel', 'Wilson', 'Systems Administrator', 'Information Technology'),
    array('Esther', 'Thomas', 'HR Officer', 'Human Resources'),
    array('James', 'Jackson', 'Software Developer', 'Technology'),
    array('Rebecca', 'White', 'Database Administrator', 'Technology'),
    array('Samuel', 'Harris', 'Network Engineer', 'Information Technology'),
    array('Victoria', 'Martin', 'Payroll Officer', 'Finance'),
    array('Joseph', 'Thompson', 'Security Analyst', 'Information Technology'),
    array('Mary', 'Garcia', 'Administrative Officer', 'Administration'),
    array('Peter', 'Robinson', 'Project Manager', 'Management'),
    array('Faith', 'Lewis', 'Business Analyst', 'Technology'),
    array('Nathan', 'Walker', 'Technical Support Officer', 'Information Technology'),
    array('Deborah', 'Hall', 'Recruitment Officer', 'Human Resources'),
    array('Victor', 'Allen', 'Financial Analyst', 'Finance'),
    array('Joy', 'Young', 'Office Manager', 'Administration'),
    array('Benjamin', 'King', 'Compliance Officer', 'Management')
);

$sql = "INSERT INTO staff
        (staff_id, first_name, last_name,
         email, department, position, status)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = db()->prepare($sql);

$created = 0;

foreach ($employees as $index => $employee) {

    $number = $index + 1;

    $staff_id = sprintf('BCP-STAFF-%03d', $number);

    $email = strtolower(
        $employee[0] . '.' .
        $employee[1] .
        '@cseh-bcp.example'
    );

    $status = 'Active';

    $stmt->execute(array(
        $staff_id,
        $employee[0],
        $employee[1],
        $email,
        $employee[3],
        $employee[2],
        $status
    ));

    $created++;
}

echo $created . " fictional staff records created.\n";
