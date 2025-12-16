<?php 
session_start(); 
?>

<?php
// --- 1. INITIAL SETUP AND SECURITY CHECK ---
if (!isset($_SESSION['valid'])) {
    header('Location: login.php');
    exit();
}

// Initialize variables for displaying messages
$message_type = '';
$message_content = '';
$action_link = '';

// --- 2. EXECUTION LOGIC (Moved to the Top) ---
if (isset($_POST['Submit'])) {
    
    // including the database connection file
    include_once("connection.php");
    
    // Escape user inputs to prevent SQL injection
    $name = mysqli_real_escape_string($mysqli, $_POST['name']);
    $qty = mysqli_real_escape_string($mysqli, $_POST['qty']);
    $price = mysqli_real_escape_string($mysqli, $_POST['price']);
    $loginId = $_SESSION['id'];
        
    $errors = [];
    
    // checking empty fields
    if (empty($name) || empty($qty) || empty($price)) {
        
        if (empty($name)) {
            $errors[] = "Name field is empty.";
        }
        if (empty($qty)) {
            $errors[] = "Quantity field is empty.";
        }
        if (empty($price)) {
            $errors[] = "Price field is empty.";
        }
        
        // Setup ERROR message
        $message_type = 'error';
        $message_content = "<h2><i class=\"fas fa-times-circle\"></i> Submission Failed</h2><p>Please correct the following errors:</p><ul>";
        foreach ($errors as $error) {
            $message_content .= "<li><i class=\"fas fa-exclamation-triangle\"></i> $error</li>";
        }
        $message_content .= "</ul>";
        $action_link = "<a href='javascript:self.history.back();' class='btn-link btn-back'><i class=\"fas fa-chevron-left\"></i> Go Back</a>";

    } else { 
        // if all the fields are filled (not empty) 
            
        // insert data to database   
        $result = mysqli_query($mysqli, "INSERT INTO products(name, qty, price, login_id) VALUES('$name','$qty','$price', '$loginId')");
        
        // Setup SUCCESS message
        $message_type = 'success';
        $message_content = "<h2><i class=\"fas fa-check-circle\"></i> Success!</h2><p>Data added successfully to your inventory.</p>";
        $action_link = "<a href='view.php' class='btn-link'><i class=\"fas fa-list-ul\"></i> View Products</a>";
    }
} else {
    // Default message if page is accessed without POST data
    $message_type = 'error';
    $message_content = "<h2><i class=\"fas fa-exclamation-circle\"></i> Invalid Access</h2><p>Please use the Add New Data form to submit information.</p>";
    $action_link = "<a href='add.html' class='btn-link btn-back'><i class=\"fas fa-file-alt\"></i> Go to Add Form</a>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Data Process</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #007bff;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --background-light: #f4f7f9;
            --text-dark: #212529;
            --card-background: #ffffff;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        body {
            min-height: 100vh;
            background-color: var(--background-light);
            color: var(--text-dark);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            text-align: center;
        }
        .message-container {
            max-width: 500px;
            width: 100%;
            background: var(--card-background);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        /* Message Box Styling (Success and Error) */
        .message-box {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
            text-align: left;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .message-box h2 {
            font-size: 24px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        
        .message-box h2 i {
            margin-right: 10px;
        }

        .message-box ul {
            list-style: none;
            padding-left: 0;
            margin-top: 15px;
        }
        .message-box li {
             margin-bottom: 5px;
        }
        
        /* Action Links */
        .btn-link {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s;
            margin-top: 15px;
            margin-right: 10px;
        }
        .btn-link:hover {
            background: #0056b3;
        }
        .btn-back {
            background: #6c757d; /* Muted color for 'Go Back' */
        }
        .btn-back:hover {
            background: #5a6268;
        }
    </style>
</head>

<body>
<div class="message-container">
    <div class="message-box <?php echo $message_type; ?>">
        <?php echo $message_content; ?>
    </div>
    <?php echo $action_link; ?>
</div>
</body>
</html>