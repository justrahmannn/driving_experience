<?php
require_once 'config/config.php';
require_once 'includes/session.php';
require_once 'classes/Database.php';
require_once 'classes/DrivingExperience.php';
require_once 'classes/Weather.php';

$drivingExp = new DrivingExperience();
$weather = new Weather();

$startDate = $_GET['start_date'] ?? null;
$endDate = $_GET['end_date'] ?? null;
$weatherId = $_GET['weather_id'] ?? null;

if ($startDate || $endDate || $weatherId) {
    $experiences = $drivingExp->getFiltered($startDate, $endDate, $weatherId);
} else {
    $experiences = $drivingExp->getAll();
}

$totalKm = $drivingExp->getTotalKilometers();
$weatherConditions = $weather->getAll();
$monthlyStats = $drivingExp->getStatsByMonth();
$weatherStats = $drivingExp->getStatsByWeather();

$monthlyLabels = [];
$monthlyValues = [];
foreach ($monthlyStats as $stat) {
    $monthlyLabels[] = date('M Y', strtotime($stat['month'] . '-01'));
    $monthlyValues[] = (float) $stat['total_km'];
}

$weatherLabels = [];
$weatherValues = [];
foreach ($weatherStats as $stat) {
    $weatherLabels[] = $stat['weather_name'];
    $weatherValues[] = (float) $stat['total_km'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="View comprehensive dashboard with statistics and analytics of your driving experiences">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>🚗 <?php echo APP_NAME; ?></h1>
            <nav>
                <a href="index.php" class="btn btn-primary">Home</a>
                <a href="add_experience.php" class="btn btn-secondary">Add Experience</a>
                <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
            </nav>
        </header>

        <main>
            <h2 style="margin-bottom: 1.5rem; color: var(--text-primary);">Dashboard & Analytics</h2>

            <section class="stats-grid">
                <article class="stat-card">
                    <h3>Total Distance</h3>
                    <div class="value"><?php echo number_format($totalKm, 1); ?></div>
                    <div class="label">Kilometers</div>
                </article>
                <article class="stat-card" style="background: linear-gradient(135deg, #10b981, #34d399);">
                    <h3>Total Trips</h3>
                    <div class="value"><?php echo count($experiences); ?></div>
                    <div class="label">Experiences</div>
                </article>
                <article class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                    <h3>Average Distance</h3>
                    <div class="value">
                        <?php
                        $total = count($experiences);
                        echo $total > 0 ? number_format($totalKm / $total, 1) : '0.0';
                        ?>
                    </div>
                    <div class="label">Kilometers per trip</div>
                </article>
            </section>

            <section class="filters">
                <h3>Filter Experiences</h3>
                <form id="filterForm" method="GET" action="dashboard.php">
                    <div class="filter-grid">
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" id="start_date" name="start_date"
                                value="<?php echo htmlspecialchars($startDate ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" id="end_date" name="end_date"
                                value="<?php echo htmlspecialchars($endDate ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="weather_filter">Weather</label>
                            <select id="weather_filter" name="weather_id">
                                <option value="">All Weather</option>
                                <?php foreach ($weatherConditions as $w): ?>
                                    <option value="<?php echo $w['id']; ?>" <?php echo ($w['id'] == $weatherId) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($w['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Apply Filters</button>
                        </div>
                    </div>
                </form>
            </section>

            <section class="charts-grid">
                <article class="chart-container">
                    <h3>Monthly Distance Trend</h3>
                    <canvas id="monthlyChart"></canvas>
                </article>
                <article class="chart-container">
                    <h3>Distance by Weather Condition</h3>
                    <canvas id="weatherChart"></canvas>
                </article>
            </section>

            <section>
                <h3 style="margin-bottom: 1.5rem; color: var(--text-primary);">All Driving Experiences</h3>

                <?php if (empty($experiences)): ?>
                    <p style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                        No driving experiences found. <a href="add_experience.php"
                            style="color: var(--primary-color); font-weight: 600;">Add your first experience</a>
                    </p>
                <?php else: ?>
                    <div class="table-container">
                        <table id="experiencesTable">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Distance (km)</th>
                                    <th>Weather</th>
                                    <th>Road Type</th>
                                    <th>Traffic</th>
                                    <th>Notes</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($experiences as $exp): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($exp['experience_date'])); ?></td>
                                        <td><?php echo date('H:i', strtotime($exp['start_time'])); ?></td>
                                        <td><?php echo date('H:i', strtotime($exp['end_time'])); ?></td>
                                        <td><strong><?php echo number_format($exp['kilometers'], 1); ?></strong></td>
                                        <td><?php echo htmlspecialchars($exp['weather_name']); ?></td>
                                        <td><?php echo htmlspecialchars($exp['road_type_name']); ?></td>
                                        <td><?php echo htmlspecialchars($exp['traffic_level_name']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($exp['notes'] ?? '', 0, 50)); ?><?php echo strlen($exp['notes'] ?? '') > 50 ? '...' : ''; ?>
                                        </td>
                                        <td class="actions">
                                            <a href="edit_experience.php?id=<?php echo $exp['id']; ?>"
                                                class="btn btn-primary btn-small">Edit</a>
                                            <a href="delete_experience.php?id=<?php echo $exp['id']; ?>"
                                                class="btn btn-danger btn-small delete-btn">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="experience-cards" style="display: none;">
                        <?php foreach ($experiences as $exp): ?>
                            <article class="experience-card">
                                <h4><?php echo date('M d, Y', strtotime($exp['experience_date'])); ?></h4>
                                <div class="detail">
                                    <strong>Start Time:</strong>
                                    <span><?php echo date('H:i', strtotime($exp['start_time'])); ?></span>
                                </div>
                                <div class="detail">
                                    <strong>End Time:</strong>
                                    <span><?php echo date('H:i', strtotime($exp['end_time'])); ?></span>
                                </div>
                                <div class="detail">
                                    <strong>Distance:</strong>
                                    <span><?php echo number_format($exp['kilometers'], 1); ?> km</span>
                                </div>
                                <div class="detail">
                                    <strong>Weather:</strong>
                                    <span><?php echo htmlspecialchars($exp['weather_name']); ?></span>
                                </div>
                                <div class="detail">
                                    <strong>Road Type:</strong>
                                    <span><?php echo htmlspecialchars($exp['road_type_name']); ?></span>
                                </div>
                                <div class="detail">
                                    <strong>Traffic:</strong>
                                    <span><?php echo htmlspecialchars($exp['traffic_level_name']); ?></span>
                                </div>
                                <?php if (!empty($exp['notes'])): ?>
                                    <div class="detail">
                                        <strong>Notes:</strong>
                                        <span><?php echo htmlspecialchars($exp['notes']); ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="actions">
                                    <a href="edit_experience.php?id=<?php echo $exp['id']; ?>"
                                        class="btn btn-primary btn-small">Edit</a>
                                    <a href="delete_experience.php?id=<?php echo $exp['id']; ?>"
                                        class="btn btn-danger btn-small delete-btn">Delete</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        const monthlyData = {
            labels: <?php echo json_encode($monthlyLabels); ?>,
            values: <?php echo json_encode($monthlyValues); ?>
        };

        const weatherData = {
            labels: <?php echo json_encode($weatherLabels); ?>,
            values: <?php echo json_encode($weatherValues); ?>
        };

        initCharts(monthlyData, weatherData);
    </script>
</body>

</html>