<?php
require_once '../config.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Handle status update
if (isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $booking_id);
    $stmt->execute();
    $success = "Booking status updated successfully!";
}

// Fetch all bookings
$bookings = $conn->query("SELECT b.*, u.name as user_name, u.email, u.phone, 
                          p.title as property_title, p.price, p.address, p.city 
                          FROM bookings b 
                          JOIN users u ON b.user_id = u.id 
                          JOIN properties p ON b.property_id = p.id 
                          ORDER BY b.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            display: flex;
        }
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
            padding: 2rem 0;
        }
        .sidebar h2 {
            padding: 0 1.5rem;
            margin-bottom: 2rem;
        }
        .sidebar nav a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 1rem 1.5rem;
            transition: background 0.3s;
        }
        .sidebar nav a:hover,
        .sidebar nav a.active {
            background: rgba(255,255,255,0.1);
        }
        .main-content {
            flex: 1;
            padding: 2rem;
        }
        .top-bar {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .section {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th,
        table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        table th {
            background: #f9f9f9;
        }
        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-approved {
            background: #d4edda;
            color: #155724;
        }
        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }
        .status-completed {
            background: #d1ecf1;
            color: #0c5460;
        }
        .btn {
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
        }
        .modal.active {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 600px;
            width: 90%;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .alert {
            padding: 1rem;
            background: #d4edda;
            color: #155724;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        .info-row {
            margin: 0.5rem 0;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🏠 Admin Panel</h2>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="properties.php">Properties</a>
            <a href="bookings.php" class="active">Bookings</a>
            <a href="users.php">Users</a>
            <a href="../index.php">View Site</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Manage Bookings</h1>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="section">
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Property</th>
                        <th>Move-in Date</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($booking = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['property_title']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($booking['move_in_date'])); ?></td>
                            <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $booking['status']; ?>">
                                    <?php echo ucfirst($booking['status']); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn" onclick='viewBooking(<?php echo json_encode($booking); ?>)'>View Details</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <h2>Booking Details</h2>
            <div id="bookingDetails"></div>
            
            <form method="POST" style="margin-top: 2rem;">
                <input type="hidden" name="booking_id" id="booking_id">
                <div class="form-group">
                    <label>Update Status</label>
                    <select name="status" id="status">
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" name="update_status" class="btn">Update Status</button>
                    <button type="button" class="btn" onclick="closeModal()" style="background: #6c757d;">Close</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function viewBooking(booking) {
            document.getElementById('bookingModal').classList.add('active');
            document.getElementById('booking_id').value = booking.id;
            document.getElementById('status').value = booking.status;
            
            const details = `
                <div class="info-row"><strong>User:</strong> ${booking.user_name}</div>
                <div class="info-row"><strong>Email:</strong> ${booking.email}</div>
                <div class="info-row"><strong>Phone:</strong> ${booking.phone}</div>
                <hr style="margin: 1rem 0;">
                <div class="info-row"><strong>Property:</strong> ${booking.property_title}</div>
                <div class="info-row"><strong>Location:</strong> ${booking.address}, ${booking.city}</div>
                <div class="info-row"><strong>Monthly Rent:</strong> $${parseFloat(booking.price).toFixed(2)}</div>
                <hr style="margin: 1rem 0;">
                <div class="info-row"><strong>Booking Date:</strong> ${new Date(booking.booking_date).toLocaleDateString()}</div>
                <div class="info-row"><strong>Move-in Date:</strong> ${new Date(booking.move_in_date).toLocaleDateString()}</div>
                ${booking.message ? `<div class="info-row"><strong>Message:</strong> ${booking.message}</div>` : ''}
            `;
            
            document.getElementById('bookingDetails').innerHTML = details;
        }

        function closeModal() {
            document.getElementById('bookingModal').classList.remove('active');
        }
    </script>
</body>
</html>