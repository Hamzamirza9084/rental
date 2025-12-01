<?php
require_once '../config.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Handle add/edit property
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $price = $_POST['price'];
    $bedrooms = $_POST['bedrooms'];
    $bathrooms = $_POST['bathrooms'];
    $area = $_POST['area'];
    $property_type = $_POST['property_type'];
    $status = $_POST['status'];
    $image_url = $_POST['image_url'];
    
    if (isset($_POST['property_id']) && $_POST['property_id']) {
        // Update
        $id = $_POST['property_id'];
        $stmt = $conn->prepare("UPDATE properties SET title=?, description=?, address=?, city=?, price=?, bedrooms=?, bathrooms=?, area=?, property_type=?, status=?, image_url=? WHERE id=?");
        $stmt->bind_param("ssssdiissssi", $title, $description, $address, $city, $price, $bedrooms, $bathrooms, $area, $property_type, $status, $image_url, $id);
        $stmt->execute();
        $success = "Property updated successfully!";
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO properties (title, description, address, city, price, bedrooms, bathrooms, area, property_type, status, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssdiiisss", $title, $description, $address, $city, $price, $bedrooms, $bathrooms, $area, $property_type, $status, $image_url);
        $stmt->execute();
        $success = "Property added successfully!";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM properties WHERE id = $id");
    $success = "Property deleted successfully!";
}

// Fetch all properties
$properties = $conn->query("SELECT * FROM properties ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Properties - Admin</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .section {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: opacity 0.3s;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .btn-danger {
            background: #dc3545;
        }
        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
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
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group.full {
            grid-column: 1 / -1;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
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
            max-width: 800px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        .property-image-thumb {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🏠 Admin Panel</h2>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="properties.php" class="active">Properties</a>
            <a href="bookings.php">Bookings</a>
            <a href="users.php">Users</a>
            <a href="../index.php">View Site</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Manage Properties</h1>
            <button class="btn" onclick="openModal()">+ Add New Property</button>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="section">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>City</th>
                        <th>Price</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($prop = $properties->fetch_assoc()): ?>
                        <tr>
                            <td><img src="<?php echo htmlspecialchars($prop['image_url']); ?>" class="property-image-thumb"></td>
                            <td><?php echo htmlspecialchars($prop['title']); ?></td>
                            <td><?php echo htmlspecialchars($prop['city']); ?></td>
                            <td>$<?php echo number_format($prop['price'], 2); ?></td>
                            <td><?php echo ucfirst($prop['property_type']); ?></td>
                            <td><?php echo ucfirst($prop['status']); ?></td>
                            <td>
                                <button class="btn btn-small" onclick='editProperty(<?php echo json_encode($prop); ?>)'>Edit</button>
                                <a href="?delete=<?php echo $prop['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Delete this property?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="propertyModal" class="modal">
        <div class="modal-content">
            <h2 id="modalTitle">Add New Property</h2>
            <form method="POST">
                <input type="hidden" name="property_id" id="property_id">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" id="title" required>
                    </div>
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" id="city" required>
                    </div>
                    <div class="form-group full">
                        <label>Address</label>
                        <input type="text" name="address" id="address" required>
                    </div>
                    <div class="form-group full">
                        <label>Description</label>
                        <textarea name="description" id="description" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Price ($/month)</label>
                        <input type="number" name="price" id="price" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>Bedrooms</label>
                        <input type="number" name="bedrooms" id="bedrooms" required>
                    </div>
                    <div class="form-group">
                        <label>Bathrooms</label>
                        <input type="number" name="bathrooms" id="bathrooms" required>
                    </div>
                    <div class="form-group">
                        <label>Area (sqft)</label>
                        <input type="number" name="area" id="area" required>
                    </div>
                    <div class="form-group">
                        <label>Property Type</label>
                        <select name="property_type" id="property_type" required>
                            <option value="apartment">Apartment</option>
                            <option value="house">House</option>
                            <option value="villa">Villa</option>
                            <option value="studio">Studio</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="status" required>
                            <option value="available">Available</option>
                            <option value="rented">Rented</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Image URL (use Unsplash.com)</label>
                        <input type="url" name="image_url" id="image_url" placeholder="https://images.unsplash.com/..." required>
                    </div>
                </div>
                <div style="margin-top: 1rem; display: flex; gap: 1rem;">
                    <button type="submit" class="btn">Save Property</button>
                    <button type="button" class="btn btn-danger" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('propertyModal').classList.add('active');
            document.getElementById('modalTitle').textContent = 'Add New Property';
            document.querySelector('form').reset();
        }

        function closeModal() {
            document.getElementById('propertyModal').classList.remove('active');
        }

        function editProperty(prop) {
            document.getElementById('propertyModal').classList.add('active');
            document.getElementById('modalTitle').textContent = 'Edit Property';
            document.getElementById('property_id').value = prop.id;
            document.getElementById('title').value = prop.title;
            document.getElementById('description').value = prop.description;
            document.getElementById('address').value = prop.address;
            document.getElementById('city').value = prop.city;
            document.getElementById('price').value = prop.price;
            document.getElementById('bedrooms').value = prop.bedrooms;
            document.getElementById('bathrooms').value = prop.bathrooms;
            document.getElementById('area').value = prop.area;
            document.getElementById('property_type').value = prop.property_type;
            document.getElementById('status').value = prop.status;
            document.getElementById('image_url').value = prop.image_url;
        }
    </script>
</body>
</html>