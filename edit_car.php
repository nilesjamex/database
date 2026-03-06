<?php
$conn = new mysqli("localhost", "root", "", "drivesmartmotorsltd");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";
$msg_type = "";
$car = null;

// 1. GET CAR DETAILS
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM Cars WHERE CarID = $id");
    if ($result->num_rows > 0) {
        $car = $result->fetch_assoc();
    } else {
        die("Car not found.");
    }
} else {
    die("No Car ID provided.");
}

// 2. HANDLE UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("UPDATE Cars SET Make=?, Model=?, Year=?, Colour=?, Mileage=?, FuelType=?, Transmission=?, Price=? WHERE CarID=?");
    $stmt->bind_param("ssisisssd", $_POST['make'], $_POST['model'], $_POST['year'], $_POST['colour'], $_POST['mileage'], $_POST['fuel'], $_POST['transmission'], $_POST['price'], $id);

    if ($stmt->execute()) {
        $msg = "Car details updated successfully!";
        $msg_type = "success";
        // Refresh data
        $result = $conn->query("SELECT * FROM Cars WHERE CarID = $id");
        $car = $result->fetch_assoc();
    } else {
        $msg = "Error updating record: " . $conn->error;
        $msg_type = "error";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="./styles/entries.css">
    <link rel="stylesheet" href="./styles/edit.css">
    <title>Edit Car</title>
</head>

<body>
    <?php include 'components/nav.php'; ?>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1 style="margin-top:0;">Edit Car Details</h1>

                <div style="margin-bottom: 20px;">
                    <a href="view_tables.php?view=cars" style="text-decoration:none;">&larr; Back to Cars</a>
                </div>
            </div>

            <div class="content">

                <?php if ($msg): ?>
                    <div class="msg <?php echo $msg_type; ?>"><?php echo $msg; ?></div>
                <?php endif; ?>

                <?php if ($car): ?>
                    <form method="POST">
                        <div style="display:flex; gap:10px;">
                            <div style="flex:1"><label>Make</label><input type="text" name="make" required
                                    value="<?php echo htmlspecialchars($car['Make']); ?>"></div>
                            <div style="flex:1"><label>Model</label><input type="text" name="model" required
                                    value="<?php echo htmlspecialchars($car['Model']); ?>"></div>
                        </div>

                        <div style="display:flex; gap:10px;">
                            <div style="flex:1"><label>Year</label><input type="number" name="year" required
                                    value="<?php echo htmlspecialchars($car['Year']); ?>"></div>
                            <div style="flex:1"><label>Price (£)</label><input type="number" name="price" step="0.01"
                                    required value="<?php echo htmlspecialchars($car['Price']); ?>"></div>
                        </div>

                        <div style="display:flex; gap:10px;">
                            <div style="flex:1"><label>Colour</label><input type="text" name="colour" required
                                    value="<?php echo htmlspecialchars($car['Colour']); ?>"></div>
                            <div style="flex:1"><label>Mileage</label><input type="number" name="mileage" required
                                    value="<?php echo htmlspecialchars($car['Mileage']); ?>"></div>
                        </div>

                        <div style="display:flex; gap:10px;">
                            <div style="flex:1"><label>Fuel</label>
                                <select name="fuel">
                                    <option <?php if ($car['FuelType'] == 'Petrol')
                                        echo 'selected'; ?>>Petrol</option>
                                    <option <?php if ($car['FuelType'] == 'Diesel')
                                        echo 'selected'; ?>>Diesel</option>
                                    <option <?php if ($car['FuelType'] == 'Electric')
                                        echo 'selected'; ?>>Electric</option>
                                    <option <?php if ($car['FuelType'] == 'Hybrid')
                                        echo 'selected'; ?>>Hybrid</option>
                                </select>
                            </div>
                            <div style="flex:1"><label>Transmission</label>
                                <select name="transmission">
                                    <option <?php if ($car['Transmission'] == 'Manual')
                                        echo 'selected'; ?>>Manual</option>
                                    <option <?php if ($car['Transmission'] == 'Automatic')
                                        echo 'selected'; ?>>Automatic
                                    </option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn">Update Car</button>
                    </form>
                <?php endif; ?>

            </div>
        </div>
    </div>
</body>

</html>