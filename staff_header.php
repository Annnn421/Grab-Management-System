<?php
// Remove the hardcoded notification count
$unreadNotificationCount = 0;
?>
<header>
    <div class="title">STZZ</div>
    <nav>
        <ul>
            <li>
                <a href="staff_home.php" class="nav-item" id="homeNav">Home</a>
            </li>
            <li>
                <a href="#" class="nav-item active" id="userNav">User ▼</a>
                <ul class="dropdown">
                    <li><a href="staff_mgmt.php" class="dropdown-item">Staff</a></li>
                    <li><a href="runner_mgmt.php" class="dropdown-item">Runner</a></li>
                </ul>
            </li>
            <li>
                <a href="#" class="nav-item" id="orderNav">Order ▼</a>
                <ul class="dropdown">
                    <li><a href="assign_order.php" class="dropdown-item">Assign order</a></li>
                    <li><a href="list_orders.php" class="dropdown-item">List order</a></li>
                    <li><a href="list_assignment.php" class="dropdown-item">List Assignment</a></li>
                </ul>
            </li>
            <li>
                <a href="#" class="nav-item" id="deliveryNav">Delivery ▼</a>
                <ul class="dropdown">
                    <li><a href="staff_delivery_dashboard.php" class="dropdown-item">Dashboard</a></li>
                </ul>
            </li>
            <li>
                <a href="staff_notification.php" class="nav-item" id="notificationNav">
                    Notifications
                    <span class="notification-indicator" id="notificationCount" style="display: none;">0</span>
                </a>
            </li>
        </ul>
    </nav>
    <div class="logout-container">
        <a href="logout.php" class="logout">Logout</a>
    </div>
</header>

<script>
    function updateNotificationCount(count) {
        const notificationCountElements = document.querySelectorAll('.notification-indicator');
        notificationCountElements.forEach(element => {
            if (count > 0) {
                element.textContent = count;
                element.style.display = 'inline';
            } else {
                element.style.display = 'none';
            }
        });
    }

    function countUnreadNotifications() {
        fetch('get_notification_count.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateNotificationCount(data.count);
                }
            })
            .catch(error => {
                console.error('Error fetching notification count:', error);
            });
    }

    // Initial count
    countUnreadNotifications();
    
    // Update count every minute
    setInterval(countUnreadNotifications, 60000);
    
    // Make the function available globally
    window.updateNotificationCount = updateNotificationCount;

    // Simple script to highlight active nav and dropdown items
    const currentPath = window.location.pathname.split('/').pop();
    const navMap = {
        'staff_mgmt.php': 'userNav',
        'runner_mgmt.php': 'userNav',
        'assign_order.php': 'orderNav',
        'list_orders.php': 'orderNav',
        'list_assignment.php': 'orderNav',
        'staff_delivery_dashboard.php': 'deliveryNav',
        'staff_notification.php': 'notificationNav',
        'staff_home.php': 'homeNav'
    };

    if(navMap[currentPath]) {
        document.querySelectorAll('nav ul li a.nav-item, nav ul li ul.dropdown li a.dropdown-item').forEach(a => a.classList.remove('active'));
        const activeNav = document.getElementById(navMap[currentPath]);
        if(activeNav) activeNav.classList.add('active');
        
        const activeDropdown = document.querySelector(`.dropdown a[href="${currentPath}"]`);
        if(activeDropdown) activeDropdown.classList.add('active');
    }
</script>
