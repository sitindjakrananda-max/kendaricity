<?php
include 'header.php';

// Get data from database
$island_info = getIslandInfo();
$popular_tours = getAllTours(3); // Ambil 3 tour pertama untuk popular
?>

<div class="container">
    <div class="main-content">
        <div class="content-left">
            <?php if($island_info): ?>
            <h2><?php echo htmlspecialchars($island_info['title']); ?></h2>
            <p><?php echo htmlspecialchars($island_info['description']); ?></p>
            
            <div class="highlight">
                <p><?php echo htmlspecialchars($island_info['highlight']); ?></p>
            </div>
            <?php else: ?>
            <p>Information not available.</p>
            <?php endif; ?>
        </div>
        
        <div class="content-right">
            <h2>POPULAR TOURS</h2>
            <ul class="tour-list">
                <?php if($popular_tours): ?>
                    <?php foreach($popular_tours as $tour): ?>
                    <li>
                        <span class="tour-number"><?php echo htmlspecialchars($tour['tour_number']); ?></span>
                        <a href="tour-detail.php?id=<?php echo $tour['id']; ?>" class="tour-link">
                            <?php echo htmlspecialchars($tour['name']); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>No tours available.</li>
                <?php endif; ?>
            </ul>
            <a href="all-tours.php" class="see-more">See More ></a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>