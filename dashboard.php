<?php

require_once 'inc/top.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
   <br><a href="logout.php">Logout</a><br/>

    <div class="container">
        <h1 class="mt-5">Dashboard</h1>
        <p class="lead">Welcome to your dashboard, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        <p>This is a protected area. Only logged-in users can access this page.</p>
    </div>
    <div id="contactsSection">
        <h2>Contacts</h2>
        <!-- Add/Edit Contact Form -->
        <form id="contactForm">
            <input type="hidden" id="contactId" value="">
            <input type="text" id="contactName" placeholder="Name" required>
            <input type="email" id="contactEmail" placeholder="Email" required>
            <input type="text" id="contactPhone" placeholder="Phone" required>
            <button type="submit" id="saveContactBtn">Add Contact</button>
            <button type="button" id="cancelEditBtn" style="display:none;">Cancel</button>
        </form>
        <br>
        <div id="contactsContainer"></div>
        <div id="message"></div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/dashboardController.js"></script>
</body>
</html>