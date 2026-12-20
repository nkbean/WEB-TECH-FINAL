<?php
require_once "../model/db.php";

$conn = connectDB();

$hotelId = $_GET["id"] ?? "";

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

$roomName = $roomType = $price = $guests = $available = $description = "";
$facilities = [];
$roomNameErr = $roomTypeErr = $priceErr = $guestsErr = $availableErr = $facilityErr = $descriptionErr = "";

$hotelNameErr = $hotelEmailErr = $hotelPhoneErr = $hotelAddressErr = "";

$message = "";
if (isset($_GET["msg"]) && $_GET["msg"] === "room") {
    $message = "Room added successfully!";
} elseif (isset($_GET["msg"]) && $_GET["msg"] === "profile") {
    $message = "Hotel profile saved successfully!";
}

$stmt = mysqli_prepare($conn, "SELECT hotel_name, email, phone, address FROM hotels WHERE hotel_id = ?");
mysqli_stmt_bind_param($stmt, "s", $hotelId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$hotel = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$hotel) {
    header("Location: login.php");
    exit();
}

$hotelName = $hotel["hotel_name"];
$hotelEmail = $hotel["email"];
$hotelPhone = $hotel["phone"];
$hotelAddress = $hotel["address"];
$topbarName = $hotel["hotel_name"];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_room"])) {

    $roomName = test_input($_POST["roomName"] ?? "");
    $roomType = test_input($_POST["roomType"] ?? "");
    $price = test_input($_POST["price"] ?? "");
    $guests = test_input($_POST["guests"] ?? "");
    $available = test_input($_POST["available"] ?? "");
    $description = test_input($_POST["description"] ?? "");
    $facilities = $_POST["facility"] ?? [];

    if ($roomName === "") {
        $roomNameErr = "Room name is required.";
    } elseif (!preg_match("/^[A-Za-z ]+$/", $roomName)) {
        $roomNameErr = "Only letters and spaces are allowed.";
    }

    if ($roomType === "") {
        $roomTypeErr = "Please select a room type.";
    } elseif ($roomType !== "Standard" && $roomType !== "Deluxe" && $roomType !== "Suite") {
        $roomTypeErr = "Invalid room type.";
    }

    if ($price === "") {
        $priceErr = "Price is required.";
    } elseif (!preg_match("/^[0-9]+$/", $price)) {
        $priceErr = "Price must be a number.";
    } elseif ($price < 500 || $price > 50000) {
        $priceErr = "Price must be between 500 and 50000.";
    }

    if ($guests === "") {
        $guestsErr = "Max guests is required.";
    } elseif (!preg_match("/^[1-6]$/", $guests)) {
        $guestsErr = "Guests must be a number from 1 to 6.";
    }

    if ($available === "") {
        $availableErr = "Available rooms is required.";
    } elseif (!preg_match("/^[0-9]+$/", $available)) {
        $availableErr = "Available rooms must be a number.";
    }

    if (count($facilities) === 0) {
        $facilityErr = "Select at least one facility.";
    }

    if ($description === "") {
        $descriptionErr = "Description is required.";
    } elseif (strlen($description) < 10) {
        $descriptionErr = "Description must be at least 10 characters.";
    }

    if ($roomNameErr === "" && $roomTypeErr === "" && $priceErr === "" && $guestsErr === ""
        && $availableErr === "" && $facilityErr === "" && $descriptionErr === "") {

        $facilityText = implode(", ", $facilities);
        $priceNumber = (int) $price;
        $guestsNumber = (int) $guests;
        $availableNumber = (int) $available;

        $stmt = mysqli_prepare($conn, "INSERT INTO rooms (hotel_id, room_name, room_type, price, guests, available, facilities, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssiiiss", $hotelId, $roomName, $roomType, $priceNumber, $guestsNumber, $availableNumber, $facilityText, $description);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: hotel-dashboard.php?id=" . urlencode($hotelId) . "&msg=room#rooms");
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save_profile"])) {

    $hotelName = test_input($_POST["hotelName"] ?? "");
    $hotelEmail = test_input($_POST["hotelEmail"] ?? "");
    $hotelPhone = test_input($_POST["hotelPhone"] ?? "");
    $hotelAddress = test_input($_POST["hotelAddress"] ?? "");

    if ($hotelName === "") {
        $hotelNameErr = "Hotel name is required.";
    } elseif (strlen($hotelName) < 3) {
        $hotelNameErr = "Hotel name must be at least 3 characters.";
    }

    if ($hotelEmail === "") {
        $hotelEmailErr = "Email is required.";
    } elseif (!filter_var($hotelEmail, FILTER_VALIDATE_EMAIL)) {
        $hotelEmailErr = "Invalid email address.";
    }

    if ($hotelPhone === "") {
        $hotelPhoneErr = "Phone number is required.";
    } elseif (!preg_match("/^01[0-9]{9}$/", $hotelPhone)) {
        $hotelPhoneErr = "Phone must be 11 digits and start with 01.";
    }

    if ($hotelAddress === "") {
        $hotelAddressErr = "Address is required.";
    } elseif (strlen($hotelAddress) < 10) {
        $hotelAddressErr = "Address must be at least 10 characters.";
    }

    if ($hotelNameErr === "" && $hotelEmailErr === "" && $hotelPhoneErr === "" && $hotelAddressErr === "") {

        $stmt = mysqli_prepare($conn, "UPDATE hotels SET hotel_name = ?, email = ?, phone = ?, address = ? WHERE hotel_id = ?");
        mysqli_stmt_bind_param($stmt, "sssss", $hotelName, $hotelEmail, $hotelPhone, $hotelAddress, $hotelId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: hotel-dashboard.php?id=" . urlencode($hotelId) . "&msg=profile#profile");
        exit();
    }
}

$stmt = mysqli_prepare($conn, "SELECT room_name, room_type, price, guests, available, facilities FROM rooms WHERE hotel_id = ? ORDER BY id");
mysqli_stmt_bind_param($stmt, "s", $hotelId);
mysqli_stmt_execute($stmt);
$rooms = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);

$totalRooms = 0;
$roomTypes = 0;
$roomRows = [];
while ($row = mysqli_fetch_assoc($rooms)) {
    $roomRows[] = $row;
    $totalRooms = $totalRooms + $row["available"];
    $roomTypes++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel Dashboard - Bhromon Sathi</title>
  <link rel="stylesheet" href="hotel-dashboard.css">
</head>
<body>

  <header class="topbar">
    <h1 class="logo">Bhromon Sathi</h1>
    <div class="topbar-right">
      <span><?php echo htmlspecialchars($topbarName); ?> (<?php echo htmlspecialchars($hotelId); ?>)</span>
      <a href="login.php" class="logout">Log out</a>
    </div>
  </header>

  <div class="main">

    <nav class="sidebar">
      <a href="#overview">Overview</a>
      <a href="#bookings">Bookings</a>
      <a href="#rooms">My Rooms</a>
      <a href="#addRoom">Add Room</a>
      <a href="#profile">Hotel Profile</a>
    </nav>

    <div class="content">

      <?php if ($message !== ""): ?>
        <p class="success-msg"><?php echo $message; ?></p>
      <?php endif; ?>

      <section id="overview">
        <h2>Welcome, <?php echo htmlspecialchars($topbarName); ?></h2>
        <div class="cards">
          <div class="card">
            <p>Total Rooms</p>
            <h3><?php echo $totalRooms; ?></h3>
          </div>
          <div class="card">
            <p>Room Types</p>
            <h3><?php echo $roomTypes; ?></h3>
          </div>
          <div class="card">
            <p>Pending</p>
            <h3>3</h3>
          </div>
          <div class="card">
            <p>This Month Income</p>
            <h3>৳ 54,600</h3>
          </div>
        </div>
      </section>

      <section id="bookings">
        <h2>Recent Bookings</h2>
        <table>
          <tr>
            <th>Guest</th>
            <th>Room</th>
            <th>Check-in</th>
            <th>Nights</th>
            <th>Status</th>
          </tr>
          <tr>
            <td>Shahriar Amin</td>
            <td>Deluxe Sea View</td>
            <td>12 Dec 2026</td>
            <td>2</td>
            <td><span class="status pending">Pending</span></td>
          </tr>
          <tr>
            <td>Jannatul Naim</td>
            <td>Family Suite</td>
            <td>15 Dec 2026</td>
            <td>3</td>
            <td><span class="status confirmed">Confirmed</span></td>
          </tr>
          <tr>
            <td>Tahsinur Rahman</td>
            <td>Standard Double</td>
            <td>18 Dec 2026</td>
            <td>1</td>
            <td><span class="status pending">Pending</span></td>
          </tr>
          <tr>
            <td>Nashib Khan</td>
            <td>Deluxe Sea View</td>
            <td>20 Dec 2026</td>
            <td>2</td>
            <td><span class="status confirmed">Confirmed</span></td>
          </tr>
        </table>
      </section>

      <section id="rooms">
        <h2>My Rooms</h2>
        <table id="roomTable">
          <tr>
            <th>Room Name</th>
            <th>Type</th>
            <th>Price / Night</th>
            <th>Guests</th>
            <th>Available</th>
            <th>Facilities</th>
          </tr>
          <?php foreach ($roomRows as $room): ?>
          <tr>
            <td><?php echo htmlspecialchars($room["room_name"]); ?></td>
            <td><?php echo htmlspecialchars($room["room_type"]); ?></td>
            <td>৳ <?php echo number_format($room["price"]); ?></td>
            <td><?php echo $room["guests"]; ?></td>
            <td><?php echo $room["available"]; ?></td>
            <td><?php echo htmlspecialchars($room["facilities"]); ?></td>
          </tr>
          <?php endforeach; ?>
        </table>
      </section>

      <section id="addRoom">
        <h2>Add New Room</h2>
        <form id="roomForm" class="box" method="post" action="hotel-dashboard.php?id=<?php echo urlencode($hotelId); ?>#addRoom" novalidate>

          <div class="form-group">
            <label for="roomName">Room Name</label>
            <input type="text" id="roomName" name="roomName" placeholder="e.g. Deluxe Hill View" value="<?php echo htmlspecialchars($roomName); ?>">
            <span class="error" id="roomNameError"><?php echo $roomNameErr; ?></span>
          </div>

          <div class="form-group">
            <label for="roomType">Room Type</label>
            <select id="roomType" name="roomType">
              <option value="">-- Select Type --</option>
              <option value="Standard" <?php if ($roomType == "Standard") echo "selected"; ?>>Standard</option>
              <option value="Deluxe" <?php if ($roomType == "Deluxe") echo "selected"; ?>>Deluxe</option>
              <option value="Suite" <?php if ($roomType == "Suite") echo "selected"; ?>>Suite</option>
            </select>
            <span class="error" id="roomTypeError"><?php echo $roomTypeErr; ?></span>
          </div>

          <div class="form-group">
            <label for="price">Price per Night (Taka)</label>
            <input type="text" id="price" name="price" placeholder="e.g. 5000" value="<?php echo htmlspecialchars($price); ?>">
            <span class="error" id="priceError"><?php echo $priceErr; ?></span>
          </div>

          <div class="form-group">
            <label for="guests">Max Guests</label>
            <input type="text" id="guests" name="guests" placeholder="1 to 6" value="<?php echo htmlspecialchars($guests); ?>">
            <span class="error" id="guestsError"><?php echo $guestsErr; ?></span>
          </div>

          <div class="form-group">
            <label for="available">Available Rooms</label>
            <input type="text" id="available" name="available" placeholder="e.g. 10" value="<?php echo htmlspecialchars($available); ?>">
            <span class="error" id="availableError"><?php echo $availableErr; ?></span>
          </div>

          <div class="form-group">
            <label>Facilities</label>
            <div class="options">
              <label><input type="checkbox" name="facility[]" value="AC" <?php if (in_array("AC", $facilities)) echo "checked"; ?>> AC</label>
              <label><input type="checkbox" name="facility[]" value="WiFi" <?php if (in_array("WiFi", $facilities)) echo "checked"; ?>> WiFi</label>
              <label><input type="checkbox" name="facility[]" value="Breakfast" <?php if (in_array("Breakfast", $facilities)) echo "checked"; ?>> Breakfast</label>
              <label><input type="checkbox" name="facility[]" value="Sea View" <?php if (in_array("Sea View", $facilities)) echo "checked"; ?>> Sea View</label>
            </div>
            <span class="error" id="facilityError"><?php echo $facilityErr; ?></span>
          </div>

          <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3" placeholder="Write about the room"><?php echo htmlspecialchars($description); ?></textarea>
            <span class="error" id="descriptionError"><?php echo $descriptionErr; ?></span>
          </div>

          <button type="submit" name="add_room">Add Room</button>
        </form>
      </section>

      <section id="profile">
        <h2>Hotel Profile</h2>
        <form id="profileForm" class="box" method="post" action="hotel-dashboard.php?id=<?php echo urlencode($hotelId); ?>#profile" novalidate>

          <div class="form-group">
            <label for="hotelName">Hotel Name</label>
            <input type="text" id="hotelName" name="hotelName" value="<?php echo htmlspecialchars($hotelName); ?>">
            <span class="error" id="hotelNameError"><?php echo $hotelNameErr; ?></span>
          </div>

          <div class="form-group">
            <label for="hotelEmail">Hotel Email</label>
            <input type="text" id="hotelEmail" name="hotelEmail" value="<?php echo htmlspecialchars($hotelEmail); ?>">
            <span class="error" id="hotelEmailError"><?php echo $hotelEmailErr; ?></span>
          </div>

          <div class="form-group">
            <label for="hotelPhone">Phone Number</label>
            <input type="text" id="hotelPhone" name="hotelPhone" value="<?php echo htmlspecialchars($hotelPhone); ?>">
            <span class="error" id="hotelPhoneError"><?php echo $hotelPhoneErr; ?></span>
          </div>

          <div class="form-group">
            <label for="hotelAddress">Address</label>
            <textarea id="hotelAddress" name="hotelAddress" rows="3"><?php echo htmlspecialchars($hotelAddress); ?></textarea>
            <span class="error" id="hotelAddressError"><?php echo $hotelAddressErr; ?></span>
          </div>

          <button type="submit" name="save_profile">Save Profile</button>
        </form>
      </section>

    </div>
  </div>

  <script src="hotel-dashboard.js"></script>
</body>
</html>
