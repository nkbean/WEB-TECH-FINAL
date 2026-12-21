<?php
require_once "db.php";

function addRoom($room)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO rooms (hotel_id, room_name, room_type, price, guests, available, facilities, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssiiiss", $room["hotel_id"], $room["room_name"], $room["room_type"], $room["price"], $room["guests"], $room["available"], $room["facilities"], $room["description"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function getRooms($hotelId)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id, room_name, room_type, price, guests, available, facilities, description FROM rooms WHERE hotel_id = ? ORDER BY id");
    mysqli_stmt_bind_param($stmt, "s", $hotelId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $rooms = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rooms[] = $row;
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $rooms;
}
?>
