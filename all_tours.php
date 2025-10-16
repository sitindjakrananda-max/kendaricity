<?php
include 'header.php';
include 'config.php';

// Get all tours
$all_tours = getAllTours();
?>

<div class="container">
    <h1 class="page-title">All Tours in Kendari</h1>
    
    <div class="tours-grid">
        <?php if($all_tours): ?>
            <?php foreach($all_tours as $tour): ?>
            <div class="tour-card">
                <div class="tour-card-header">
                    <div class="tour-card-number"><?php echo $tour['tour_number']; ?></div>
                    <h3><?php echo htmlspecialchars($tour['name']); ?></h3>
                </div>
                <div class="tour-card-body">
                    <p class="tour-card-location">📍 <?php echo htmlspecialchars($tour['location']); ?></p>
                    <p class="tour-card-description">
                        <?php 
                        $description = $tour['description'] ?: $tour['detailed_description'];
                        echo htmlspecialchars(substr($description, 0, 120)) . '...'; 
                        ?>
                    </p>
                    <div class="info-item">
                        <span class="info-label">Duration:</span>
                        <span class="info-value"><?php echo htmlspecialchars($tour['duration']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Difficulty:</span>
                        <span class="info-value difficulty-<?php echo htmlspecialchars($tour['difficulty_level']); ?>">
                            <?php echo ucfirst(htmlspecialchars($tour['difficulty_level'])); ?>
                        </span>
                    </div>
                    <a href="tour-detail.php?id=<?php echo $tour['id']; ?>" class="tour-card-link">
                        View Details
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No tours available at the moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>