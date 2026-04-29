<?php
// admin.php - View all bookings (password protected)

// Simple password protection
$password = "glamora2026"; // Change this!
$entered  = $_POST['password'] ?? $_SESSION['admin'] ?? '';
session_start();

if ($_POST['password'] ?? false) {
    if ($_POST['password'] === $password) {
        $_SESSION['admin'] = true;
    } else {
        $error = "Wrong password!";
    }
}

if (!($_SESSION['admin'] ?? false)):
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8"/>
  <title>Admin Login - Glamora</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: 'Jost', sans-serif; background: #0f0e0d; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
    .login-box { background: #1a1917; padding: 3rem; border: 1px solid rgba(201,169,110,0.2); width: 360px; }
    h2 { font-family: Georgia, serif; color: #c9a96e; font-weight: 300; font-size: 2rem; margin-bottom: 0.5rem; }
    p { color: rgba(255,255,255,0.4); font-size: 0.85rem; margin-bottom: 2rem; }
    input { width: 100%; padding: 0.85rem; background: #252320; border: 1px solid rgba(201,169,110,0.2); color: white; margin-bottom: 1rem; font-size: 0.9rem; outline: none; }
    input:focus { border-color: #c9a96e; }
    button { width: 100%; padding: 1rem; background: #c9a96e; color: #0f0e0d; border: none; cursor: pointer; font-size: 0.85rem; letter-spacing: 2px; text-transform: uppercase; }
    .error { color: #e07070; font-size: 0.85rem; margin-bottom: 1rem; }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Admin Panel</h2>
    <p>Glamora Salon Bookings</p>
    <?php if (isset($error)): ?><div class="error"><?= $error ?></div><?php endif; ?>
    <form method="POST">
      <input type="password" name="password" placeholder="Enter password" required/>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
<?php
else:
// Load bookings
$bookings = [];
if (file_exists('bookings.json')) {
    $bookings = json_decode(file_get_contents('bookings.json'), true) ?? [];
}
$bookings = array_reverse($bookings); // Newest first
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8"/>
  <title>Bookings - Glamora Admin</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: 'Jost', sans-serif; background: #f5f0e8; color: #3a3530; }
    .header { background: #0f0e0d; padding: 1.5rem 3rem; display: flex; justify-content: space-between; align-items: center; }
    .header h1 { font-family: Georgia, serif; color: #c9a96e; font-weight: 300; font-size: 1.8rem; letter-spacing: 3px; }
    .header a { color: rgba(255,255,255,0.5); text-decoration: none; font-size: 0.8rem; letter-spacing: 1px; }
    .content { padding: 3rem; max-width: 1200px; margin: 0 auto; }
    .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 3rem; }
    .stat { background: white; padding: 1.5rem; border-left: 3px solid #c9a96e; }
    .stat-n { font-size: 2.5rem; font-family: Georgia, serif; color: #c9a96e; }
    .stat-l { font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: #7a7068; margin-top: 0.3rem; }
    table { width: 100%; background: white; border-collapse: collapse; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
    th { background: #0f0e0d; color: #c9a96e; padding: 1rem 1.2rem; text-align: left; font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase; font-weight: 400; }
    td { padding: 1rem 1.2rem; border-bottom: 1px solid #f0ebe0; font-size: 0.9rem; }
    tr:hover td { background: #faf7f2; }
    .badge { display: inline-block; padding: 0.25rem 0.8rem; background: rgba(201,169,110,0.15); color: #8b6914; font-size: 0.75rem; border-radius: 2px; }
    .empty { text-align: center; padding: 4rem; color: #7a7068; }
  </style>
</head>
<body>
  <div class="header">
    <h1>Glamora</h1>
    <a href="?logout=1">Logout</a>
  </div>
  <?php if (isset($_GET['logout'])) { session_destroy(); header('Location: admin.php'); exit; } ?>
  <div class="content">
    <div class="stats">
      <div class="stat"><div class="stat-n"><?= count($bookings) ?></div><div class="stat-l">Total Bookings</div></div>
      <div class="stat"><div class="stat-n"><?= count(array_filter($bookings, fn($b) => $b['date'] === date('Y-m-d'))) ?></div><div class="stat-l">Today</div></div>
      <div class="stat"><div class="stat-n"><?= count(array_unique(array_column($bookings, 'phone'))) ?></div><div class="stat-l">Unique Clients</div></div>
      <div class="stat"><div class="stat-n"><?= $bookings[0]['service'] ?? '—' ?></div><div class="stat-l">Latest Service</div></div>
    </div>

    <?php if (empty($bookings)): ?>
      <div class="empty"><p>No bookings yet. Share your website to get clients! 🌸</p></div>
    <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Phone</th><th>Service</th><th>Date</th><th>Time</th><th>Message</th><th>Received</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($bookings as $b): ?>
        <tr>
          <td><?= htmlspecialchars($b['id']) ?></td>
          <td><?= htmlspecialchars($b['name']) ?></td>
          <td><?= htmlspecialchars($b['phone']) ?></td>
          <td><span class="badge"><?= htmlspecialchars($b['service']) ?></span></td>
          <td><?= htmlspecialchars($b['date']) ?></td>
          <td><?= htmlspecialchars($b['time']) ?></td>
          <td><?= htmlspecialchars($b['message'] ?: '—') ?></td>
          <td><?= htmlspecialchars($b['created']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</body>
</html>
<?php endif; ?>
