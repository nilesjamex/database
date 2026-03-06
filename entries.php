<?php
// 1. DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "drivesmartmotorsltd");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";
$msg_type = ""; // 'success' or 'error'

// 2. HANDLE FORM SUBMISSIONS
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $action = $_POST['form_type']; // Hidden input to tell us which form was sent

    // --- ADD CAR ---
    if ($action == 'add_car') {
        $stmt = $conn->prepare("INSERT INTO Cars (Make, Model, Year, Colour, Mileage, FuelType, Transmission, Price, Status, PurchaseDate) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Available', CURDATE())");
        $stmt->bind_param("ssisissd", $_POST['make'], $_POST['model'], $_POST['year'], $_POST['colour'], $_POST['mileage'], $_POST['fuel'], $_POST['transmission'], $_POST['price']);

        if ($stmt->execute()) {
            $msg = "New Car added to inventory!";
            $msg_type = "success";
        } else {
            $msg = "Error: " . $conn->error;
            $msg_type = "error";
        }
    }

    // --- ADD CUSTOMER ---
    elseif ($action == 'add_customer') {
        $stmt = $conn->prepare("INSERT INTO Customers (FirstName, LastName, Email, Phone, Address, City, Postcode) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $_POST['fname'], $_POST['lname'], $_POST['email'], $_POST['phone'], $_POST['address'], $_POST['city'], $_POST['postcode']);

        if ($stmt->execute()) {
            $msg = "New Customer registered!";
            $msg_type = "success";
        } else {
            $msg = "Error: " . $conn->error;
            $msg_type = "error";
        }
    }

    // --- ADD STAFF ---
    elseif ($action == 'add_staff') {
        $stmt = $conn->prepare("INSERT INTO Staff (FirstName, LastName, JobTitle, Email, Phone) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $_POST['fname'], $_POST['lname'], $_POST['job'], $_POST['email'], $_POST['phone']);

        if ($stmt->execute()) {
            $msg = "New Staff member added!";
            $msg_type = "success";
        } else {
            $msg = "Error: " . $conn->error;
            $msg_type = "error";
        }
    }

    // --- ADD SALE (Transaction: Insert Sale + Update Car) ---
    elseif ($action == 'add_sale') {
        // Start Transaction
        $conn->begin_transaction();
        try {
            // 1. Insert Sale
            $stmt = $conn->prepare("INSERT INTO Sales (SaleDate, SalePrice, PaymentMethod, CarID, CustomerID, StaffID) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sdsiii", $_POST['date'], $_POST['price'], $_POST['pay_method'], $_POST['car_id'], $_POST['cust_id'], $_POST['staff_id']);
            $stmt->execute();

            // 2. Update Car Status
            $upd = $conn->prepare("UPDATE Cars SET Status = 'Sold' WHERE CarID = ?");
            $upd->bind_param("i", $_POST['car_id']);
            $upd->execute();

            $conn->commit();
            $msg = "Success! Sale recorded and car marked as Sold.";
            $msg_type = "success";
        } catch (Exception $e) {
            $conn->rollback();
            $msg = "Transaction Failed: " . $e->getMessage();
            $msg_type = "error";
        }
    }

    // --- ADD SERVICE ---
    elseif ($action == 'add_service') {
        $stmt = $conn->prepare("INSERT INTO Services (CarID, StaffID, ServiceDate, ServiceType, ServiceCost, Notes) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissss", $_POST['car_id'], $_POST['staff_id'], $_POST['date'], $_POST['type'], $_POST['cost'], $_POST['notes']);

        if ($stmt->execute()) {
            $msg = "Service appointment booked!";
            $msg_type = "success";
        } else {
            $msg = "Error: " . $conn->error;
            $msg_type = "error";
        }
    }
}

// 3. GET CURRENT VIEW
$current_view = isset($_GET['view']) ? $_GET['view'] : 'cars';
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="./styles/entries.css">
    <title>Add New Entry</title>
</head>

<body>
    <?php include 'components/nav.php'; ?>
    <div class="container">
        <div class="card">
            <div class="content">
                <h1 style="margin-top:0;">Add New Data</h1>

                <!-- Navigation -->
                <div class="content-btns">
                    <a href="?view=cars" class="<?php echo ($current_view == 'cars') ? 'active' : ''; ?>">Add Car</a>
                    <a href="?view=customers" class="<?php echo ($current_view == 'customers') ? 'active' : ''; ?>">Add
                        Customer</a>
                    <a href="?view=staff" class="<?php echo ($current_view == 'staff') ? 'active' : ''; ?>">Add
                        Staff</a>
                    <a href="?view=sales" class="<?php echo ($current_view == 'sales') ? 'active' : ''; ?>">Record
                        Sale</a>
                    <a href="?view=services" class="<?php echo ($current_view == 'services') ? 'active' : ''; ?>">Book
                        Service</a>
                </div>
            </div>

            <!-- Feedback Message -->
            <?php if ($msg): ?>
                <div class="msg <?php echo $msg_type; ?>"><?php echo $msg; ?></div>
            <?php endif; ?>

            <!-- ================= FORMS ================= -->

            <!-- 1. CARS FORM -->
            <?php if ($current_view == 'cars'): ?>
                <form method="POST">
                    <input type="hidden" name="form_type" value="add_car">

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1"><label>Make</label><input type="text" name="make" required
                                placeholder="e.g. Ford"></div>
                        <div style="flex:1"><label>Model</label><input type="text" name="model" required
                                placeholder="e.g. Fiesta"></div>
                    </div>

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1"><label>Year</label><input type="number" name="year" required placeholder="2023">
                        </div>
                        <div style="flex:1"><label>Price (£)</label><input type="number" name="price" step="0.01" required>
                        </div>
                    </div>

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1"><label>Colour</label><input type="text" name="colour" required></div>
                        <div style="flex:1"><label>Mileage</label><input type="number" name="mileage" required></div>
                    </div>

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1"><label>Fuel</label>
                            <select name="fuel">
                                <option>Petrol</option>
                                <option>Diesel</option>
                                <option>Electric</option>
                                <option>Hybrid</option>
                            </select>
                        </div>
                        <div style="flex:1"><label>Transmission</label>
                            <select name="transmission">
                                <option>Manual</option>
                                <option>Automatic</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn">Add Vehicle</button>
                </form>

                <!-- 2. CUSTOMERS FORM -->
            <?php elseif ($current_view == 'customers'): ?>
                <form method="POST">
                    <input type="hidden" name="form_type" value="add_customer">

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1"><label>First Name</label><input type="text" name="fname" required></div>
                        <div style="flex:1"><label>Last Name</label><input type="text" name="lname" required></div>
                    </div>

                    <label>Email</label><input type="email" name="email" required>
                    <label>Phone</label><input type="text" name="phone" required>

                    <label>Address</label><input type="text" name="address" required>

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1"><label>City</label><input type="text" name="city" required></div>
                        <div style="flex:1"><label>Postcode</label><input type="text" name="postcode" required></div>
                    </div>

                    <button type="submit" class="btn">Register Customer</button>
                </form>

                <!-- 3. STAFF FORM -->
            <?php elseif ($current_view == 'staff'): ?>
                <form method="POST">
                    <input type="hidden" name="form_type" value="add_staff">

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1"><label>First Name</label><input type="text" name="fname" required></div>
                        <div style="flex:1"><label>Last Name</label><input type="text" name="lname" required></div>
                    </div>

                    <label>Job Title</label>
                    <select name="job">
                        <option>Salesperson</option>
                        <option>Mechanic</option>
                        <option>Manager</option>
                        <option>Receptionist</option>
                    </select>

                    <label>Email</label><input type="email" name="email" required>
                    <label>Phone</label><input type="text" name="phone" required>

                    <button type="submit" class="btn">Add Staff Member</button>
                </form>

                <!-- 4. SALES FORM (Transaction) -->
            <?php elseif ($current_view == 'sales'):
                // Fetch Dropdown Data
                $cars = $conn->query("SELECT CarID, Make, Model, Price FROM Cars WHERE Status='Available'");
                $custs = $conn->query("SELECT CustomerID, FirstName, LastName FROM Customers");
                $staff = $conn->query("SELECT StaffID, FirstName, LastName FROM Staff WHERE JobTitle='Salesperson'");
                ?>
                <form method="POST">
                    <input type="hidden" name="form_type" value="add_sale">

                    <label>Vehicle (Available Stock Only)</label>
                    <select name="car_id" required>
                        <option value="">-- Select Car --</option>
                        <?php while ($c = $cars->fetch_assoc())
                            echo "<option value='{$c['CarID']}'>{$c['Make']} {$c['Model']} (£{$c['Price']})</option>"; ?>
                    </select>

                    <label>Customer</label>
                    <select name="cust_id" required>
                        <option value="">-- Select Customer --</option>
                        <?php while ($c = $custs->fetch_assoc())
                            echo "<option value='{$c['CustomerID']}'>{$c['LastName']}, {$c['FirstName']}</option>"; ?>
                    </select>

                    <label>Salesperson</label>
                    <select name="staff_id" required>
                        <option value="">-- Select Salesperson --</option>
                        <?php while ($s = $staff->fetch_assoc())
                            echo "<option value='{$s['StaffID']}'>{$s['FirstName']} {$s['LastName']}</option>"; ?>
                    </select>

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1"><label>Sale Date</label><input type="date" name="date" required
                                value="<?php echo date('Y-m-d'); ?>"></div>
                        <div style="flex:1"><label>Final Price (£)</label><input type="number" name="price" step="0.01"
                                required></div>
                    </div>

                    <label>Payment Method</label>
                    <select name="pay_method">
                        <option>Finance</option>
                        <option>Card</option>
                        <option>Cash</option>
                        <option>Bank Transfer</option>
                    </select>

                    <button type="submit" class="btn">Complete Sale & Update Inventory</button>
                </form>

                <!-- 5. SERVICES FORM -->
            <?php elseif ($current_view == 'services'):
                // Fetch Dropdown Data
                $cars = $conn->query("SELECT CarID, Make, Model FROM Cars"); // Can service sold cars too
                $staff = $conn->query("SELECT StaffID, FirstName, LastName FROM Staff WHERE JobTitle='Mechanic'");
                ?>
                <form method="POST">
                    <input type="hidden" name="form_type" value="add_service">

                    <label>Vehicle</label>
                    <select name="car_id" required>
                        <option value="">-- Select Car --</option>
                        <?php while ($c = $cars->fetch_assoc())
                            echo "<option value='{$c['CarID']}'>{$c['Make']} {$c['Model']}</option>"; ?>
                    </select>

                    <label>Mechanic</label>
                    <select name="staff_id" required>
                        <option value="">-- Select Mechanic --</option>
                        <?php while ($s = $staff->fetch_assoc())
                            echo "<option value='{$s['StaffID']}'>{$s['FirstName']} {$s['LastName']}</option>"; ?>
                    </select>

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1"><label>Service Date</label><input type="date" name="date" required></div>
                        <div style="flex:1"><label>Cost (£)</label><input type="number" name="cost" step="0.01" required>
                        </div>
                    </div>

                    <label>Service Type</label>
                    <select name="type">
                        <option>MOT</option>
                        <option>Full Service</option>
                        <option>Oil Change</option>
                        <option>Tyre Change</option>
                        <option>Repair</option>
                    </select>

                    <label>Notes</label>
                    <textarea name="notes" rows="3" placeholder="Details about the work..."></textarea>

                    <button type="submit" class="btn">Book Service</button>
                </form>

            <?php endif; ?>

        </div>
    </div>

</body>

</html>