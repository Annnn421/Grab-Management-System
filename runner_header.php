<?php
// Remove the PHP session count since we're using localStorage
$unreadNotificationCount = 1;
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        .header {
            background-color: #4CAF50;
            padding: 15px;
            color: white;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .notification-indicator {
            background-color: #ff4444;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 5px;
        }

        .active {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
    </style>
</head>
<body>
    <header>
        <div class="title">STZZ</div>
        <nav>
            <ul>
                <li><a href="runner_home.php" class="nav-item" id="homeNav">Home</a></li>
                <li>
                    <a href="#" class="nav-item" id="userNav">User ▼</a>
                    <ul class="dropdown">
                        <li><a href="runner_list.php" class="dropdown-item">Runner List</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="nav-item" id="orderNav">Order ▼</a>
                    <ul class="dropdown">
                        <li><a href="view_orders.php" class="dropdown-item">View Order</a></li>
                        <li><a href="view_assignment.php" class="dropdown-item">View Assignment</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="nav-item" id="deliveryNav">Delivery ▼</a>
                    <ul class="dropdown">
                        <li><a href="runner_dashboard.php" class="dropdown-item">Dashboard</a></li>
                    </ul>
                </li>
                <li>
                    <a href="runner_notification.php" class="nav-item" id="notificationNav">
                        Notifications
                        <span class="notification-indicator" id="notificationCount" style="display: none;"></span>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="logout-container">
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </header>

    <script>
        // Function to update notification count
        function updateNotificationCount(count) {
            const notificationCountElements = document.querySelectorAll('.notification-indicator');
            localStorage.setItem('unreadNotifications', count);
            
            notificationCountElements.forEach(element => {
                if (count > 0) {
                    element.textContent = count;
                    element.style.display = 'inline';
                } else {
                    element.style.display = 'none';
                }
            });
        }

        // Initialize notification count from localStorage or set default
        const storedCount = localStorage.getItem('unreadNotifications');
        updateNotificationCount(storedCount !== null ? parseInt(storedCount) : 1);

        // Make the function available globally
        window.updateNotificationCount = updateNotificationCount;

        // Simple script to highlight active nav and dropdown items
        const currentPath = window.location.pathname.split('/').pop();
        const navMap = {
            'runner_home.php': 'homeNav',
            'runner_list.php': 'userNav',
            'view_orders.php': 'orderNav',
            'view_assignment.php': 'orderNav',
            'runner_dashboard.php': 'deliveryNav',
            'runner_notification.php': 'notificationNav'
        };

        document.querySelectorAll('nav ul li a.nav-item').forEach(el => {
            if(el.textContent.trim().toLowerCase().startsWith('order')) el.id = 'orderNav';
            else if(el.textContent.trim().toLowerCase().startsWith('delivery')) el.id = 'deliveryNav';
        });

        if(navMap[currentPath]) {
            document.querySelectorAll('nav ul li a.nav-item, nav ul li ul.dropdown li a.dropdown-item').forEach(a => a.classList.remove('active'));
            const activeNav = document.getElementById(navMap[currentPath]);
            if(activeNav) activeNav.classList.add('active');
            
            const activeDropdown = document.querySelector(`.dropdown a[href="${currentPath}"]`);
            if(activeDropdown) activeDropdown.classList.add('active');
        }
    </script>
</body>
</html>
