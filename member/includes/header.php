<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Member Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            color: #212529;
        }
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
        .sidebar {
            position: fixed;
            top: 60px; /* Below navbar */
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
            list-style: none;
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
        .sidebar .nav-link.active {
            background-color: #007bff;
            color: #fff !important;
            border-left: 4px solid #0056b3;
        }
        .sidebar .nav-link span {
            margin-right: 10px;
            color: #6c757d;
        }
        .main-content {
            margin-left: 220px;
            padding: 80px 20px 20px;
            transition: all 0.3s ease;
        }
        .main-content.expanded {
            margin-left: 0;
        }

        /*Cards*/
        .card {
            border-radius: 0.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.1);
        }
        .card-header {
            font-weight: 600;
            background-color: #007bff;
            color: #fff;
            border-bottom: none;
            border-radius: 0.5rem 0.5rem 0 0;
        }
        /*Buttons*/
        .btn-primary {
            background-color: #007bff;
            border-color: #0056b3;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
        /*Tables*/
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f1f3f6;
        }
        .table thead th {
            background-color: #007bff;
            color: #fff;
            border-bottom: none;
        }
        /*Forms */
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        /*Alerts*/
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        /*Sidebar Toggle*/
        .sidebar-toggle {
            font-size: 1.4rem;
            border: none;
            margin-left: 10px;
            cursor: pointer;
        }
        /* Responsive*/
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
    </style>
</head>
<body>
    <nav class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
        <!-- Sidebar toggle button -->
         <button class="navbar-toggler d-md-none collapsed ml-2" type="button" data-toggle="collapse" data-target="#sidebarMenu"
        aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span></button>
        <!-- Centered Title -->
        <span class="navbar-brand mx-auto font-weight-bold">Member Panel</span>
        <!-- Logout on right -->
        <ul class="navbar-nav px-3">
            <li class="nav-item text-nowrap">
                <a class="nav-link" href="<?php echo BASE_URL; ?>logout.php">Log out</a>
            </li>
        </ul>
    </nav>




    
