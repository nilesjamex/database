<!DOCTYPE html>
<html>
<head>
    <title>DriveSmart Dashboard</title>
    <link rel="stylesheet" href="./styles/home.css">
</head>
<body>
   <?php include 'components/nav.php'; ?>

    <div class="container">
        <div class="card">
            <h2>System Dashboard</h2>
            <div class="grid">
                <div class="card" style="text-align:center; border-left: 5px solid #2980b9;">
                    <h3>Inventory Management</h3>
                    <p>View and manage vehicle stock.</p>
                    <a href="view_tables.php?table=Cars" class="btn">View Cars</a>
                </div>
                <div class="card" style="text-align:center; border-left: 5px solid #27ae60;">
                    <h3>Sales Terminal</h3>
                    <p>Record new transactions.</p>
                    <a href="entries.php" class="btn">New Sale</a>
                </div>
                <div class="card" style="text-align:center; border-left: 5px solid #e67e22;">
                    <h3>Analytics & Reports</h3>
                    <p>Run financial and staff reports.</p>
                    <a href="reports.php" class="btn">View Reports</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>