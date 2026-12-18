
<?php

require_once dirname(__FILE__) . '/../includes/functions.php';

require_login();

$user = current_user();

$student_count = get_count('students');
$staff_count = get_count('staff');
$payroll_count = get_count('payroll');

$payroll_total = 0;

try {
    $stmt = db()->query(
        "SELECT SUM(monthly_salary) AS total
         FROM payroll"
    );

    $result = $stmt->fetch();

    if ($result && $result['total'] !== null) {
        $payroll_total = $result['total'];
    }

} catch (Exception $ex) {
    $payroll_total = 0;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard | CSEH-BCP</title>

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

        <div class="sidebar-label">
            MAIN MENU
        </div>

        <nav class="sidebar-nav">

            <a href="index.php" class="active">
                <span>▦</span> Dashboard
            </a>

            <a href="../students/index.php">
                <span>♙</span> Students
            </a>

            <a href="../staff/index.php">
                <span>♧</span> Staff
            </a>

            <a href="../payroll/index.php">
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
                <h1>Dashboard</h1>
                <p>Company overview and management.</p>
            </div>

            <div class="user-profile">
                <div class="avatar">
                    <?= strtoupper(substr(e($user['username']), 0, 1)) ?>
                </div>

                <div>
                    <strong><?= e($user['username']) ?></strong>
                    <small><?= e(ucfirst($user['role'])) ?></small>
                </div>
            </div>

        </header>

        <section class="welcome-banner">

            <div>
                <span>COMPANY OVERVIEW</span>

                <h2>
                    Welcome back,
                    <?= e($user['username']) ?>.
                </h2>

                <p>
                    Here's an overview of CSEH-BCP
                    management operations.
                </p>
            </div>

            <div class="welcome-decoration">CSEH</div>

        </section>

        <section class="dashboard-section">

            <div class="section-title">
                <div>
                    <h2>Overview</h2>
                    <p>Current company statistics</p>
                </div>
            </div>

            <div class="stat-grid">

                <div class="stat-card">
                    <div class="stat-icon blue">♙</div>

                    <div class="stat-info">
                        <span>Total Students</span>
                        <h3><?= number_format($student_count) ?></h3>
                        <small>Registered records</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">♧</div>

                    <div class="stat-info">
                        <span>Total Staff</span>
                        <h3><?= number_format($staff_count) ?></h3>
                        <small>Company employees</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">▤</div>

                    <div class="stat-info">
                        <span>Payroll Records</span>
                        <h3><?= number_format($payroll_count) ?></h3>
                        <small>Recorded entries</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">₦</div>

                    <div class="stat-info">
                        <span>Monthly Payroll</span>
                        <h3>
                            ₦<?= number_format(
                                (float)$payroll_total,
                                2
                            ) ?>
                        </h3>
                        <small>Recorded salary total</small>
                    </div>
                </div>

            </div>

        </section>

        <section class="dashboard-section">

            <div class="section-title">
                <div>
                    <h2>Management Modules</h2>
                    <p>Access company management records.</p>
                </div>
            </div>

            <div class="module-grid">

                <a href="../students/index.php"
                   class="module-card">

                    <div class="module-icon blue">♙</div>

                    <h3>Student Management</h3>

                    <p>
                        View student profiles,
                        academic information and records.
                    </p>

                    <span>Open module →</span>

                </a>

                <a href="../staff/index.php"
                   class="module-card">

                    <div class="module-icon purple">♧</div>

                    <h3>Staff Management</h3>

                    <p>
                        Access employee profiles,
                        departments and staff information.
                    </p>

                    <span>Open module →</span>

                </a>

                <a href="../payroll/index.php"
                   class="module-card">

                    <div class="module-icon green">▤</div>

                    <h3>Payroll Management</h3>

                    <p>
                        Review employee compensation
                        and payroll records.
                    </p>

                    <span>Open module →</span>

                </a>

            </div>

        </section>

        <footer class="dashboard-footer">
            CSEH-BCP Corporate Management System
            &copy; <?= date('Y') ?>
        </footer>

    </main>

</div>

</body>
</html>
