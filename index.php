<?php
include 'header.php';

// Data untuk bagian konten utama
$island_info = [
    'title' => 'Explored Labengki Island',
    'description' => 'Labengki Island is one of the tours located in Kendari, Southeast Sulawesi. In this place, it offers interesting and very beautiful natural scenery with the color of the sea water, turquoise blue and turquoise green.',
    'highlight' => 'In the waters of Labengki Island, lives the second largest clam species in the world, namely Kirna, a giant clam whose width can reach 50 cm.'
];

// Data untuk popular tours
$popular_tours = [
    ['number' => 1, 'name' => 'Waterfall Moramo'],
    ['number' => 2, 'name' => 'Bokori Island'],
    ['number' => 3, 'name' => 'Mosque Al-Alam']
];
?>

<div class="container">
    <div class="main-content">
        <div class="content-left">
            <h2><?php echo $island_info['title']; ?></h2>
            <p><?php echo $island_info['description']; ?></p>
            
            <div class="highlight">
                <p><?php echo $island_info['highlight']; ?></p>
            </div>
        </div>
        
        <div class="content-right">
            <h2>POPULAR TOURS</h2>
            <ul class="tour-list">
                <?php foreach($popular_tours as $tour): ?>
                <li>
                    <span class="tour-number"><?php echo $tour['number']; ?></span>
                    <span><?php echo $tour['name']; ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <a href="#" class="see-more">See More ></a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>