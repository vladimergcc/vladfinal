<?php include 'components/header.php'; ?>

<?php

$projects = [

    [
        "title" => "BON Hotels",
        "image" => "assets/BonHotel.png",
        "description" => "Responsive hotel website built with HTML and CSS.",
        "github" => "https://github.com/Bakuri777/20-21-homework"
    ],

    [
        "title" => "Lux Ventus",
        "image" => "assets/LuxVentus.png",
        "description" => "Fashion magazine website with modern responsive layout.",
        "github" => "https://github.com/Bakuri777/Group-project"
    ],

    [
        "title" => "Mico Hospital",
        "image" => "assets/Hospital.png",
        "description" => "Dynamic PHP hospital website using reusable components.",
        "github" => "https://github.com/Bakuri777/PHP-group-project"
    ]

];

?>

<section class="projects-page">

    <h1>My Projects</h1>

    <div class="projects-container">

        <?php foreach($projects as $project): ?>

            <div class="project-card">

                <img src="<?php echo $project['image']; ?>"
                     alt="<?php echo $project['title']; ?>">

                <h3><?php echo $project['title']; ?></h3>

                <p><?php echo $project['description']; ?></p>

                <a href="<?php echo $project['github']; ?>"
                   class="project-btn"
                   target="_blank">
                    GitHub
                </a>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<?php include 'components/footer.php'; ?>