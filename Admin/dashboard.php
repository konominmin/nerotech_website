<?php
session_start();
include('dbconnect.php');

if (!isset($_SESSION['ADMINID'])) {
    echo "<script>
            alert('Login Again');
            window.location.href='index.php';
          </script>";
    exit();
}

// Get financial data
$incomeQuery = "SELECT SUM(totalprice) AS total_income FROM `order` WHERE status = 'Done'";
$incomeResult = mysqli_query($connect, $incomeQuery);
$incomeData = mysqli_fetch_assoc($incomeResult);
$totalIncome = $incomeData['total_income'] ?? 0;

$outcomeQuery = "SELECT SUM(TotalPrice) AS total_outcome FROM Resupplyed WHERE status = 'Done'";
$outcomeResult = mysqli_query($connect, $outcomeQuery);
$outcomeData = mysqli_fetch_assoc($outcomeResult);
$totalOutcome = $outcomeData['total_outcome'] ?? 0;

$profit = $totalIncome - $totalOutcome;

// Get most ordered items
$popularItemsQuery = "SELECT i.Name, i.Itemimage, SUM(od.quantity) AS total_ordered 
                      FROM orderdetail od
                      JOIN item i ON od.itemid = i.ItemId
                      GROUP BY od.itemid
                      ORDER BY total_ordered DESC
                      LIMIT 5";
$popularItemsResult = mysqli_query($connect, $popularItemsQuery);

// Get low stock items
$lowStockQuery = "SELECT i.Name, i.RemainingItems, it.ItemType 
                  FROM item i
                  JOIN itemtype it ON i.ItemtypeId = it.ItemtypeId
                  WHERE i.RemainingItems < 5
                  ORDER BY i.RemainingItems ASC";
$lowStockResult = mysqli_query($connect, $lowStockQuery);
$lowStockCount = mysqli_num_rows($lowStockResult);

// Get pending orders
$pendingOrdersQuery = "SELECT COUNT(*) AS pending_count FROM `order` WHERE status = 'Pending'";
$pendingOrdersResult = mysqli_query($connect, $pendingOrdersQuery);
$pendingOrdersData = mysqli_fetch_assoc($pendingOrdersResult);
$pendingOrdersCount = $pendingOrdersData['pending_count'] ?? 0;

// Get monthly income data for chart
$monthlyIncomeQuery = "SELECT 
                        DATE_FORMAT(date, '%Y-%m') AS month, 
                        SUM(totalprice) AS monthly_income 
                       FROM `order` 
                       WHERE status = 'Done'
                       GROUP BY month
                       ORDER BY month DESC
                       LIMIT 6";
$monthlyIncomeResult = mysqli_query($connect, $monthlyIncomeQuery);
$incomeChartLabels = [];
$incomeChartData = [];

while ($row = mysqli_fetch_assoc($monthlyIncomeResult)) {
    $incomeChartLabels[] = $row['month'];
    $incomeChartData[] = $row['monthly_income'];
}

// Get monthly outcome data for chart
$monthlyOutcomeQuery = "SELECT 
                         DATE_FORMAT(date, '%Y-%m') AS month, 
                         SUM(TotalPrice) AS monthly_outcome 
                        FROM Resupplyed 
                        WHERE status = 'Done'
                        GROUP BY month
                        ORDER BY month DESC
                        LIMIT 6";
$monthlyOutcomeResult = mysqli_query($connect, $monthlyOutcomeQuery);
$outcomeChartData = [];

while ($row = mysqli_fetch_assoc($monthlyOutcomeResult)) {
    $outcomeChartData[] = $row['monthly_outcome'];
}

// Get product category distribution for pie chart
$categoryDistributionQuery = "SELECT 
                               it.ItemType, 
                               COUNT(i.ItemId) AS product_count,
                               SUM(od.quantity) AS items_sold
                              FROM item i
                              JOIN itemtype it ON i.ItemtypeId = it.ItemtypeId
                              LEFT JOIN orderdetail od ON i.ItemId = od.itemid
                              GROUP BY it.ItemType";
$categoryDistributionResult = mysqli_query($connect, $categoryDistributionQuery);
$pieChartLabels = [];
$pieChartData = [];
$pieChartColors = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'];

while ($row = mysqli_fetch_assoc($categoryDistributionResult)) {
    $pieChartLabels[] = $row['ItemType'];
    $pieChartData[] = $row['items_sold'];
}

// Check for new orders in the last 24 hours
$newOrdersQuery = "SELECT COUNT(*) AS new_orders 
                   FROM `order` 
                   WHERE status = 'Pending' 
                   AND date >= DATE_SUB(NOW(), INTERVAL 1 DAY)";
$newOrdersResult = mysqli_query($connect, $newOrdersQuery);
$newOrdersData = mysqli_fetch_assoc($newOrdersResult);
$newOrdersCount = $newOrdersData['new_orders'] ?? 0;

// Get recent feedback
$feedbackQuery = "SELECT f.feedback, f.date, c.Username 
                  FROM feedback f
                  JOIN Customer c ON f.CustomerID = c.CustomerID
                  ORDER BY f.date DESC
                  LIMIT 3";
$feedbackResult = mysqli_query($connect, $feedbackQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- BOXICONS -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- CSS -->
    <link rel="stylesheet" href="adminCSS.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <title>Admin Dashboard</title>
 
</head>
<body>
<?php include('AdminNAV.php'); ?>
<div class="MainPage">
    <h1 class="Header">Dashboard</h1>
    
    <!-- Notification Section -->
    <?php if ($newOrdersCount > 0 || $lowStockCount > 0): ?>
    <div class="dashboard-card">
        <div class="card-header">
            <div class="card-title">Notifications</div>
            <div class="card-icon notification-container">
                <i class='bx bx-bell'></i>
                <?php if ($newOrdersCount > 0 || $lowStockCount > 0): ?>
                <span class="notification-badge"><?php echo $newOrdersCount + $lowStockCount; ?></span>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-content">
            <?php if ($newOrdersCount > 0): ?>
            <div class="low-stock-item">
                <span>You have <?php echo $newOrdersCount; ?> new order(s) to process</span>
                <a href="orderList.php" class="btn-small" style="color: var(--neon);">View Orders</a>
            </div>
            <?php endif; ?>
            
            <?php if ($lowStockCount > 0): ?>
            <div class="low-stock-item">
                <span><?php echo $lowStockCount; ?> product(s) are low in stock</span>
                <a href="Resupply.php" class="btn-small" style="color: var(--neon);">Restock</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Financial Overview -->
    <div class="dashboard-grid">
        <div class="dashboard-card">
            <div class="card-header">
                <div class="card-title">Total Income</div>
                <div class="card-icon"><i class='bx bx-dollar'></i></div>
            </div>
            <div class="card-value">$<?php echo number_format($totalIncome, 2); ?></div>
            <div class="card-footer">From completed orders</div>
        </div>
        
        <div class="dashboard-card">
            <div class="card-header">
                <div class="card-title">Total Outcome</div>
                <div class="card-icon"><i class='bx bx-money'></i></div>
            </div>
            <div class="card-value">$<?php echo number_format($totalOutcome, 2); ?></div>
            <div class="card-footer">From inventory restocking</div>
        </div>
        
        <div class="dashboard-card">
            <div class="card-header">
                <div class="card-title">Net Profit</div>
                <div class="card-icon"><i class='bx bx-line-chart'></i></div>
            </div>
            <div class="card-value" style="color: <?php echo $profit >= 0 ? 'var(--neon)' : '#ff4757'; ?>">
                $<?php echo number_format($profit, 2); ?>
            </div>
            <div class="card-footer">Income minus outcome</div>
        </div>
    </div>
    
    <!-- Charts Section -->
    <div class="dashboard-grid">
        <div class="chart-container">
            <canvas id="incomeOutcomeChart"></canvas>
        </div>
        
        <div class="chart-container">
            <canvas id="categoryDistributionChart"></canvas>
        </div>
    </div>
    
    <!-- Popular Items -->
    <div class="dashboard-card">
        <div class="card-header">
            <div class="card-title">Most Popular Items</div>
            <div class="card-icon"><i class='bx bx-star'></i></div>
        </div>
        <div class="card-content">
            <div class="popular-items">
                <?php while ($item = mysqli_fetch_assoc($popularItemsResult)): ?>
                <div class="popular-item">
                    <img src="<?php echo $item['Itemimage']; ?>" alt="<?php echo $item['Name']; ?>">
                    <div class="popular-item-name"><?php echo $item['Name']; ?></div>
                    <div class="popular-item-count"><?php echo $item['total_ordered']; ?> sold</div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    
    <!-- Low Stock Items -->
    <?php if ($lowStockCount > 0): ?>
    <div class="dashboard-card">
        <div class="card-header">
            <div class="card-title">Low Stock Items</div>
            <div class="card-icon"><i class='bx bx-error'></i></div>
        </div>
        <div class="card-content">
            <?php while ($item = mysqli_fetch_assoc($lowStockResult)): ?>
            <div class="low-stock-item">
                <span><?php echo $item['Name']; ?> (<?php echo $item['ItemType']; ?>)</span>
                <span class="stock-warning"><?php echo $item['RemainingItems']; ?> left</span>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Recent Feedback -->
    <div class="dashboard-card">
        <div class="card-header">
            <div class="card-title">Recent Customer Feedback</div>
            <div class="card-icon"><i class='bx bx-message'></i></div>
        </div>
        <div class="card-content">
            <?php while ($feedback = mysqli_fetch_assoc($feedbackResult)): ?>
            <div class="feedback-item">
                <div class="feedback-user"><?php echo $feedback['Username']; ?></div>
                <div class="feedback-date"><?php echo date('M j, Y', strtotime($feedback['date'])); ?></div>
                <div class="feedback-text">"<?php echo $feedback['feedback']; ?>"</div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<script>
    // Income vs Outcome Chart
    const incomeOutcomeCtx = document.getElementById('incomeOutcomeChart').getContext('2d');
    const incomeOutcomeChart = new Chart(incomeOutcomeCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_reverse($incomeChartLabels)); ?>,
            datasets: [
                {
                    label: 'Income',
                    data: <?php echo json_encode(array_reverse($incomeChartData)); ?>,
                    backgroundColor: 'rgba(0, 255, 157, 0.7)',
                    borderColor: 'rgba(0, 255, 157, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Outcome',
                    data: <?php echo json_encode(array_reverse($outcomeChartData)); ?>,
                    backgroundColor: 'rgba(255, 99, 132, 0.7)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    
    // Category Distribution Pie Chart
    const categoryDistributionCtx = document.getElementById('categoryDistributionChart').getContext('2d');
    const categoryDistributionChart = new Chart(categoryDistributionCtx, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($pieChartLabels); ?>,
            datasets: [{
                data: <?php echo json_encode($pieChartData); ?>,
                backgroundColor: <?php echo json_encode($pieChartColors); ?>,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
    
    // Check for notifications every 30 seconds
    function checkNotifications() {
        fetch('check_notifications.php')
            .then(response => response.json())
            .then(data => {
                if (data.new_orders > 0 || data.low_stock > 0) {
                    // Show notification badge
                    const notificationBadge = document.querySelector('.notification-badge');
                    if (notificationBadge) {
                        notificationBadge.textContent = data.new_orders + data.low_stock;
                    } else {
                        // Create notification badge if it doesn't exist
                        const notificationContainer = document.querySelector('.notification-container');
                        if (notificationContainer) {
                            const badge = document.createElement('span');
                            badge.className = 'notification-badge';
                            badge.textContent = data.new_orders + data.low_stock;
                            notificationContainer.appendChild(badge);
                        }
                    }
                    
                    // Show notification message
                    if (data.new_orders > 0) {
                        alert(`You have ${data.new_orders} new order(s)!`);
                    }
                    if (data.low_stock > 0) {
                        alert(`Warning: ${data.low_stock} product(s) are low in stock!`);
                    }
                }
            });
    }
    
    // Check notifications every 30 minutes
    setInterval(checkNotifications, 300000);
</script>
</body>
</html>