<?php
require_once 'include/function.php'; 

// Check welke pagina we moeten tonen
$page = isset($_GET['page']) ? $_GET['page'] : 'landing';

// Haal notificatie op als die er is
$notification = getNotification();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop Beheer Portaal - Ter AA</title>
    <link rel="icon" type="image/jpeg" href="image/favicon.jpg">
 
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <?php if ($notification): ?>
    <div class="notification-toast fade-in-up">
        <span class="font-bold"><?php echo htmlspecialchars($notification['message']); ?></span>
    </div>
    <script>
        setTimeout(function() {
            const toast = document.querySelector('.notification-toast');
            if (toast) {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(20px)';
                setTimeout(() => toast.remove(), 300);
            }
        }, 3000);
    </script>
    <?php endif; ?>

    <?php
    switch($page) {
        case 'landing':
            include 'pages/landing.php';
            break;
        case 'student-login':
            include 'pages/student-login.php';
            break;
        case 'student-register':
            include 'pages/student-register.php';
            break;
        case 'student-dashboard':
            include 'pages/student-dashboard.php';
            break;
        case 'teacher-login':
            include 'pages/teacher-login.php';
            break;
        case 'teacher-dashboard':
            include 'pages/teacher-dashboard.php';
            break;
        default:
            include 'pages/landing.php';
    }
    ?>

</body>
</html>