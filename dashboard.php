<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION["username"];


$theme = isset($_COOKIE["theme"]) ? $_COOKIE["theme"] : "light";
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo $theme; ?>">
<head>
<meta charset="UTF-8">
<title>Dashboard | Welcome</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body { 
        font-family: "Poppins", sans-serif; 
        background: var(--bg-color); 
        color: var(--text-color);
        transition: 0.3s;
    }

    /* Light Theme */
    :root {
        --bg-color: #f4f6f9;
        --text-color: #000;
        --card-bg: #fff;
        --sidebar-bg: #1f2937;
        --sidebar-text: #e5e7eb;
    }

    /* Dark Theme */
    [data-theme="dark"] {
        --bg-color: #111827;
        --text-color: #f9fafb;
        --card-bg: #1f2937;
        --sidebar-bg: #0f172a;
        --sidebar-text: #cbd5e1;
    }

    .sidebar { 
        width: 250px; height: 100vh; position: fixed; 
        background: var(--sidebar-bg); padding: 25px 20px; 
        color: var(--sidebar-text);
        box-shadow: 3px 0px 8px rgba(0,0,0,0.2); 
    }

    .sidebar h3 { 
        font-weight: 700; margin-bottom: 40px; 
        text-align: center; color: var(--sidebar-text); 
    }

    .sidebar a { 
        display: block; padding: 12px; margin-bottom: 15px; 
        border-radius: 8px; color: var(--sidebar-text); 
        text-decoration: none; font-size: 15px; transition: .25s; 
    }

    .sidebar a:hover { background: #374151; transform: translateX(5px); color: white; }

    .logout-btn { 
        background: #ef4444; width: 100%; border: none; 
        padding: 12px; border-radius: 8px; margin-top: 50px; 
        color: white; font-weight: 600; transition: .3s; 
    }

    .logout-btn:hover { background: #dc2626; }

    .main-content { margin-left: 270px; padding: 40px; }

    .welcome-box, .dash-card { 
        background: var(--card-bg); padding: 25px; 
        border-radius: 15px; 
        box-shadow: 0px 4px 12px rgba(0,0,0,0.08); 
        transition: 0.3s; 
    }

    .dash-card { border-left: 4px solid #3b82f6; }
    .dash-card:hover { transform: translateY(-5px); }

    .theme-toggle-btn {
        position: absolute;
        right: 30px;
        top: 30px;
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        background: #3b82f6;
        color: white;
        font-weight: 600;
        cursor: pointer;
    }
</style>
</head>

<body>

<button class="theme-toggle-btn" onclick="toggleTheme()">Toggle Theme</button>

<!-- Sidebar -->
<div class="sidebar">
    <h3>Dashboard</h3>

    <a href="#">🏠 Home</a>
    <a href="#">📊 Analytics</a>
    <a href="#">📁 Files</a>
    <a href="#">📧 Messages</a>
    <a href="#">⚙️ Settings</a>

    <form action="logout.php" method="POST">
        <button class="logout-btn">Logout</button>
    </form>
</div>

<!-- Main Content -->
<div class="main-content">

    <div class="welcome-box">
        <h2>Welcome, <?php echo ucfirst($username); ?> 👋</h2>
        <p class="text-muted">Your clean & modern dashboard is ready.</p>
        <p>Email: <?php echo $_SESSION['email']; ?></p>
    </div>

    <div class="row mt-4">

        <div class="col-md-4 mb-4">
            <div class="dash-card">
                <h4>📊 Analytics</h4>
                <p class="text-muted">View insights & system activity.</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="dash-card">
                <h4>📝 Tasks</h4>
                <p class="text-muted">Manage your daily work & updates.</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="dash-card">
                <h4>🔔 Notifications</h4>
                <p class="text-muted">Check your latest alerts.</p>
            </div>
        </div>

    </div>
</div>

<script>
function toggleTheme() {
    let current = document.documentElement.getAttribute("data-theme");
    let newTheme = current === "light" ? "dark" : "light";

    
    document.documentElement.setAttribute("data-theme", newTheme);

    
    document.cookie = "theme=" + newTheme + "; path=/; max-age=" + (86400 * 30);
}
</script>

</body>
</html>
