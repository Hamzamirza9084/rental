<?php
require_once 'config.php';

// Fetch available properties
$sql = "SELECT * FROM properties WHERE status = 'available' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental House - Find Your Dream Home</title>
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar h1 {
            font-size: 1.8rem;
        }
        .navbar nav a {
            color: white;
            text-decoration: none;
            margin-left: 2rem;
            font-weight: 500;
            transition: opacity 0.3s;
        }
        .navbar nav a:hover {
            opacity: 0.8;
        }
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }
        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .hero p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .properties-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        .property-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .property-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .property-content {
            padding: 1.5rem;
        }
        .property-title {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #333;
        }
        .property-price {
            font-size: 1.5rem;
            color: #667eea;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        .property-details {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            color: #666;
        }
        .property-details span {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }
        .property-address {
            color: #888;
            margin-bottom: 1rem;
        }
        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: opacity 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .status-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: #4caf50;
            color: white;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 4rem;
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
                <a href="./logout.php">Logout</a>
            <?php else: ?>
                <a href="./login.php">Login</a>
                <a href="./register.php">Register</a>
            <?php endif; ?>
            <?php if (isAdmin()): ?>
                <a href="admin/dashboard.php">Admin Panel</a>
            <?php endif; ?>
        </nav>
    </div>

    <div class="hero">
        <h2>Find Your Perfect Rental Home</h2>
        <p>Browse through our collection of beautiful properties</p>
    </div>

    <div class="container">
        <h2 style="margin-bottom: 1rem; color: #333;">Available Properties</h2>
        <div class="properties-grid">
            <?php while($property = $result->fetch_assoc()): ?>
                <div class="property-card">
                    <img src="<?php echo htmlspecialchars($property['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($property['title']); ?>" 
                         class="property-image">
                    <div class="property-content">
                        <span class="status-badge">Available</span>
                        <h3 class="property-title"><?php echo htmlspecialchars($property['title']); ?></h3>
                        <div class="property-price">$<?php echo number_format($property['price'], 2); ?>/month</div>
                        <div class="property-details">
                            <span>🛏️ <?php echo $property['bedrooms']; ?> Beds</span>
                            <span>🚿 <?php echo $property['bathrooms']; ?> Baths</span>
                            <span>📐 <?php echo $property['area']; ?> sqft</span>
                        </div>
                        <div class="property-address">📍 <?php echo htmlspecialchars($property['address']); ?>, <?php echo htmlspecialchars($property['city']); ?></div>
                        <a href="property-details.php?id=<?php echo $property['id']; ?>" class="btn">View Details</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Rental House Management System. All rights reserved.</p>
    </footer>
</body>
</html>