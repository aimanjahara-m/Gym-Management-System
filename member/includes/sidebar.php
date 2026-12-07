<div class="container-fluid">
    <div class="row">
        <?php
        // Highlight active page
        $current_page = basename($_SERVER['PHP_SELF']); //returns the full path of the currently executing script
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
                        <a class="nav-link <?php if ($current_page === 'profile.php') echo 'active'; ?>" href="profile.php">
                            My Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if ($current_page === 'book_class.php') echo 'active'; ?>" href="book_class.php">
                            Book Class
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if ($current_page === 'notifications.php') echo 'active'; ?>" href="notifications.php">
                            Notifications
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
