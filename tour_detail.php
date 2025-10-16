<?php
include 'header.php';
include 'config.php';

// Get tour ID from URL
$tour_id = $_GET['id'] ?? 0;

// Get tour data
$tour = getTourById($tour_id);

if (!$tour) {
    echo '<div class="container"><div class="tour-detail-container"><p>Tour not found.</p></div></div>';
    include 'footer.php';
    exit;
}
?>

<div class="container">
    <div class="tour-detail-container">
        <a href="index.php" class="back-button">← Back to Home</a>
        
        <div class="tour-header">
            <h1 class="tour-title"><?php echo htmlspecialchars($tour['name']); ?></h1>
            <p class="tour-location">📍 <?php echo htmlspecialchars($tour['location']); ?></p>
        </div>

        <div class="tour-content">
            <div class="tour-main">
                <h2>About This Tour</h2>
                <p><?php echo nl2br(htmlspecialchars($tour['detailed_description'])); ?></p>

                <?php if($tour['activities']): ?>
                <h3>Activities</h3>
                <p><?php echo htmlspecialchars($tour['activities']); ?></p>
                <?php endif; ?>

                <?php if($tour['facilities']): ?>
                <h3>Facilities</h3>
                <p><?php echo htmlspecialchars($tour['facilities']); ?></p>
                <?php endif; ?>
            </div>

            <div class="tour-sidebar">
                <div class="info-card">
                    <h3>Tour Information</h3>
                    <div class="info-item">
                        <span class="info-label">Duration:</span>
                        <span class="info-value"><?php echo htmlspecialchars($tour['duration']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Best Time to Visit:</span>
                        <span class="info-value"><?php echo htmlspecialchars($tour['best_time_to_visit']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Difficulty:</span>
                        <span class="info-value difficulty-<?php echo htmlspecialchars($tour['difficulty_level']); ?>">
                            <?php echo ucfirst(htmlspecialchars($tour['difficulty_level'])); ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Location:</span>
                        <span class="info-value"><?php echo htmlspecialchars($tour['location']); ?></span>
                    </div>
                </div>

                <div class="info-card">
                    <h3>Quick Facts</h3>
                    <p>This tour is perfect for <?php 
                        switch($tour['difficulty_level']) {
                            case 'easy': echo 'beginners and families'; break;
                            case 'moderate': echo 'adventurous travelers'; break;
                            case 'difficult': echo 'experienced adventurers'; break;
                            default: echo 'all types of travelers';
                        }
                    ?>.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>