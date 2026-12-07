<?php
// Highlight active page
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="sidebar-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php if ($current_page === 'dashboard.php') echo 'active'; ?>" href="dashboard.php">
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php if ($current_page === 'my_classes.php') echo 'active'; ?>" href="my_classes.php">
                    My Timetable
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php if ($current_page === 'my_members.php') echo 'active'; ?>" href="my_members.php">
                    My Members
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php if ($current_page === 'message_members.php') echo 'active'; ?>" href="message_members.php">
                    Message Members
                </a>
            </li>
        </ul>
    </div>
</nav>
