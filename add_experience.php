<?php
require_once 'config/config.php';
require_once 'includes/session.php';
require_once 'classes/Database.php';
require_once 'classes/Weather.php';
require_once 'classes/RoadType.php';
require_once 'classes/TrafficLevel.php';
require_once 'classes/Maneuver.php';

$weather = new Weather();
$roadType = new RoadType();
$trafficLevel = new TrafficLevel();
$maneuver = new Maneuver();

$weatherConditions = $weather->getAll();
$roadTypes = $roadType->getAll();
$trafficLevels = $trafficLevel->getAll();
$maneuvers = $maneuver->getAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Add a new driving experience to track your journey">
    <title>Add Driving Experience - <?php echo APP_NAME; ?></title>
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
            <h2 style="margin-bottom: 1.5rem; color: var(--text-primary);">Add New Driving Experience</h2>

            <form id="experienceForm" action="save_experience.php" method="POST">
                <section class="form-grid">
                    <div class="form-group">
                        <label for="experience_date">Date *</label>
                        <input type="date" id="experience_date" name="experience_date" required
                            max="<?php echo date('Y-m-d'); ?>" placeholder="Select date">
                    </div>

                    <div class="form-group">
                        <label for="start_time">Start Time *</label>
                        <input type="time" id="start_time" name="start_time" required placeholder="Select start time">
                    </div>

                    <div class="form-group">
                        <label for="end_time">End Time *</label>
                        <input type="time" id="end_time" name="end_time" required placeholder="Select end time">
                    </div>

                    <div class="form-group">
                        <label for="kilometers">Distance (km) *</label>
                        <input type="number" id="kilometers" name="kilometers" required min="0.1" step="0.1"
                            placeholder="Enter distance in kilometers">
                    </div>

                    <div class="form-group">
                        <label for="weather_id">Weather Condition *</label>
                        <select id="weather_id" name="weather_id" required>
                            <option value="">Select weather condition</option>
                            <?php foreach ($weatherConditions as $w): ?>
                                <option value="<?php echo $w['id']; ?>">
                                    <?php echo htmlspecialchars($w['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="road_type_id">Road Type *</label>
                        <select id="road_type_id" name="road_type_id" required>
                            <option value="">Select road type</option>
                            <?php foreach ($roadTypes as $rt): ?>
                                <option value="<?php echo $rt['id']; ?>">
                                    <?php echo htmlspecialchars($rt['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="traffic_level_id">Traffic Level *</label>
                        <select id="traffic_level_id" name="traffic_level_id" required>
                            <option value="">Select traffic level</option>
                            <?php foreach ($trafficLevels as $tl): ?>
                                <option value="<?php echo $tl['id']; ?>">
                                    <?php echo htmlspecialchars($tl['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="notes">Notes (Optional)</label>
                        <textarea id="notes" name="notes"
                            placeholder="Add any additional notes about your driving experience..."></textarea>
                    </div>
                </section>

                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <button type="submit" class="btn btn-secondary">Save Experience</button>
                    <a href="index.php" class="btn btn-primary">Cancel</a>
                </div>
            </form>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
        </footer>
    </div>

    <script src="js/main.js"></script>
</body>

</html>