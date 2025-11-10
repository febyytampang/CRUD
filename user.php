<?php
header("Content-Type: application/json");
include 'db.php'; // pastikan db.php ada di folder yang sama

$method = $_SERVER['REQUEST_METHOD'];

// Baca input JSON
$input = json_decode(file_get_contents("php://input"), true);

switch ($method) {

    case 'GET':
        if(isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $sql = "SELECT id, username, email FROM userr WHERE id = $id";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                echo json_encode($result->fetch_assoc());
            } else {
                echo json_encode(["message" => "User not found"]);
            }
        } else {
            $sql = "SELECT id, username, email FROM userr";
            $result = $conn->query($sql);
            $users = [];
            while($row = $result->fetch_assoc()){
                $users[] = $row;
            }
            echo json_encode($users);
        }
        break;

    case 'POST':
        // Validasi field
        if (!isset($input['username'], $input['email'], $input['password'])) {
            echo json_encode(["message" => "Missing required fields"]);
            exit;
        }

        $username = $conn->real_escape_string($input['username']);
        $email = $conn->real_escape_string($input['email']);
        $password = password_hash($input['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO userr (username, email, password) VALUES ('$username', '$email', '$password')";
        if($conn->query($sql) === TRUE){
            echo json_encode(["message" => "User created", "id" => $conn->insert_id]);
        } else {
            echo json_encode(["message" => "Error: " . $conn->error]);
        }
        break;

    case 'PUT':
        if (!isset($input['id'], $input['username'], $input['email'], $input['password'])) {
            echo json_encode(["message" => "Missing required fields"]);
            exit;
        }

        $id = intval($input['id']);
        $username = $conn->real_escape_string($input['username']);
        $email = $conn->real_escape_string($input['email']);
        $password = password_hash($input['password'], PASSWORD_DEFAULT);

        $sql = "UPDATE userr SET username='$username', email='$email', password='$password' WHERE id=$id";
        if($conn->query($sql) === TRUE){
            echo json_encode(["message" => "User updated"]);
        } else {
            echo json_encode(["message" => "Error: " . $conn->error]);
        }
        break;

    case 'DELETE':
        if (!isset($input['id'])) {
            echo json_encode(["message" => "Missing required field: id"]);
            exit;
        }

        $id = intval($input['id']);
        $sql = "DELETE FROM userr WHERE id=$id";
        if($conn->query($sql) === TRUE){
            echo json_encode(["message" => "User deleted"]);
        } else {
            echo json_encode(["message" => "Error: " . $conn->error]);
        }
        break;

    default:
        echo json_encode(["message" => "Method not allowed"]);
        break;
}

$conn->close();
?>
