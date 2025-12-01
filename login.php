<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$property_id = intval($_GET['id']);

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $move_in_date = $_POST['move_in_date'];
    $message = $_POST['message'];
    
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, property_id, booking_date, move_in_date, message) VALUES (?, ?, CURDATE(), ?, ?)");
    $stmt->bind_param("iiss", $_SESSION['user_id'], $property_id, $move_in_date, $message);
    
    if ($stmt->execute()) {
        $success = "Booking request submitted successfully!";
    } else {
        $error = "Failed to submit booking request.";
    }
}

// Fetch property details
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->bind_param("i", $property_id);
$stmt->execute();
$result = $stmt->get_result();
$property = $result->fetch_assoc();

if (!$property) {
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($property['title']); ?> - Rental House</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 2rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 {
            font-size: 1.8rem;
        }
        .navbar nav a {
            color: white;
            text-decoration: none;
            margin-left: 2rem;
            font-weight: 500;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .property-detail {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .property-image-large {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        .property-content {
            padding: 2rem;
        }
        .property-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1.5rem;
        }
        .property-title {
            font-size: 2rem;
            color: #333;
        }
        .property-price {
            font-size: 2rem;
            color: #667eea;
            font-weight: bold;
        }
        .property-details {
            display: flex;
            gap: 2rem;
            margin: 1.5rem 0;
            padding: 1rem;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .detail-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .detail-item span:first-child {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        .detail-item span:last-child {
            color: #666;
        }
        .property-description {
            margin: 1.5rem 0;
            line-height: 1.8;
            color: #555;
        }
        .booking-form {
            background: #f9f9f9;
            padding: 2rem;
            border-radius: 10px;
            margin-top: 2rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .btn {
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: opacity 0.3s;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🏠 Rental House</h1>
        <nav>
            <a href="index.php">Home</a>
            <?php if (isLoggedIn()): ?>
                <a href="my-bookings.php">My Bookings</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>

    <div class="container">
        <a href="index.php" class="back-link">← Back to Properties</a>
        
        <div class="property-detail">
            <img src="<?php echo htmlspecialchars($property['image_url']); ?>" 
                 alt="<?php echo htmlspecialchars($property['title']); ?>" 
                 class="property-image-large">
            
            <div class="property-content">
                <div class="property-header">
                    <h1 class="property-title"><?php echo htmlspecialchars($property['title']); ?></h1>
                    <div class="property-price">$<?php echo number_format($property['price'], 2); ?>/month</div>
                </div>
                
                <p style="color: #666; font-size: 1.1rem;">📍 <?php echo htmlspecialchars($property['address']); ?>, <?php echo htmlspecialchars($property['city']); ?></p>
                
                <div class="property-details">
                    <div class="detail-item">
                        <span>🛏️</span>
                        <span><?php echo $property['bedrooms']; ?> Bedrooms</span>
                    </div>
                    <div class="detail-item">
                        <span>🚿</span>
                        <span><?php echo $property['bathrooms']; ?> Bathrooms</span>
                    </div>
                    <div class="detail-item">
                        <span>📐</span>
                        <span><?php echo $property['area']; ?> sqft</span>
                    </div>
                    <div class="detail-item">
                        <span>🏢</span>
                        <span><?php echo ucfirst($property['property_type']); ?></span>
                    </div>
                </div>
                
                <div class="property-description">
                    <h3 style="margin-bottom: 1rem;">Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
                </div>
                
                <?php if (isLoggedIn()): ?>
                    <div class="booking-form">
                        <h3 style="margin-bottom: 1.5rem;">Book This Property</h3>
                        
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-error"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="form-group">
                                <label>Move-in Date</label>
                                <input type="date" name="move_in_date" required min="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="form-group">
                                <label>Message (Optional)</label>
                                <textarea name="message" placeholder="Any special requests or questions..."></textarea>
                            </div>
                            <button type="submit" class="btn">Submit Booking Request</button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="alert alert-error">
                        Please <a href="login.php">login</a> to book this property.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>