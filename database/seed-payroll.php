
<?php

if (PHP_SAPI != 'cli') {
    header('HTTP/1.0 404 Not Found');
    exit;
}

require_once dirname(__FILE__) . '/../includes/database.php';

$staff = db()->query(
    "SELECT staff_id, first_name, last_name
     FROM staff ORDER BY staff_id"
)->fetchAll();

if (count($staff) == 0) {
    exit("No staff records found. Seed staff first.\n");
}

$existing = db()->query(
    "SELECT COUNT(*) AS total FROM payroll"
)->fetch();

if ((int)$existing['total'] > 0) {
    exit("Payroll records already exist. No changes made.\n");
}

$banks = array(
    'Meridian Demo Bank',
    'Northstar Training Bank',
    'Crestview Fictional Bank',
    'Bluebridge Demo Bank'
);

$payroll_sql = "INSERT INTO payroll
    (staff_id, monthly_salary, payment_status)
    VALUES (?, ?, ?)";

$bank_sql = "INSERT INTO bank_details
    (staff_id, bank_name, account_name,
     account_number, test_marker)
    VALUES (?, ?, ?, ?, NULL)";

$payroll_stmt = db()->prepare($payroll_sql);
$bank_stmt = db()->prepare($bank_sql);

db()->beginTransaction();

try {

    $created = 0;

    foreach ($staff as $index => $employee) {

        $staff_id = $employee['staff_id'];

        $account_name =
            $employee['first_name'] . ' ' .
            $employee['last_name'];

        $bank = $banks[$index % count($banks)];

        // Synthetic account number for the lab only.
        $account_number = sprintf(
            'DEMO-%06d',
            $index + 100001
        );

        $salary = mt_rand(180000, 650000);

        $payroll_stmt->execute(array(
            $staff_id,
            $salary,
            'Pending'
        ));

        $bank_stmt->execute(array(
            $staff_id,
            $bank,
            $account_name,
            $account_number
        ));

        $created++;
    }

    db()->commit();

    echo $created . " payroll records created.\n";
    echo $created . " fictional bank records created.\n";

} catch (Exception $ex) {

    db()->rollBack();

    echo "Payroll generation failed.\n";
    exit;
}
