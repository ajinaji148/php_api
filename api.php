<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "crud_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => $conn->connect_error]));
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET': // Read all or by ID\
        
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $result = $conn->query("SELECT * FROM apis WHERE id=$id");
            echo json_encode($result->fetch_assoc());
        } else {
            $result = $conn->query("SELECT * FROM apis");
            $rows = [];
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
            echo json_encode($rows);
        }
        break;

    case 'POST': // Create
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data) {
            echo json_encode(["status" => "error", "message" => "Invalid JSON"]);
            break;
        }

        $name    = $conn->real_escape_string($data['name'] ?? '');
        $mobile  = $conn->real_escape_string($data['mobile'] ?? '');
        $address = $conn->real_escape_string($data['address'] ?? '');
        $email   = $conn->real_escape_string($data['email'] ?? '');

        if ($name && $mobile && $address && $email) {
            $sql = "INSERT INTO apis (name, mobile, address, email) 
                    VALUES ('$name', '$mobile', '$address', '$email')";
            if ($conn->query($sql)) {
                echo json_encode(["status" => "created", "id" => $conn->insert_id]);
            } else {
                echo json_encode(["status" => "error", "message" => $conn->error]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Missing fields"]);
        }
        break;

    case 'PUT': // Update
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data) {
            echo json_encode(["status" => "error", "message" => "Invalid JSON"]);
            break;
        }

        $id      = (int) ($data['id'] ?? 0);
        $name    = $conn->real_escape_string($data['name'] ?? '');
        $mobile  = $conn->real_escape_string($data['mobile'] ?? '');
        $address = $conn->real_escape_string($data['address'] ?? '');
        $email   = $conn->real_escape_string($data['email'] ?? '');

        if ($id > 0 && $name && $mobile && $address && $email) {
            $sql = "UPDATE apis 
                    SET name='$name', mobile='$mobile', address='$address', email='$email' 
                    WHERE id=$id";
            if ($conn->query($sql)) {
                echo json_encode(["status" => "updated"]);
            } else {
                echo json_encode(["status" => "error", "message" => $conn->error]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Missing fields or ID"]);
        }
        break;

    case 'DELETE': // Delete
        parse_str(file_get_contents("php://input"), $data);
        $id = (int) ($data['id'] ?? 0);

        if ($id > 0) {
            $sql = "DELETE FROM apis WHERE id=$id";
            if ($conn->query($sql)) {
                echo json_encode(["status" => "deleted"]);
            } else {
                echo json_encode(["status" => "error", "message" => $conn->error]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "ID missing"]);
        }
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Method not allowed"]);
        break;
}
?>
