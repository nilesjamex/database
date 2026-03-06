<?php 
    $conn = new mysqli("localhost", "root", "", "drivesmartmotorsltd");
    if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

    // Define your 15 queries here
    $queries = [
        1 => [
            "title" => "Cars Available for Sale", 
            "sql" => "SELECT CarID, Make, Model, Year, Colour, Mileage, FuelType, Transmission, Price FROM Cars WHERE Status = 'Available' ORDER BY Price ASC"
        ],
        2 => [
            "title" => "Total Sales Revenue", 
            "sql" => "SELECT SUM(SalePrice) AS TotalRevenue FROM Sales"
        ],
        3 => [
            "title" => "Upcoming Services", 
            "sql" => "SELECT s.ServiceID, c.CarID, s.ServiceDate, c.Make, c.Model, s.ServiceType, CONCAT(st.FirstName, ' ', st.LastName) AS Mechanic, s.ServiceCost, s.Notes FROM Services s JOIN Cars c ON s.CarID = c.CarID JOIN Staff st ON s.StaffID = st.StaffID WHERE s.ServiceDate > CURDATE() ORDER BY s.ServiceDate ASC"
        ],
        4 => [
            "title" => "Past Services History",
            "sql" => "SELECT s.ServiceID, c.CarID, s.ServiceDate, c.Make, c.Model, s.ServiceType, CONCAT(st.FirstName, ' ', st.LastName) AS Mechanic, s.ServiceCost, s.Notes FROM Services s JOIN Cars c ON s.CarID = c.CarID JOIN Staff st ON s.StaffID = st.StaffID WHERE s.ServiceDate <= CURDATE() ORDER BY s.ServiceDate DESC"
        ],
        5 => [
            "title" => "Total Profit (Margin Analysis)",
            "sql" => "SELECT SUM(s.SalePrice) AS TotalRevenue, SUM(c.Price) AS TotalStockCost, (SUM(s.SalePrice) - SUM(c.Price)) AS GrossProfit FROM Sales s JOIN Cars c ON s.CarID = c.CarID"
        ],
        6 => [
            "title" => "Customer Purchase History",
            "sql" => "SELECT s.SaleID, cust.CustomerID, s.SaleDate, CONCAT(cust.LastName, ', ', cust.FirstName) AS CustomerName, c.Make, c.Model, c.Year, s.SalePrice FROM Sales s JOIN Customers cust ON s.CustomerID = cust.CustomerID JOIN Cars c ON s.CarID = c.CarID ORDER BY cust.LastName ASC, s.SaleDate DESC"
        ],
        7 => [
            "title" => "Purchases by Customer (VIP List)",
            "sql" => "SELECT cust.CustomerID, CONCAT(cust.LastName, ', ', cust.FirstName) AS CustomerName, COUNT(s.SaleID) AS TotalCarsBought, SUM(s.SalePrice) AS TotalSpent FROM Sales s JOIN Customers cust ON s.CustomerID = cust.CustomerID GROUP BY cust.CustomerID, cust.LastName, cust.FirstName ORDER BY TotalCarsBought DESC, TotalSpent DESC"
        ],
        8 => [
            "title" => "Sales Performance by Staff",
            "sql" => "SELECT st.StaffID, CONCAT(st.LastName, ', ', st.FirstName) AS StaffName, st.JobTitle, COUNT(s.SaleID) AS CarsSold, COALESCE(SUM(s.SalePrice), 0) AS RevenueGenerated FROM Staff st LEFT JOIN Sales s ON st.StaffID = s.StaffID WHERE st.JobTitle = 'Salesperson' GROUP BY st.StaffID, st.LastName, st.FirstName, st.JobTitle ORDER BY RevenueGenerated DESC"
        ],
        9 => [
            "title" => "Sales by Month",
            "sql" => "SELECT DATE_FORMAT(SaleDate, '%Y-%M') AS SalesPeriod, COUNT(SaleID) AS CarsSold, SUM(SalePrice) AS MonthlyRevenue FROM Sales GROUP BY YEAR(SaleDate), MONTH(SaleDate), SalesPeriod ORDER BY YEAR(SaleDate) DESC, MONTH(SaleDate) DESC"
        ],
        10 => [
            "title" => "Service Productivity by Mechanic",
            "sql" => "SELECT st.StaffID, CONCAT(st.LastName, ', ', st.FirstName) AS Mechanic, COUNT(s.ServiceID) AS JobsCompleted, SUM(s.ServiceCost) AS TotalServiceValue FROM Services s JOIN Staff st ON s.StaffID = st.StaffID WHERE st.JobTitle = 'Mechanic' GROUP BY st.StaffID, st.LastName, st.FirstName ORDER BY JobsCompleted DESC"
        ],
        11 => [
            "title" => "Days in Stock Analysis",
            "sql" => "SELECT c.CarID, c.Make, c.Model, c.Status, c.PurchaseDate AS AcquiredDate, CASE WHEN s.SaleDate IS NULL THEN 'Not Yet Sold' ELSE DATE_FORMAT(s.SaleDate, '%Y-%m-%d') END AS SaleDate, DATEDIFF(COALESCE(s.SaleDate, CURDATE()), c.PurchaseDate) AS DaysInStock FROM Cars c LEFT JOIN Sales s ON c.CarID = s.CarID ORDER BY DaysInStock DESC"
        ],
        12 => [
            "title" => "Prospect List (No Purchases)",
            "sql" => "SELECT cust.CustomerID, cust.FirstName, cust.LastName, cust.Phone, cust.Email FROM Customers cust LEFT JOIN Sales s ON cust.CustomerID = s.CustomerID WHERE s.SaleID IS NULL"
        ],
        13 => [
            "title" => "Best-Selling Models",
            "sql" => "SELECT c.Make, c.Model, COUNT(s.SaleID) AS UnitsSold, AVG(DATEDIFF(s.SaleDate, c.PurchaseDate)) AS AvgDaysToSell FROM Sales s JOIN Cars c ON c.CarID = s.CarID GROUP BY c.Make, c.Model ORDER BY UnitsSold DESC"
        ],
        14 => [
            "title" => "Green Energy Customer Segment",
            "sql" => "SELECT DISTINCT cust.CustomerID, CONCAT(cust.LastName, ', ', cust.FirstName) AS CustomerName, cust.Email, c.Model AS VehicleBought, c.FuelType FROM Customers cust JOIN Sales s ON s.CustomerID = cust.CustomerID JOIN Cars c ON c.CarID = s.CarID WHERE c.FuelType IN ('Electric', 'Hybrid')"
        ],
        15 => [
            "title" => "High-Maintenance Inventory", 
            "sql" => "SELECT c.CarID, c.Make, c.Model, COUNT(sv.ServiceID) AS ServiceCount, SUM(sv.ServiceCost) AS TotalRepairCost FROM Cars c JOIN Services sv ON sv.CarID = c.CarID GROUP BY c.CarID, c.Make, c.Model HAVING COUNT(sv.ServiceID) >= 2 ORDER BY ServiceCount DESC"
        ]
    ];

    $selected_id = isset($_GET['q']) ? (int)$_GET['q'] : 1;
    // Default to query 1 if the selected ID doesn't exist
    $current_query = isset($queries[$selected_id]) ? $queries[$selected_id] : $queries[1];

    // Execute using mysqli (Updated from your snippet which mixed mysqli and PDO)
    $results = [];
    $error = null;
    
    $result_obj = $conn->query($current_query['sql']);
    
    if ($result_obj) {
        // Check if it's a SELECT query that returns rows
        if ($result_obj instanceof mysqli_result) {
            while ($row = $result_obj->fetch_assoc()) {
                $results[] = $row;
            }
        }
    } else {
        $error = $conn->error;
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link rel="stylesheet" href="./styles/reports.css">
    <link rel="stylesheet" href="./styles/tables.css">
</head>
<body>
   <?php include 'components/nav.php'; ?>
    
    <div class="container">
        <!-- Selection Form -->
        <div class="card">
            <form method="GET">
                <label>Select Report:</label><br><br>
                <select name="q" onchange="this.form.submit()">
                    <?php foreach ($queries as $id => $q): ?>
                        <option value="<?php echo $id; ?>" <?php if($id == $selected_id) echo 'selected'; ?>>
                            <?php echo $id . ". " . $q['title']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <!-- Results Display -->
        <div class="card">
            <h3><?php echo $current_query['title']; ?></h3>
            
            <?php if(isset($error)): ?>
                <p style="color: red;">SQL Error: <?php echo $error; ?></p>
            
            <?php elseif(count($results) > 0): ?>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <!-- Dynamically generate headers based on the first row keys -->
                                <?php foreach(array_keys($results[0]) as $col): ?>
                                    <th><?php echo htmlspecialchars($col); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($results as $row): ?>
                                <tr>
                                    <?php foreach($row as $cell): ?>
                                        <td><?php echo htmlspecialchars($cell); ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No results found for this report.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>