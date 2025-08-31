<?php
session_start();
include 'config.php'; // Database connection file

$default_user_id = 1;

// Fetch user details
$query = "SELECT full_name, email, phone, location, bio FROM users WHERE user_id = ?";
$stmt = $conn->prepare($query);
if (!$stmt) {
    die("SQL Error: " . $conn->error);
}
$stmt->bind_param("i", $default_user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    $insert_query = "INSERT INTO users (user_id, full_name, email, phone, location, bio) VALUES (?, 'Default User', 'default@example.com', '0000000000', 'Default Location', 'This is a default bio.')";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("i", $default_user_id);
    $insert_stmt->execute();
    $user = [
        'full_name' => 'Default User',
        'email' => 'default@example.com',
        'phone' => '0000000000',
        'location' => 'Default Location',
        'bio' => 'This is a default bio.'
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $location = $_POST['location'];
    $bio = $_POST['bio'];

    $update_query = "UPDATE users SET full_name=?, email=?, phone=?, location=?, bio=? WHERE user_id=?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("sssssi", $full_name, $email, $phone, $location, $bio, $default_user_id);

    if ($update_stmt->execute()) {
        echo "<script>alert('Changes have been saved!'); window.location.href='settings.php';</script>";
        exit();
    } else {
        echo "<script>alert('Failed to update profile.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tina's Eatery POS - Settings</title>
    <link rel="stylesheet" href="/MIDTERMPROJECT/settings/settings.css" />
    <link rel="stylesheet" href="/MIDTERMPROJECT/navigation.css" />
  </head>

  <body>
    <div class="pos-container">
        <aside class="sidebar">
            <h2>Tina's Eatery</h2>
            <nav>
                <a class="navbutton" href="/MIDTERMPROJECT/home/favorites/favorites.php">
                    <button>HOME</button>
                </a>
                <a class="navbutton" href="/MIDTERMPROJECT/orders/orders.php">
                    <button>ORDERS</button>
                </a>
                <a class="navbutton" href="/MIDTERMPROJECT/settings/settings.php">
                    <button>SETTINGS</button>
                </a>
            </nav>
        </aside>

        <main class="main-section">
            <div class="settings-container">
                <h2>Edit Profile</h2>

                <!-- User Greeting Message -->
                <div class="greeting-message">
                    <h3>Hi! I'm <?php echo htmlspecialchars($user['full_name']); ?>, happy to serve you.</h3>
                </div>

                <form method="POST" action="settings.php">
                    <!-- Personal Info -->
                    <div class="section">
                        <div class="section-title">Personal Info</div>
                        <div class="info-card">
                            <div class="info-group">
                                <label for="full_name">Full Name</label>
                                <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                            </div>
                            <div class="info-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="info-group">
                                <label for="phone">Phone</label>
                                <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Location Section -->
                    <div class="section">
                        <div class="section-title">Location</div>
                        <div class="location-container">
                            <input type="text" name="location" value="<?php echo htmlspecialchars($user['location']); ?>" required>
                        </div>
                    </div>

                    <!-- Bio Section -->
                    <div class="section">
                        <div class="section-title">Bio</div>
                        <div class="bio-container">
                            <textarea name="bio" rows="5" required><?php echo htmlspecialchars($user['bio']); ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="save-btn">Save Changes</button>
                </form>
            </div>
        </main>
    </div>
  </body>
</html>
