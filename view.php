<?php 
session_start(); 
?>

<?php
// Check if the user is logged in. If not, redirect them to the login page.
if(!isset($_SESSION['valid'])) {
    header('Location: login.php');
    exit(); // Always use exit after header redirect
}
?>

<?php
//including the database connection file
include_once("connection.php");

//fetching data in descending order (lastest entry first)
$result = mysqli_query($mysqli, "SELECT * FROM products WHERE login_id=".$_SESSION['id']." ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Product Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* CSS Variables */
        :root {
            --primary-color: #007bff; /* Vibrant Blue */
            --primary-hover: #0056b3;
            --danger-color: #dc3545; 
            --danger-hover: #bd2130;
            --success-color: #28a745;
            --background-light: #f4f7f9;
            --text-dark: #212529;
            --text-muted: #6c757d;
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
            padding: 40px 20px;
        }

        /* Container for Centering and Shadow */
        .crud-container {
            max-width: 1200px;
            margin: 0 auto;
            background: var(--card-background);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        /* Header, Title, and Top Links */
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 15px;
        }
        
        .header-content h2 {
            font-size: 30px;
            font-weight: 700;
            color: var(--text-dark);
            display: flex;
            align-items: center;
        }
        
        .header-content h2 i {
            margin-right: 10px;
            color: var(--primary-color);
        }

        /* Nav Links Group */
        .top-nav a {
            text-decoration: none;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 6px;
            transition: background-color 0.2s;
            margin-left: 10px;
            font-size: 15px;
        }

        .nav-home {
            color: var(--primary-color);
        }
        .nav-home:hover {
            background-color: rgba(0, 123, 255, 0.1);
        }
        
        .nav-add {
            background-color: var(--success-color);
            color: white;
        }
        .nav-add:hover {
            background-color: #1e7e34;
        }

        .nav-logout {
            color: var(--danger-color);
            border: 1px solid var(--danger-color);
        }
        .nav-logout:hover {
            background-color: var(--danger-color);
            color: white;
        }

        /* Table Styling */
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 8px;
            overflow: hidden; 
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .data-table th, .data-table td {
            padding: 15px;
            text-align: left;
            font-size: 15px;
        }

        .data-table th {
            background-color: var(--primary-color);
            color: #ffffff;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Matching the original bgcolor='#CCCCCC' for the header row */
        .data-table thead tr { 
            background-color: var(--primary-color); 
        }

        .data-table tr:nth-child(even) {
            background-color: #f8f8f8;
        }

        .data-table tr:hover {
            background-color: #eef2f5;
            transition: background-color 0.2s;
        }
        
        /* Action Links */
        .action-links a {
            text-decoration: none;
            font-weight: 500;
            margin-right: 15px;
            transition: color 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .action-edit {
            color: var(--primary-color);
        }
        .action-edit:hover {
            color: var(--primary-hover);
        }

        .action-delete {
            color: var(--danger-color);
        }
        .action-delete:hover {
            color: var(--danger-hover);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .crud-container {
                padding: 20px;
            }
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }
            .top-nav {
                display: flex;
                flex-wrap: wrap;
                margin-top: 15px;
            }
            .top-nav a {
                margin-left: 0;
                margin-right: 10px;
                margin-bottom: 10px;
            }
            .data-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
            .data-table th, .data-table td {
                min-width: 100px;
            }
        }
    </style>
</head>

<body>
<div class="crud-container">
    <div class="header-content">
        <h2><i class="fas fa-cubes"></i> Book Inventory</h2>
        
        <div class="top-nav">
            <a href="index.php" class="nav-home">
                <i class="fas fa-home"></i> Home
            </a>
            <a href="add.html" class="nav-add">
                <i class="fas fa-plus"></i> Add New Data
            </a>
            <a href="logout.php" class="nav-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
    
    <table class='data-table'>
        <thead>
            <tr>
                <th>Name</th>
                <th>Quantity</th>
                <th>Book Price</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // *** ORIGINAL PHP LOOP START PRESERVED ***
            while($res = mysqli_fetch_array($result)) { 
                echo "<tr>";
                echo "<td>".$res['name']."</td>";
                echo "<td>".$res['qty']."</td>";
                echo "<td>".$res['price']."</td>"; 
                
                // *** ACTION LINKS: THIS LINE WAS THE LIKELY CULPRIT. It has been cleaned. ***
                echo "<td class='action-links'>
                        <a href=\"edit.php?id=$res[id]\" class='action-edit'><i class=\"fas fa-edit\"></i> Edit</a> | 
                        <a href=\"delete.php?id=$res[id]\" class='action-delete' onClick=\"return confirm('Are you sure you want to delete?')\"><i class=\"fas fa-trash-alt\"></i> Delete</a>
                      </td>"; 
                echo "</tr>";
            }
            // *** ORIGINAL PHP LOOP END PRESERVED ***
            ?>
        </tbody>
    </table> 
</div> 
</body>
</html>