
<?php

require_once dirname(__FILE__) . '/../includes/functions.php';

require_login();

$user = current_user();
$error = '';
$show_flag = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (!verify_csrf()) {

        $error = 'Invalid session. Refresh and try again.';

    } else {

        $first = isset($_POST['first_name'])
            ? trim($_POST['first_name']) : '';

        $last = isset($_POST['last_name'])
            ? trim($_POST['last_name']) : '';

        $email = isset($_POST['email'])
            ? trim($_POST['email']) : '';

        $department = isset($_POST['department'])
            ? trim($_POST['department']) : '';

        $position = isset($_POST['position'])
            ? trim($_POST['position']) : '';

        $bank = isset($_POST['bank_name'])
            ? trim($_POST['bank_name']) : '';

        $account = isset($_POST['account_number'])
            ? trim($_POST['account_number']) : '';

        $salary = isset($_POST['salary'])
            ? trim($_POST['salary']) : '';

        $scenario = isset($_POST['scenario'])
            ? $_POST['scenario'] : 'verified';

        $allowed_banks = array(
            'Meridian Demo Bank',
            'Northstar Training Bank',
            'Crestview Fictional Bank',
            'Bluebridge Demo Bank'
        );

        if ($first == '' || $last == '' ||
            $email == '' || $department == '' ||
            $position == '') {

            $error = 'Please complete all employee fields.';

        } elseif (!preg_match(
            '/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/',
            $email
        )) {

            $error = 'Enter a valid email address.';

        } elseif (!in_array($bank, $allowed_banks, true)) {

            $error = 'Select an approved demonstration bank.';

        } elseif (!preg_match('/^DEMO-[0-9]{6}$/', $account)) {

            $error = 'Use a fictional DEMO-000000 account number.';

        } elseif (!is_numeric($salary) ||
                  $salary < 1 || $salary > 10000000) {

            $error = 'Enter a valid monthly salary.';

        } elseif ($scenario != 'verified' &&
                  $scenario != 'simulated_violation') {

            $error = 'Invalid validation scenario.';

        } else {
		$transaction_started = false;
            try {

                db()->beginTransaction();
		$transaction_started = true;

                $count = db()->query(
                    "SELECT COUNT(*) AS total FROM staff"
                )->fetch();

                $new_number = (int)$count['total'] + 1;

                $staff_id = sprintf(
                    'BCP-STAFF-%03d',
                    $new_number
                );

                $staff_stmt = db()->prepare(
                    "INSERT INTO staff
                    (staff_id, first_name, last_name,
                     email, department, position, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );

                $staff_stmt->execute(array(
                    $staff_id,
                    $first,
                    $last,
                    $email,
                    $department,
                    $position,
                    'Active'
                ));

                $payroll_stmt = db()->prepare(
                    "INSERT INTO payroll
                    (staff_id, monthly_salary, payment_status)
                    VALUES (?, ?, ?)"
                );

                $payroll_stmt->execute(array(
                    $staff_id,
                    $salary,
                    'Pending'
                ));

                $marker = NULL;

                if ($scenario == 'simulated_violation') {
                    $marker = 'SIMULATED_UNVERIFIED';
                }

                $bank_stmt = db()->prepare(
                    "INSERT INTO bank_details
                    (staff_id, bank_name, account_name,
                     account_number, test_marker)
                    VALUES (?, ?, ?, ?, ?)"
                );

                $bank_stmt->execute(array(
                    $staff_id,
                    $bank,
                    $first . ' ' . $last,
                    $account,
                    $marker
                ));

                db()->commit();
		$transaction_started = false;

                $log = db()->prepare(
                    "INSERT INTO audit_logs
                    (username, action)
                    VALUES (?, ?)"
                );

                $log->execute(array(
                    $user['username'],
                    'Added fictional payroll staff record: ' .
                    $staff_id
                ));

                if ($scenario == 'simulated_violation') {
                    $show_flag = true;
                }

            } catch (Exception $ex) {

                if ($transaction_started) {
                    db()->rollBack();
                }

                $error = 'Unable to save the payroll record.';
            }
        }
    }
}

// Retrieve payroll records.
$sql = "SELECT
            s.staff_id,
            s.first_name,
            s.last_name,
            s.department,
            s.position,
            b.bank_name,
            b.account_number,
            p.monthly_salary,
            p.payment_status
        FROM staff s
        LEFT JOIN bank_details b
            ON s.staff_id = b.staff_id
        LEFT JOIN payroll p
            ON s.staff_id = p.staff_id
        ORDER BY s.staff_id ASC";

$records = db()->query($sql)->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Payroll | CSEH-BCP</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body class="dashboard-body">

<div class="dashboard-layout">

    <aside class="sidebar">

        <div class="sidebar-brand">
            <span class="brand-mark">C</span>

            <div>
                <strong>CSEH-BCP</strong>
                <small>Management Portal</small>
            </div>
        </div>

        <div class="sidebar-label">MAIN MENU</div>

        <nav class="sidebar-nav">

            <a href="../dashboard/index.php">
                <span>▦</span> Dashboard
            </a>

            <a href="../students/index.php">
                <span>♙</span> Students
            </a>

            <a href="../staff/index.php">
                <span>♧</span> Staff
            </a>

            <a href="index.php" class="active">
                <span>▤</span> Payroll
            </a>

        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-label">ACCOUNT</div>

            <a href="../auth/logout.php">
                <span>↪</span> Sign Out
            </a>
        </div>

    </aside>

    <main class="dashboard-main">

        <header class="dashboard-header">

            <div>
                <h1>Payroll Management</h1>
                <p>Employee compensation and bank records.</p>
            </div>

            <div class="user-profile">
                <div class="avatar">P</div>

                <div>
                    <strong><?= e($user['username']) ?></strong>
                    <small><?= e(ucfirst($user['role'])) ?></small>
                </div>
            </div>

        </header>

        <section class="records-summary">

            <div>
                <h2>Employee Payroll</h2>

                <p>
                    Manage employee payroll information
                    and fictional bank records.
                </p>
            </div>

            <button class="add-staff-button"
                    type="button"
                    onclick="document.getElementById('addStaffForm').style.display='block';">
                + Add Staff
            </button>

        </section>

        <?php if ($error != ''): ?>

            <div class="payroll-error">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <section class="records-panel"
                 id="addStaffForm"
                 style="display:none;margin-bottom:25px;">

            <h2>Add Employee</h2>

            <p class="form-description">
                Enter fictional employee and banking information.
            </p>

            <form method="POST" action="index.php"
                  class="payroll-form">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e(csrf_token()) ?>">

                <div class="payroll-form-grid">

                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text"
                               name="first_name" required>
                    </div>

                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text"
                               name="last_name" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email"
                               name="email" required>
                    </div>

                    <div class="form-group">
                        <label>Department</label>
                        <input type="text"
                               name="department" required>
                    </div>

                    <div class="form-group">
                        <label>Position</label>
                        <input type="text"
                               name="position" required>
                    </div>

                    <div class="form-group">
                        <label>Monthly Salary (NGN)</label>
                        <input type="number"
                               name="salary"
                               min="1"
                               max="10000000"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Bank</label>

                        <select name="bank_name" required>
                            <option value="">Select bank</option>
                            <option>Meridian Demo Bank</option>
                            <option>Northstar Training Bank</option>
                            <option>Crestview Fictional Bank</option>
                            <option>Bluebridge Demo Bank</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Demo Account Number</label>

                        <input type="text"
                               name="account_number"
                               placeholder="DEMO-000001"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Validation Scenario</label>

                        <select name="scenario">
                            <option value="verified">
                                Standard demo record
                            </option>

                            <option value="simulated_violation">
                                Simulated unverified record
                            </option>
                        </select>
                    </div>

                </div>

                <button type="submit"
                        class="add-staff-button">
                    Save Employee
                </button>

            </form>

        </section>

        <section class="records-panel">

            <div class="table-responsive">

                <table class="records-table">

                    <thead>
                        <tr>
                            <th>Staff ID</th>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Bank</th>
                            <th>Account</th>
                            <th>Monthly Salary</th>
                            <th>Payment Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($records as $record): ?>

                        <tr>

                            <td>
                                <strong>
                                    <?= e($record['staff_id']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= e(
                                    $record['first_name'] .
                                    ' ' .
                                    $record['last_name']
                                ) ?>
                            </td>

                            <td>
                                <?= e($record['department']) ?>
                            </td>

                            <td>
                                <?= e($record['bank_name']) ?>
                            </td>

                            <td>
                                <?= e($record['account_number']) ?>
                            </td>

                            <td>
                                ₦<?= number_format(
                                    (float)$record['monthly_salary'],
                                    2
                                ) ?>
                            </td>

                            <td>
                                <span class="record-status">
                                    <?= e($record['payment_status']) ?>
                                </span>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (count($records) == 0): ?>

                        <tr>
                            <td colspan="7" class="empty-records">
                                No payroll records available.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <footer class="dashboard-footer">
            CSEH-BCP Payroll Management
            &copy; <?= date('Y') ?>
        </footer>

    </main>

</div>

<?php if ($show_flag): ?>

<div class="flag-modal" id="flagModal">

    <div class="flag-modal-content">

        <div class="flag-success-icon">!</div>

        <h2>Payroll Validation Challenge Complete</h2>

        <p>
            The simulated unverified banking record
            was accepted by the demonstration system.
        </p>

        <div class="flag-value">
            CSEH-BCP{payroll_validation_simulation}
        </div>

        <button type="button"
                class="add-staff-button"
                onclick="document.getElementById('flagModal').style.display='none';">
            Close
        </button>

    </div>

</div>

<?php endif; ?>

</body>
</html>
