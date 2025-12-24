<?php
require_once 'config/config.php';
require_once 'includes/session.php';
require_once 'classes/Database.php';
require_once 'classes/DrivingExperience.php';

$drivingExp = new DrivingExperience();
$recentExperiences = array_slice($drivingExp->getAll(), 0, 5);
$totalKm = $drivingExp->getTotalKilometers();

$successMessage = getSuccessMessage();
$errorMessage = getErrorMessage();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Track and manage your driving experiences with detailed statistics and insights">
    <title><?php echo APP_NAME; ?> - Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            <?php if ($successMessage): ?>
                <section class="alert alert-success">
                    <?php echo htmlspecialchars($successMessage); ?>
                </section>
            <?php endif; ?>

            <?php if ($errorMessage): ?>
                <section class="alert alert-error">
                    <?php echo htmlspecialchars($errorMessage); ?>
                </section>
            <?php endif; ?>

            <section class="stats-grid">
                <article class="stat-card">
                    <h3>Total Distance</h3>
                    <div class="value"><?php echo number_format($totalKm, 1); ?></div>
                    <div class="label">Kilometers</div>
                </article>
                <article class="stat-card" style="background: linear-gradient(135deg, #10b981, #34d399);">
                    <h3>Total Trips</h3>
                    <div class="value"><?php echo count($drivingExp->getAll()); ?></div>
                    <div class="label">Experiences</div>
                </article>
                <article class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                    <h3>Average Distance</h3>
                    <div class="value">
                        <?php
                        $total = count($drivingExp->getAll());
                        echo $total > 0 ? number_format($totalKm / $total, 1) : '0.0';
                        ?>
                    </div>
                    <div class="label">Kilometers per trip</div>
                </article>
            </section>

            <section>
                <h2 style="margin-bottom: 1.5rem; color: var(--text-primary);">Recent Driving Experiences</h2>

                <?php if (empty($recentExperiences)): ?>
                    <p style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                        No driving experiences recorded yet. <a href="add_experience.php"
                            style="color: var(--primary-color); font-weight: 600;">Add your first experience</a>
                    </p>
                <?php else: ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Distance</th>
                                    <th>Weather</th>
                                    <th>Road Type</th>
                                    <th>Traffic</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentExperiences as $exp): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($exp['experience_date'])); ?></td>
                                        <td>
                                            <?php
                                            echo date('H:i', strtotime($exp['start_time'])) . ' - ' .
                                                date('H:i', strtotime($exp['end_time']));
                                            ?>
                                        </td>
                                        <td><strong><?php echo number_format($exp['kilometers'], 1); ?> km</strong></td>
                                        <td><?php echo htmlspecialchars($exp['weather_name']); ?></td>
                                        <td><?php echo htmlspecialchars($exp['road_type_name']); ?></td>
                                        <td><?php echo htmlspecialchars($exp['traffic_level_name']); ?></td>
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
                        <?php foreach ($recentExperiences as $exp): ?>
                            <article class="experience-card">
                                <h4><?php echo date('M d, Y', strtotime($exp['experience_date'])); ?></h4>
                                <div class="detail">
                                    <strong>Time:</strong>
                                    <span>
                                        <?php
                                        echo date('H:i', strtotime($exp['start_time'])) . ' - ' .
                                            date('H:i', strtotime($exp['end_time']));
                                        ?>
                                    </span>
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

    <script src="js/main.js"></script>
</body>

</html>