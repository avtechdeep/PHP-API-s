<?php


header('Content-Type: application/json');  //for default in op json formate

$response = array(
    "error" =>true,
    "message" => "Error occurred!"
);

require_once('config-api.php');

require_once('db.php');

$action = $_GET['action'];

//Safe from SQL Injections
function sanitize($data){
    global $mysqli;
    return $mysqli->real_escape_string($data);  
}


//User Created
if($action == "create-user")
{
    // $name = $_POST['name'];
    // $email = $_POST['email'];
    // $password = $_POST['password'];

    //check sanitize working or not?
    // $name = $_POST['name'];
    // echo $name;
    // die();

    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = sanitize($_POST['password']);

    $query = "INSERT INTO users(name, email, password) VALUES('$name', '$email', '$password')";

    // echo $query;  Check without use of sanitize on name and pass with name by postman deep' check
    // die();

    $result = $mysqli->query($query);

        $response = array(
            "error" =>true,
            "message" => "User Created Successfully!"
        );
    

    if($result)
    {
        $response['error'] = false;
        $response['message'] = "User Created Successfully!";      
    }

    echo json_encode($response);

    die();
}
 //user login by api email & password 
else if($action == "login-user"){  
    // $email = $_POST['email'];
    // $password = $_POST['password'];
    $email = sanitize($_POST['email']);
    $password = sanitize($_POST['password']);

    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = $mysqli->query($query);

    if($result->num_rows > 0)
    {
        $userRow = $result->fetch_assoc();

        $response['error'] = false;
        $response['message'] = "User Logged In Successfully!";
        $response['data'] = $userRow;

        
    } else{
        header('HTTP/1.1 401 Not Found');
        $response['error'] = true;
        $response['message'] = "Invalid Email or Password!";
    }

    echo json_encode($response);
}
//Get User Details data from database by using api-key
else if($action == "get-user-details")
{
    //$user_id = $_POST['id']; before 
    $user_id = $_GET['id'];

    $query = "SELECT * FROM users WHERE id = $user_id";
    $result = $mysqli->query($query);

    if($result->num_rows > 0)
    {
        $userRow = $result->fetch_assoc();

        $response['error'] = false;
        $response['message'] = "User Found";
        $response['data'] = $userRow;
}else{
    header('HTTP/1.1 401 Not Found');
    $response['error'] = true;
    $response['message'] = "User Not Found!";
}

echo json_encode($response);

}
//Get Products data from database by using api-key
else if($action == 'get-products'){
    $query = "SELECT * FROM products";
    $result = $mysqli->query($query);

    if($result->num_rows > 0)
    {
        $response['error'] = false;
        $response['message'] = $result->num_rows . "Products Found";

        while($row = $result->fetch_assoc()){
            $products[] = $row;
        }
        $response['data'] = $products;
}else{
    header('HTTP/1.1 401 Not Found');
    $response['error'] = true;
    $response['message'] = "Products Not Found!";
}
echo json_encode($response);
}

exit();



?>