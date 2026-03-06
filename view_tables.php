<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./styles/tables.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/fill/style.css" />
    <title>COMP11223 Coursework</title>
</head>

<body>
    <?php include 'components/nav.php'; ?>

    <?php
    $conn = new mysqli("localhost", "root", "", "drivesmartmotorsltd");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // --- HANDLE DELETE CAR ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_car_id'])) {
        $del_id = intval($_POST['delete_car_id']);
        // Double check condition before deleting
        $check = $conn->query("SELECT cars.Status, COUNT(services.ServiceID) as ServiceCount 
                               FROM cars LEFT JOIN services ON cars.CarID = services.CarID 
                               WHERE cars.CarID = $del_id GROUP BY cars.CarID");
        $row = $check->fetch_assoc();

        if ($row && $row['Status'] == 'Available' && $row['ServiceCount'] == 0) {
            $conn->query("DELETE FROM cars WHERE CarID = $del_id");
            echo "<script>alert('Car deleted successfully'); window.location.href='?view=cars';</script>";
        } else {
            echo "<script>alert('Cannot delete this car. It may have been sold or has service history.');</script>";
        }
    }

    // --- 1. HANDLE INPUTS (View, Search, Sort, Order) ---
    
    $current_view = isset($_GET['view']) ? $_GET['view'] : 'cars';
    $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

    // Sort logic
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'default';
    $order = isset($_GET['order']) ? $_GET['order'] : 'ASC';

    function sortHeader($colName, $displayText)
    {
        global $current_view, $search, $sort, $order;
        $newOrder = ($sort == $colName && $order == 'ASC') ? 'DESC' : 'ASC';
        $arrow = "";
        if ($sort == $colName) {
            $arrow = ($order == 'ASC') ? " &#9650;" : " &#9660;";
        }
        return "<a href='?view=$current_view&search=$search&sort=$colName&order=$newOrder'>$displayText$arrow</a>";
    }
    ?>

    <div class="content">
        <div class="content-item">
            <h1>View Data</h1>

            <div class="content-btns">
                <a href="?view=cars" class="<?php echo ($current_view == 'cars') ? 'active' : ''; ?>">Cars</a>
                <a href="?view=customers"
                    class="<?php echo ($current_view == 'customers') ? 'active' : ''; ?>">Customers</a>
                <a href="?view=staff" class="<?php echo ($current_view == 'staff') ? 'active' : ''; ?>">Staff</a>
                <a href="?view=sales" class="<?php echo ($current_view == 'sales') ? 'active' : ''; ?>">Sales</a>
                <a href="?view=services"
                    class="<?php echo ($current_view == 'services') ? 'active' : ''; ?>">Services</a>
            </div>
        </div>

        <div class="search-container">
            <form method="GET" action="">
                <input type="hidden" name="view" value="<?php echo $current_view; ?>">
                <input type="text" name="search" placeholder="Type to search <?php echo ucfirst($current_view); ?>..."
                    value="<?php echo htmlspecialchars($search); ?>" oninput="this.form.submit()"
                    onfocus="var val=this.value; this.value=''; this.value= val;" autofocus>
                <?php if ($search): ?>
                    <a href="?view=<?php echo $current_view; ?>"><button type="button">Clear</button></a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <?php
    // --- 2. SWITCH STATEMENT ---
    switch ($current_view) {

        case 'cars':
            // LEFT JOIN to include cars with 0 services, and COUNT services
            $sql = "SELECT cars.*, COUNT(services.ServiceID) as ServiceCount 
                    FROM cars 
                    LEFT JOIN services ON cars.CarID = services.CarID";

            if ($search) {
                $sql .= " WHERE Make LIKE '%$search%' OR Model LIKE '%$search%' OR Colour LIKE '%$search%'";
            }

            $sql .= " GROUP BY cars.CarID";

            // Allow sorting for Cars
            if ($sort == 'make')
                $sql .= " ORDER BY Make $order";
            elseif ($sort == 'price')
                $sql .= " ORDER BY Price $order";
            elseif ($sort == 'year')
                $sql .= " ORDER BY Year $order";
            else
                $sql .= " ORDER BY CarID ASC";

            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr>
                        <th>CarID</th>
                        <th>" . sortHeader('make', 'Make') . "</th>
                        <th>" . sortHeader('year', 'Year') . "</th>
                        <th>Model</th>
                        <th>Colour</th>
                        <th>Mileage</th>
                        <th>Fuel</th>
                        <th>Trans</th>
                        <th>" . sortHeader('price', 'Price') . "</th>
                        <th>Status</th>
                        <th>Service History</th>
                        <th>Actions</th>
                      </tr>";
                while ($row = $result->fetch_assoc()) {
                    // Service History Icon
                    $hasHistory = $row['ServiceCount'] > 0;
                    $historyIcon = $hasHistory ? "<span style='color:green'>&#10004;</span>" : "<span style='color:red'>&#10060;</span>";

                    // Actions (Edit/Delete)
                    $actions = "";
                    if ($row['Status'] == 'Available' && !$hasHistory) {
                        $actions .= "<form method='POST' style='display:flex;' onsubmit='return confirm(\"Are you sure you want to delete this car?\");'>
                                        <input type='hidden' name='delete_car_id' value='{$row['CarID']}'>
                                                                          <i class=\"ph ph-trash\"></i>
                                     </form>";
                        $actions .= " <a href='edit_car.php?id={$row['CarID']}' style='margin-bottom: -28px;'><i class=\"ph ph-pencil\"></i></a>";
                    }

                    echo "<tr>
                            <td>{$row['CarID']}</td>
                            <td>{$row['Make']}</td>
                            <td>{$row['Year']}</td>
                            <td>{$row['Model']}</td>
                            <td>{$row['Colour']}</td>
                            <td>{$row['Mileage']}</td>
                            <td>{$row['FuelType']}</td>
                            <td>{$row['Transmission']}</td>
                            <td>{$row['Price']}</td>
                            <td>{$row['Status']}</td>
                            <td style='text-align:center;'>{$historyIcon}</td>
                            <td>{$actions}</td>
                          </tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No cars found.</p>";
            }
            break;

        case 'customers':
            $sql = "SELECT * FROM customers";
            if ($search) {
                $sql .= " WHERE FirstName LIKE '%$search%' OR LastName LIKE '%$search%' OR Email LIKE '%$search%'";
            }
            if ($sort == 'lname')
                $sql .= " ORDER BY LastName $order";
            elseif ($sort == 'city')
                $sql .= " ORDER BY City $order";
            else
                $sql .= " ORDER BY CustomerID ASC";

            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>" . sortHeader('lname', 'Last Name') . "</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>" . sortHeader('city', 'City') . "</th>
                      </tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>{$row['CustomerID']}</td><td>{$row['FirstName']}</td><td>{$row['LastName']}</td><td>{$row['Email']}</td><td>{$row['Phone']}</td><td>{$row['City']}</td></tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No customers found.</p>";
            }
            break;

        case 'staff':
            $sql = "SELECT * FROM staff";
            if ($search) {
                $sql .= " WHERE FirstName LIKE '%$search%' OR LastName LIKE '%$search%' OR JobTitle LIKE '%$search%'";
            }
            if ($sort == 'lname')
                $sql .= " ORDER BY LastName $order";
            elseif ($sort == 'job')
                $sql .= " ORDER BY JobTitle $order";
            else
                $sql .= " ORDER BY StaffID ASC";

            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>" . sortHeader('job', 'Job Title') . "</th>
                        <th>Email</th>
                        <th>Phone</th>
                      </tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>{$row['StaffID']}</td><td>{$row['FirstName']} {$row['LastName']}</td><td>{$row['JobTitle']}</td><td>{$row['Email']}</td><td>{$row['Phone']}</td></tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No staff found.</p>";
            }
            break;

        case 'sales':
            $sql = "SELECT sales.*, cars.Make, cars.Model, customers.FirstName AS c_name, staff.FirstName AS s_name 
                    FROM sales 
                    JOIN cars ON sales.CarID = cars.CarID 
                    JOIN customers ON sales.CustomerID = customers.CustomerID 
                    JOIN staff ON sales.StaffID = staff.StaffID";

            if ($search) {
                $sql .= " WHERE cars.Make LIKE '%$search%' OR cars.Model LIKE '%$search%' OR customers.FirstName LIKE '%$search%'";
            }
            if ($sort == 'price')
                $sql .= " ORDER BY sales.SalePrice $order";
            elseif ($sort == 'date')
                $sql .= " ORDER BY sales.SaleDate $order";
            else
                $sql .= " ORDER BY sales.SaleID ASC";

            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr>
                        <th>SaleID</th>
                        <th>Car</th>
                        <th>Customer</th>
                        <th>Staff</th>
                        <th>" . sortHeader('date', 'Sale Date') . "</th>
                        <th>" . sortHeader('price', 'Price') . "</th>
                      </tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>{$row['SaleID']}</td><td>{$row['Make']} {$row['Model']}</td><td>{$row['c_name']}</td><td>{$row['s_name']}</td><td>{$row['SaleDate']}</td><td>{$row['SalePrice']}</td></tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No sales found.</p>";
            }
            break;

        case 'services':
            $sql = "SELECT * FROM services 
                    JOIN staff ON services.StaffID = staff.StaffID 
                    JOIN cars ON services.CarID = cars.CarID";

            if ($search) {
                $sql .= " WHERE cars.Make LIKE '%$search%' OR cars.Model LIKE '%$search%' OR services.ServiceType LIKE '%$search%'";
            }
            if ($sort == 'cost')
                $sql .= " ORDER BY ServiceCost $order";
            elseif ($sort == 'type')
                $sql .= " ORDER BY ServiceType $order";
            else
                $sql .= " ORDER BY ServiceID ASC";

            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr>
                        <th>ID</th>
                        <th>Car</th>
                        <th>Staff</th>
                        <th>" . sortHeader('type', 'Type') . "</th>
                        <th>" . sortHeader('cost', 'Cost') . "</th>
                        <th>Notes</th>
                      </tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>{$row['ServiceID']}</td><td>{$row['Make']} {$row['Model']}</td><td>{$row['FirstName']}</td><td>{$row['ServiceType']}</td><td>{$row['ServiceCost']}</td><td>{$row['Notes']}</td></tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No services found.</p>";
            }
            break;

        default:
            echo "<p>Please select a category above.</p>";
            break;
    }

    $conn->close();
    ?>
</body>

</html>