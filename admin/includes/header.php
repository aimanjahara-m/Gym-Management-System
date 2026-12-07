<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Gym Management System</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/bootstrap.min.css">
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        /*Header/Navbar */
        .navbar {
            background-color: #212529;
            height: 60px;
            display: flex;
            align-items: center;
        }

        .navbar .navbar-brand {
            font-size: 1.3rem;
            font-weight: bold;
            color: #ffffff;
            padding-left: 15px;
        }
        .navbar .nav-link {
            color: #f8f9fa;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .navbar .nav-link:hover {
            color: #ffc107;
        }

        /*Sidebar toggle button (mobile only) */
        .sidebar-toggle {
            font-size: 1.4rem;
            border: none;
            margin-left: 10px;
            cursor: pointer;
        }

        /*Sidebar*/
        .sidebar {
            position: fixed;
            top: 60px; /*Below the navbar*/
            left: 0;
            height: 100%;
            width: 220px;
            background-color: #f1f3f6;
            padding-top: 20px;
            border-right: 1px solid #dee2e6;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar ul {
            list-style: none; /*remove bullets*/
            padding-left: 0;
            margin: 0;
        }

        .sidebar .nav-link {
            font-size: 16px;
            font-weight: 500;
            color: #333;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover {
            background-color: #e9ecef;
            color: #007bff;
            border-left: 4px solid #007bff;
        }

        /*Main Content*/
        .main-content {
            margin-left: 250px;
            padding: 80px 20px 20px;
            transition: all 0.3s ease;
            
        }

        .main-content.expanded {
            margin-left: 0;
        }

        /*Responsive*/
        @media (max-width: 768px) {
            .sidebar {
    
                left: -220px;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                margin-left: 0;
        
            }
        }
        
        .footer {
            background: #2c3e50;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Header/Navbar -->
    <nav class="navbar navbar-dark fixed-top bg-dark flex-md-nowrap p-0 shadow">
        <!-- Toggle button for mobile -->
        <button class="btn btn-dark d-md-none sidebar-toggle" type="button">☰</button>

        <p class="navbar-brand col-sm-3 col-md-2 mr-0">Gym Admin</p>
        <ul class="navbar-nav px-3">
            <li class="nav-item text-nowrap">
                <a class="nav-link" href="<?php echo BASE_URL; ?>logout.php">Log out</a>
            </li>
        </ul>
    </nav>
        
        
    
    

