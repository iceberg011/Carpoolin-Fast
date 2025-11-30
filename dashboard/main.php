<?php
// Starting session
session_start();

// Database connection
$host = "127.0.0.1";
$dbname = "couvoiturage";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

// Time filter handling
$time_filter = isset($_GET['time_filter']) ? $_GET['time_filter'] : 'this_month';
$start_date = $end_date = date('Y-m-d');

switch ($time_filter) {
    case 'last_month':
        $start_date = date('Y-m-01', strtotime('-1 month'));
        $end_date = date('Y-m-t', strtotime('-1 month'));
        break;
    case 'this_year':
        $start_date = date('Y-01-01');
        $end_date = date('Y-12-31');
        break;
    case 'last_year':
        $start_date = date('Y-01-01', strtotime('-1 year'));
        $end_date = date('Y-12-31', strtotime('-1 year'));
        break;
    case 'this_month':
    default:
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');
        break;
}

// Fetch Orders Statistics
$stmt_orders = $conn->prepare("SELECT COUNT(*) as total_orders, SUM(nb_places_reservees) as total_seats 
    FROM commande WHERE date_commande BETWEEN ? AND ?");
$stmt_orders->execute([$start_date, $end_date]);
$orders_stats = $stmt_orders->fetch(PDO::FETCH_ASSOC);


$count_user = $conn->prepare("SELECT COUNT(*) 
    FROM utilisateur");
return $count_user->execute();


// Fetch Conversion Rate
$stmt_conversion = $conn->prepare("SELECT 
    (SELECT COUNT(*) FROM commande WHERE statut_paiement = 'payé' AND date_commande BETWEEN ? AND ?) / 
    COUNT(*) * 100 as conversion_rate 
    FROM commande WHERE date_commande BETWEEN ? AND ?");
$stmt_conversion->execute([$start_date, $end_date, $start_date, $end_date]);
$conversion_rate = $stmt_conversion->fetchColumn();

// Fetch Visitors (assuming a simple count of unique users)
$stmt_visitors = $conn->prepare("SELECT COUNT(DISTINCT id_utilisateur) as unique_visitors 
    FROM utilisateur WHERE date_inscription BETWEEN ? AND ?");
$stmt_visitors->execute([$start_date, $end_date]);
$visitors = $stmt_visitors->fetchColumn();

// Fetch Refunds
$stmt_refunds = $conn->prepare("SELECT COUNT(*) as total_refunds 
    FROM commande WHERE statut_paiement = 'remboursé' AND date_commande BETWEEN ? AND ?");
$stmt_refunds->execute([$start_date, $end_date]);
$refunds = $stmt_refunds->fetchColumn();

// Fetch Gross Profit
$stmt_profit = $conn->prepare("SELECT SUM(montant_total) as gross_profit 
    FROM commande WHERE statut_paiement = 'payé' AND date_commande BETWEEN ? AND ?");
$stmt_profit->execute([$start_date, $end_date]);
$gross_profit = $stmt_profit->fetchColumn();

// Fetch Total Revenue
$stmt_revenue = $conn->prepare("SELECT SUM(montant_total) as total_revenue 
    FROM commande WHERE date_commande BETWEEN ? AND ?");
$stmt_revenue->execute([$start_date, $end_date]);
$total_revenue = $stmt_revenue->fetchColumn();

// Fetch Product Status
/*$stmt_product_status = $conn->prepare("SELECT 
    SUM(CASE WHEN statut = 'planifié' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN statut = 'terminé' THEN 1 ELSE 0 END) as delivered,
    SUM(CASE WHEN statut = 'annulé' THEN 1 ELSE 0 END) as cancelled
    FROM trajet WHERE date_depart BETWEEN ? AND ?");
$stmt_product_status->execute([$start_date, $end_date]);
$product_status = $stmt_product_status->fetch(PDO::FETCH_ASSOC);*/

// Fetch Recent Orders
$stmt_recent_orders = $conn->prepare("SELECT id_commande, date_commande, u.nom, u.prenom, t.prix_par_place as amount, c.statut_paiement as status 
    FROM commande c 
    JOIN utilisateur u ON c.id_passager = u.id_utilisateur 
    JOIN trajet t ON c.id_trajet = t.id_trajet 
    WHERE date_commande BETWEEN ? AND ? 
    ORDER BY date_commande DESC LIMIT 3");
$stmt_recent_orders->execute([$start_date, $end_date]);
$recent_orders = $stmt_recent_orders->fetchAll(PDO::FETCH_ASSOC);

// Calculate percentages for circular progress
$orders_percentage = ($orders_stats['total_orders'] / 20000) * 100; // Assuming a max of 20,000 for scaling
$conversion_percentage = $conversion_rate;
$visitors_percentage = ($visitors / 15000) * 100; // Assuming a max of 15,000 for scaling
$refunds_percentage = ($refunds / 100) * 100; // Assuming a max of 100 for scaling
$gross_profit_percentage = ($gross_profit / 500000) * 100; // Assuming a max of 500,000 for scaling
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grabby Analytics</title>
    <style>
        :root {
            --primary-color: #2e7d32;
            --primary-hover: #1b5e20;
            --secondary-color: #212121;
            --accent-color: #4caf50;
            --accent-hover: #388e3c;
            --light-color: #f8f9fa;
            --dark-color: #121212;
            --text-primary: #212529;
            --text-secondary: #495057;
            --sidebar-bg: linear-gradient(186deg, var(--secondary-color) 15%, #1a1a1a 100%);
            --sidebar-text: #e0e0e0;
            --sidebar-hover: rgba(255, 255, 255, 0.08);
            --sidebar-active: rgba(76, 175, 80, 0.2);
            --shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            --border-radius: 12px;
            --transition-speed: 0.3s;
            --iframe-header-height: 60px;
            --gold-accent: #d4af37;
        }

        [data-theme="dark"] {
            --primary-color: #388e3c;
            --primary-hover: #4caf50;
            --secondary-color: #121212;
            --accent-color: #66bb6a;
            --accent-hover: #81c784;
            --light-color: #1e1e1e;
            --dark-color: #f8f9fa;
            --text-primary: #f8f9fa;
            --text-secondary: #adb5bd;
            --sidebar-bg: linear-gradient(186deg, #1a1a1a 15%, #121212 100%);
            --sidebar-text: #e0e0e0;
            --sidebar-hover: rgba(255, 255, 255, 0.1);
            --sidebar-active: rgba(76, 175, 80, 0.3);
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            transition: background-color var(--transition-speed), color var(--transition-speed);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #e9f0f8;
            color: var(--text-primary);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
            position: relative;
        }

        .header {
            background: white;
            padding: 16px 32px;
            display: flex;
            align-items: center;
            gap: 20px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            box-shadow: var(--shadow);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 100;
        }

        .header .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--secondary-color);
        }

        .header .search-bar {
            flex-grow: 1;
            display: flex;
            justify-content: center;
        }

        .header .search-bar input {
            padding: 8px 16px;
            border: 1px solid #ddd;
            border-radius: 20px;
            width: 200px;
            outline: none;
        }

        .header .toggle {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header .toggle span {
            font-size: 14px;
            color: var(--text-secondary);
        }

        .header .toggle input[type="checkbox"] {
            display: none;
        }

        .header .toggle .toggle-switch {
            width: 48px;
            height: 24px;
            background-color: rgba(0,0,0,0.1);
            border-radius: 12px;
            position: relative;
            cursor: pointer;
        }

        .header .toggle .toggle-switch::before {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 20px;
            height: 20px;
            background-color: white;
            border-radius: 50%;
            transition: transform 0.3s ease;
        }

        .header .toggle input[type="checkbox"]:checked + .toggle-switch::before {
            transform: translateX(24px);
        }

        .header .time-filter {
            padding: 5px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            background: #fff;
            cursor: pointer;
            position: relative;
        }

        .header .time-filter select {
            border: none;
            background: transparent;
            font-size: 14px;
            cursor: pointer;
            appearance: none;
            padding: 0 5px;
        }

        .header .time-filter select:focus {
            outline: none;
        }

        .header .go-pro {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header .go-pro img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 2px solid var(--accent-color);
        }

        .header .go-pro .user-name {
            font-size: 14px;
            color: var(--text-primary);
        }

        [data-theme="dark"] .header {
            background: var(--secondary-color);
            border-bottom-color: rgba(255,255,255,0.1);
        }

        [data-theme="dark"] .header .search-bar input {
            background-color: var(--secondary-color);
            color: var(--text-primary);
            border-color: rgba(255,255,255,0.1);
        }

        [data-theme="dark"] .header .toggle .toggle-switch {
            background-color: rgba(255,255,255,0.2);
        }

        [data-theme="dark"] .header .time-filter {
            background: var(--secondary-color);
            border-color: rgba(255,255,255,0.1);
            color: var(--text-primary);
        }

        .main-content {
            padding: 100px 32px 32px;
            position: relative;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            text-align: center;
            box-shadow: var(--shadow);
            border: 1px solid rgba(0,0,0,0.05);
        }

        .stat-card h3 {
            margin: 0 0 10px;
            font-size: 16px;
            color: var(--text-secondary);
        }

        .stat-card p {
            margin: 5px 0;
            font-size: 20px;
            font-weight: bold;
            color: var(--text-primary);
        }

        .stat-card .change {
            font-size: 12px;
            color: var(--text-secondary);
        }

        .circle-progress {
            width: 100px;
            height: 100px;
            margin: 0 auto 10px;
            position: relative;
        }

        .circle-progress svg {
            width: 100%;
            height: 100%;
            transform: rotate(-90deg);
        }

        .circle-progress circle {
            fill: none;
            stroke-width: 10;
            stroke-linecap: round;
            transform-origin: 50% 50%;
        }

        .circle-progress .bg {
            stroke: #e0e0e0;
        }

        .circle-progress .progress {
            stroke: var(--accent-color);
            stroke-dasharray: 283;
            stroke-dashoffset: calc(283 - (283 * var(--percentage)) / 100);
        }

        .circle-progress span {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 16px;
            font-weight: bold;
            color: var(--text-primary);
        }

        .chart-container {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 20px;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .chart-container h3 {
            margin: 0 0 10px;
            font-size: 16px;
            color: var(--text-secondary);
        }

        .product-status {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid rgba(0,0,0,0.05);
            text-align: center;
            margin-bottom: 20px;
        }

        .product-status h3 {
            margin: 0 0 10px;
            font-size: 16px;
            color: var(--text-secondary);
        }

        .orders-table {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            text-align: left;
            font-size: 14px;
            color: var(--text-primary);
        }

        th {
            background-color: #f9f9f9;
            color: var(--text-secondary);
        }

        td {
            color: var(--text-secondary);
        }

        .status {
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            font-size: 12px;
        }

        .status.delivered { background-color: #28a745; }
        .status.pending { background-color: #ffc107; }
        .status.cancelled { background-color: #dc3545; }

        .sales-report {
            position: absolute;
            top: 120px;
            right: 20px;
            background: #2c3e50;
            color: white;
            padding: 10px 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transform: rotate(-5deg);
        }

        .sales-report p {
            margin: 5px 0;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Grabby</div>
        <div class="search-bar">
            <input type="text" placeholder="Search">
        </div>
        <div class="toggle">
            <span>Light</span>
            <input type="checkbox" id="theme-toggle" onchange="toggleTheme()">
            <label for="theme-toggle" class="toggle-switch"></label>
            <span>Dark</span>
        </div>
        <div class="time-filter">
            <select name="time_filter" onchange="window.location.href='?time_filter='+this.value">
                <option value="this_month" <?php echo $time_filter === 'this_month' ? 'selected' : ''; ?>>This month</option>
                <option value="last_month" <?php echo $time_filter === 'last_month' ? 'selected' : ''; ?>>Last month</option>
                <option value="this_year" <?php echo $time_filter === 'this_year' ? 'selected' : ''; ?>>This year</option>
                <option value="last_year" <?php echo $time_filter === 'last_year' ? 'selected' : ''; ?>>Last year</option>
            </select>
        </div>
        <div class="go-pro">
            <img src="https://via.placeholder.com/30" alt="User">
            <div class="user-name">Corey Dasilva</div>
        </div>
    </div>
    <div class="main-content">
        <h2>Analytics</h2>
        <div class="stats-grid">
            <div class="stat-card" style="background-color: #e0f7fa;">
                <h3>Orders</h3>
                <div class="circle-progress" style="--percentage: <?php echo $orders_percentage; ?>;">
                    <svg>
                        <circle class="bg" cx="50" cy="50" r="45"></circle>
                        <circle class="progress" cx="50" cy="50" r="45"></circle>
                    </svg>
                    <span><?php echo round($orders_percentage); ?>%</span>
                </div>
                <p><?php echo $orders_stats['total_orders']; ?></p>
                <p class="change">This month <span style="color: var(--accent-color);">↑253.45%</span> Last month</p>
            </div>
            <div class="stat-card" style="background-color: #fff3e0;">
                <h3>Conversion Rate</h3>
                <div class="circle-progress" style="--percentage: <?php echo $conversion_percentage; ?>;">
                    <svg>
                        <circle class="bg" cx="50" cy="50" r="45"></circle>
                        <circle class="progress" cx="50" cy="50" r="45"></circle>
                    </svg>
                    <span><?php echo round($conversion_percentage); ?>%</span>
                </div>
                <p><?php echo number_format($conversion_rate, 2); ?>%</p>
                <p class="change">This month <span style="color: var(--accent-color);">↑15.26%</span> Last month</p>
            </div>
            <div class="stat-card" style="background-color: #ffebee;">
                <h3>Visitors</h3>
                <div class="circle-progress" style="--percentage: <?php echo $visitors_percentage; ?>;">
                    <svg>
                        <circle class="bg" cx="50" cy="50" r="45"></circle>
                        <circle class="progress" cx="50" cy="50" r="45"></circle>
                    </svg>
                    <span><?php echo round($visitors_percentage); ?>%</span>
                </div>
                <p><?php echo $visitors; ?></p>
                <p class="change">This month <span style="color: var(--accent-color);">↑103.16%</span> Last month</p>
            </div>
            <div class="stat-card" style="background-color: #fffde7;">
                <h3>Refunds</h3>
                <div class="circle-progress" style="--percentage: <?php echo $refunds_percentage; ?>;">
                    <svg>
                        <circle class="bg" cx="50" cy="50" r="45"></circle>
                        <circle class="progress" cx="50" cy="50" r="45"></circle>
                    </svg>
                    <span><?php echo round($refunds_percentage); ?>%</span>
                </div>
                <p><?php echo $refunds; ?></p>
                <p class="change">This month <span style="color: var(--accent-color);">↑100%</span> Last month</p>
            </div>
            <div class="stat-card" style="background-color: #e8f5e9;">
                <h3>Gross Profit</h3>
                <div class="circle-progress" style="--percentage: <?php echo $gross_profit_percentage; ?>;">
                    <svg>
                        <circle class="bg" cx="50" cy="50" r="45"></circle>
                        <circle class="progress" cx="50" cy="50" r="45"></circle>
                    </svg>
                    <span><?php echo round($gross_profit_percentage); ?>%</span>
                </div>
                <p>$<?php echo number_format($gross_profit, 2); ?></p>
                <p class="change">This month <span style="color: var(--accent-color);">↑18.04%</span> Last month</p>
            </div>
        </div>
        <div class="chart-container">
            <h3>Total Revenue</h3>
            <p>$<?php echo number_format($total_revenue, 2); ?></p>
            <!-- Placeholder for chart -->
            <p>Chart placeholder (Jan-Dec)</p>
        </div>
        <div class="product-status">
            <h3>Product Status</h3>
            <div class="circle-progress" style="--percentage: 100%;">
                <svg>
                    <circle class="bg" cx="50" cy="50" r="45"></circle>
                    <circle class="progress" cx="50" cy="50" r="45"></circle>
                </svg>
                <span>100%</span>
            </div>
            <p>Delivered: <?php echo $product_status['delivered']; ?> | Pending: <?php echo $product_status['pending']; ?> | Cancelled: <?php echo $product_status['cancelled']; ?></p>
        </div>
        <div class="orders-table">
            <h3>Recent Orders</h3>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Customer Name</th>
                    <th>Item</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
                <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id_commande']; ?></td>
                        <td><?php echo $order['date_commande']; ?></td>
                        <td><?php echo $order['nom'] . ' ' . $order['prenom']; ?></td>
                        <td>iPhone 13</td>
                        <td>N<?php echo number_format($order['amount'], 2); ?></td>
                        <td><span class="status <?php echo strtolower($order['status']); ?>"><?php echo $order['status']; ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <a href="#" style="display: block; text-align: right; color: var(--accent-color); margin-top: 10px;">See all orders</a>
        </div>
        <div class="sales-report">
            <p>Sales Report</p>
            <p>May 1 - May 27, 2021</p>
            <p>N<?php echo number_format(3000000, 2); ?> <span style="color: #4caf50;">+25.4%</span></p>
        </div>
    </div>
    <script>
        function toggleTheme() {
            const body = document.body;
            const theme = body.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            body.setAttribute('data-theme', theme);
        }
    </script>
</body>
</html>