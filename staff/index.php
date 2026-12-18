
<?php

require_once dirname(__FILE__) . '/../includes/functions.php';

require_login();

$search = '';

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$page = 1;

if (isset($_GET['page'])) {
    $page = intval($_GET['page']);
}

if ($page < 1) {
    $page = 1;
}

$per_page = 10;
$offset = ($page - 1) * $per_page;

$where = '';
$params = array();

if ($search != '') {

    $where = " WHERE staff_id LIKE ?
               OR first_name LIKE ?
               OR last_name LIKE ?
               OR email LIKE ?
               OR department LIKE ?
               OR position LIKE ? ";

    $term = '%' . $search . '%';

    $params = array(
        $term, $term, $term,
        $term, $term, $term
    );
}

// Count matching employees.
$count_sql = "SELECT COUNT(*) AS total
              FROM staff " . $where;

$count_stmt = db()->prepare($count_sql);
$count_stmt->execute($params);

$count_result = $count_stmt->fetch();

$total_records = (int)$count_result['total'];

$total_pages = max(
    1,
    ceil($total_records / $per_page)
);

if ($page > $total_pages) {
    $page = $total_pages;
    $offset = ($page - 1) * $per_page;
}

// Retrieve employee records.
$sql = "SELECT staff_id, first_name, last_name,
               email, department, position, status
        FROM staff "
        . $where .
        " ORDER BY staff_id ASC
          LIMIT " . intval($offset) . ", " . intval($per_page);

$stmt = db()->prepare($sql);
$stmt->execute($params);

$employees = $stmt->fetchAll();

$user = current_user();

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Staff Management | CSEH-BCP</title>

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

            <a href="index.php" class="active">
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
                <h1>Staff Management</h1>
                <p>Employee information and company workforce.</p>
            </div>

            <div class="user-profile">

                <div class="avatar">S</div>

                <div>
                    <strong><?= e($user['username']) ?></strong>
                    <small><?= e(ucfirst($user['role'])) ?></small>
                </div>

            </div>

        </header>

        <section class="records-summary">

            <div>
                <h2>Employee Directory</h2>

                <p>
                    View and search CSEH-BCP employees.
                </p>
            </div>

            <div class="records-total">

                <strong><?= number_format($total_records) ?></strong>

                <span>Matching employees</span>

            </div>

        </section>

        <section class="records-panel">

            <form method="GET"
                  action="index.php"
                  class="search-form">

                <input
                    type="text"
                    name="search"
                    value="<?= e($search) ?>"
                    placeholder="Search employee, ID, email, department or position..."
                >

                <button type="submit">
                    Search
                </button>

                <?php if ($search != ''): ?>

                    <a href="index.php" class="clear-search">
                        Clear
                    </a>

                <?php endif; ?>

            </form>

            <div class="table-responsive">

                <table class="records-table">

                    <thead>

                        <tr>
                            <th>Staff ID</th>
                            <th>Employee Name</th>
                            <th>Email Address</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (count($employees) > 0): ?>

                        <?php foreach ($employees as $employee): ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?= e($employee['staff_id']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= e(
                                        $employee['first_name'] .
                                        ' ' .
                                        $employee['last_name']
                                    ) ?>
                                </td>

                                <td>
                                    <?= e($employee['email']) ?>
                                </td>

                                <td>
                                    <?= e($employee['department']) ?>
                                </td>

                                <td>
                                    <?= e($employee['position']) ?>
                                </td>

                                <td>
                                    <span class="record-status">
                                        <?= e($employee['status']) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty-records">
                                No matching employees found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="pagination">

                <div class="pagination-info">
                    Page <?= $page ?> of <?= $total_pages ?>
                </div>

                <div class="pagination-links">

                    <?php if ($page > 1): ?>

                        <a href="?page=1&amp;search=<?= urlencode($search) ?>">
                            First
                        </a>

                        <a href="?page=<?= $page - 1 ?>&amp;search=<?= urlencode($search) ?>">
                            Previous
                        </a>

                    <?php endif; ?>

                    <?php if ($page < $total_pages): ?>

                        <a href="?page=<?= $page + 1 ?>&amp;search=<?= urlencode($search) ?>">
                            Next
                        </a>

                        <a href="?page=<?= $total_pages ?>&amp;search=<?= urlencode($search) ?>">
                            Last
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </section>

        <footer class="dashboard-footer">
            CSEH-BCP Staff Management System
            &copy; <?= date('Y') ?>
        </footer>

    </main>

</div>

</body>
</html>
