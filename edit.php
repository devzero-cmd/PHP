<?php 
session_start(); 
?>

<?php
// Check if the user is logged in. If not, redirect them to the login page.
if(!isset($_SESSION['valid'])) {
    header('Location: login.php');
    exit();
}
?>

<?php
// including the database connection file
include_once("connection.php");

$feedback = ''; // Initialize feedback variable for errors
$id = null; // Initialize $id safely

// --- 1. HANDLE FORM SUBMISSION (POST) ---
if(isset($_POST['update']))
{ 
    // Securely escape and assign variables from POST
    $id = mysqli_real_escape_string($mysqli, $_POST['id']);
    $name = mysqli_real_escape_string($mysqli, $_POST['name']);
    $qty = mysqli_real_escape_string($mysqli, $_POST['qty']);
    $price = mysqli_real_escape_string($mysqli, $_POST['price']);
    
    // checking empty fields
    if(empty($name) || empty($qty) || empty($price)) {
        // Collect errors into the feedback variable for unified display
        $feedback .= '<div class="alert alert-danger">';
        if(empty($name)) {
            $feedback .= "<i class=\"fas fa-exclamation-triangle\"></i> Name field is empty.<br/>";
        }
        if(empty($qty)) {
            $feedback .= "<i class=\"fas fa-exclamation-triangle\"></i> Quantity field is empty.<br/>";
        }
        if(empty($price)) {
            $feedback .= "<i class=\"fas fa-exclamation-triangle\"></i> Price field is empty.<br/>";
        } 
        $feedback .= '</div>';
    } else { 
        // updating the table
        // Note: Used single quotes for $id in WHERE clause since it's escaped
        $result = mysqli_query($mysqli, "UPDATE products SET name='$name', qty='$qty', price='$price' WHERE id='$id'");
        
        //redirectig to the display page.
        header("Location: view.php");
        exit();
    }
}

// --- 2. FETCH DATA FOR FORM (GET or POST Fail) ---

// Get ID from URL (GET) or failed POST request (if available)
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($mysqli, $_GET['id']);
} elseif (isset($_POST['id'])) {
    $id = mysqli_real_escape_string($mysqli, $_POST['id']);
}

if ($id) {
    // Select data associated with this particular id
    $result = mysqli_query($mysqli, "SELECT * FROM products WHERE id='$id' AND login_id=".$_SESSION['id']); // Ensure user owns the product

    // Fetch the data
    if (mysqli_num_rows($result) > 0) {
        $res = mysqli_fetch_array($result);
        
        // Re-use post values if validation failed ($feedback is set), otherwise use database values
        if (empty($feedback)) {
            $name = $res['name'];
            $qty = $res['qty'];
            $price = $res['price'];
        } 
        // If $feedback is not empty, $name, $qty, $price hold the POST values (from the POST block above)
        
    } else {
        // Redirect if ID is invalid or product doesn't belong to user
        header("Location: view.php");
        exit();
    }
} else {
    // Redirect if no ID is provided, preventing errors
    header("Location: view.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>  
    <title>Edit Product Data</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* CSS Variables */
        :root {
            --primary-color: #007bff; /* Vibrant Blue */
            --primary-hover: #0056b3;
            --update-color: #ffc107; /* Yellow/Warning for Update */
            --update-hover: #e0a800;
            --danger-color: #dc3545;
            --background-light: #f4f7f9;
            --text-dark: #212529;
            --card-background: #ffffff;
            --border-color: #e9ecef;
        }

        /* Base Styles */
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
        }

        /* Main Container/Card */
        .crud-container {
            max-width: 500px;
            width: 100%;
            background: var(--card-background);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        /* Title and Navigation */
        .header-content {
            margin-bottom: 25px;
        }

        h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--text-dark);
            border-bottom: 2px solid var(--update-color);
            padding-bottom: 5px;
            display: inline-flex;
            align-items: center;
        }
        
        h2 i {
            margin-right: 10px;
            color: var(--update-color);
        }

        .top-nav a {
            text-decoration: none;
            font-weight: 500;
            padding: 6px 10px;
            border-radius: 6px;
            transition: background-color 0.2s;
            margin-right: 10px;
            font-size: 14px;
        }

        .nav-link {
            color: var(--primary-color);
        }
        .nav-link:hover {
            background-color: rgba(0, 123, 255, 0.1);
        }
        
        .nav-logout {
            color: var(--danger-color);
        }
        .nav-logout:hover {
            background-color: rgba(220, 53, 69, 0.1);
        }

        /* Form Styling */
        .form-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .form-table tr {
            border-bottom: 1px solid var(--border-color);
        }

        .form-table tr:last-child {
            border-bottom: none;
        }
        
        .form-table td {
            padding: 15px 0;
            font-weight: 500;
        }

        .form-table td:first-child {
            width: 30%;
            color: var(--text-muted);
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus {
            border-color: var(--update-color);
            box-shadow: 0 0 0 3px rgba(255, 193, 7, 0.25);
            outline: none;
        }

        /* Submit Button */
        .btn-submit {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            background: var(--update-color);
            color: var(--text-dark); /* Dark text on light yellow button */
            border: none;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.3s ease;
            text-transform: uppercase;
        }

        .btn-submit:hover {
            background: var(--update-hover);
            transform: translateY(-1px);
        }
        
        /* Alert Styling */
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
        }
        .alert-danger i {
            margin-right: 8px;
        }
    </style>
</head>

<body>
<div class="crud-container">
    <div class="header-content">
        <h2><i class="fas fa-edit"></i> Edit Product Details</h2>
        
        <div class="top-nav">
            <a href="index.php" class="nav-link"><i class="fas fa-home"></i> Home</a> | 
            <a href="view.php" class="nav-link"><i class="fas fa-list-ul"></i> View Products</a> | 
            <a href="logout.php" class="nav-link nav-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <?php echo $feedback; ?>
    
    <form name="form1" method="post" action="edit.php">
        <table class="form-table">
            <tr> 
                <td>Name</td>
                <td><input type="text" name="name" value="<?php echo htmlspecialchars($name ?? '');?>" required></td>
            </tr>
            <tr> 
                <td>Quantity</td>
                <td><input type="text" name="qty" value="<?php echo htmlspecialchars($qty ?? '');?>" required></td>
            </tr>
            <tr> 
                <td>Price (Euro)</td>
                <td><input type="text" name="price" value="<?php echo htmlspecialchars($price ?? '');?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id ?? '');?>">
                    <input type="submit" name="update" value="Update Product" class="btn-submit">
                </td>
            </tr>
        </table>
    </form>
</div>
</body>
</html>