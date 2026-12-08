    <!DOCTYPE html>
    <html lang="en">
        <?php


            require_once __DIR__ . '/includes/scripts/database.php';

            // step 1: connect to database
            // mysqli_connect() - just in a different file
            $connection = getConnection();

            $id = $_GET['id'] ?? null;

            if ($id === null) {
                // set the response code
                http_response_code(404);
                // exit out with an error and print it to the browser
                echo '<a href="index.php">Go home</a>';
                exit('Error! Project not found');
            }

            // step 2: run a query against our database
            $queryResult = mysqli_query($connection, 'SELECT * FROM projects WHERE id = ' . $id . ';');

            // get the project from the query
            // contrary to the other page, it's fine if we just load "everything", as "everything" should only
            // be one row.

            // 3. grab the single result
            $project = mysqli_fetch_assoc($queryResult);

            if (!$project) {
                http_response_code(404);
                echo '<a href="index.php">Go home</a><br>';
                exit('Error! Project not found');
            }

            // we could use $id, but if it was a different field on $project that we needed, we would grab instead
            // like this instead
            $projectId = $project['id'];

            $mediaResult = mysqli_query($connection, "SELECT * FROM media WHERE projects_id = " . $projectId . " AND media_type = 'image' ORDER BY sort_order;");

            $videoResult = mysqli_query($connection, "SELECT * FROM media WHERE projects_id = " . $projectId . " AND media_type = 'video' ORDER BY sort_order;");

            $video = mysqli_fetch_assoc($videoResult);

        ?>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css">
        <link href="css/grid.css" rel="stylesheet" type="text/css">
        <link href="css/main.css" rel="stylesheet" type="text/css">
        <script defer src="https://cdn.plyr.io/3.7.8/plyr.js"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis@latest/bundled/lenis.min.js"></script>
        <link rel="apple-touch-icon" sizes="180x180" href="favicon_io/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="favicon_io/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="favicon_io/favicon-16x16.png">
        <link rel="manifest" href="favicon_io/site.webmanifest">
        <script defer src="js/lenis.js"></script>
        <script defer src="js/main.js"></script>
        <title>ADL Designs: <?php echo htmlspecialchars($project['title']); ?></title>
    </head>

    <body>
        <header class="site-header">
            <h1 class="hidden">My project</h1>
            <div class="grid-con">
                <div class="col-span-1">
                    <object data="images/logo_adldesign_lime.svg" type="image/svg+xml" id="header-logo"></object>
                </div>
                <nav id="main-navigation" class="col-start-3 col-end-5 m-col-start-5 m-col-end-12 l-col-start-8 l-col-end-12">
                    <h2 class="visually-hidden">Main Navigation</h2>
                    <button id="menu-button"></button>
                    <div id="burger-con">
                        <ul id="nav-list">
                            <li><a href="index.php#home-hero">Home</a></li>
                            <li><a href="index.php#about-me">About</a></li>
                            <li><a href="index.php#case-studies">Projects</a></li>
                            <li><a href="index.php#abilities">Skills</a></li>
                            <li><a href="index.php#contact">Contact</a></li>
                        </ul>
                    </div>
                </nav>
            </div>
        </header>
        <main>
            
            <section class="grid-con" id="present">

                <div class="bento-box col-span-full m-col-span-3">
                    <h2 class="card-heading">
                        <?php echo $project['title']; ?>
                    </h2>
                    <p class="main-p">
                        <?php echo $project['description']; ?>
                    </p>
                </div>

                <div class="bento-box bento-img col-span-full m-col-span-9">
                    <img src="images/<?php echo $project['thumb']; ?>" alt="Project preview">
                </div>

                <div class="bento-box bento-green m-hidden m-col-span-3">
                    <h3 class="card-heading">
                        LET ME SHOW YOU MORE
                    </h3>
                    <object data="images/arrow-down-black.svg" type="image/svg+xml"></object>
                </div>

                <div class="bento-box col-span-full m-col-span-6">
                    <h2 class="card-heading">
                        ABOUT THIS PROJECT
                    </h2>
                    <p class="main-p">
                        <?php echo $project['description_1']; ?>
                    </p>
                </div>

                <div class="bento-box col-span-full m-col-span-3">
                    <h2 class="card-heading">
                        DISCIPLINES
                    </h2>
                    <ul class="skills-list">
                        <?php $tools = explode(',', $project['description_2'] ?? ''); ?>

                        <?php foreach ($tools as $tool) { ?>
                            <li><?php echo trim($tool); ?></li>
                        <?php } ?>
                    </ul>
                </div>

                <div class="bento-box col-span-full m-col-span-7">
                    <h2 class="card-heading">
                        CHALLENGES
                    </h2>
                    <p class="main-p">
                        <?php echo $project['description_3']; ?>
                    </p>
                </div>

                <?php $image = mysqli_fetch_assoc($mediaResult); ?>
                <?php if ($image) { ?>
                    <div class="bento-box bento-img col-span-full m-col-span-5">
                        <img src="images/<?php echo $image['media_url']; ?>" alt="Project image">
                    </div>
                <?php } ?>

                <?php $image = mysqli_fetch_assoc($mediaResult); ?>
                <?php if ($image) { ?>
                    <div class="bento-box bento-img col-span-full m-col-span-5">
                        <img src="images/<?php echo $image['media_url']; ?>" alt="Project image">
                    </div>
                <?php } ?>

                <div class="bento-box col-span-full m-col-span-7">
                    <h2 class="card-heading">
                        Process & Solutions
                    </h2>
                    <p class="main-p">
                        <?php echo $project['description_4']; ?>
                    </p>
                </div>

                <?php $image = mysqli_fetch_assoc($mediaResult); ?>
                <?php if ($image) { ?>
                    <div class="bento-box bento-img col-span-full m-col-span-6">
                        <img src="images/<?php echo $image['media_url']; ?>" alt="Project image">
                    </div>
                <?php } ?>

                <?php $image = mysqli_fetch_assoc($mediaResult); ?>
                <?php if ($image) { ?>
                    <div class="bento-box bento-img col-span-full m-col-span-6">
                        <img src="images/<?php echo $image['media_url']; ?>" alt="Project image">
                    </div>
                <?php } ?>

                <div class="bento-box col-span-full m-col-span-7">
                    <h2 class="card-heading">
                        FINAL OUTCOME
                    </h2>
                    <p class="main-p">
                        <?php echo $project['description_5']; ?>
                    </p>
                </div>

                <?php $image = mysqli_fetch_assoc($mediaResult); ?>
                <?php if ($image) { ?>
                    <div class="bento-box bento-img col-span-full m-col-span-5">
                        <img src="images/<?php echo $image['media_url']; ?>" alt="Project image">
                    </div>
                <?php } ?>

                <?php $image = mysqli_fetch_assoc($mediaResult); ?>
                <?php if ($image) { ?>
                    <div class="bento-box bento-img col-span-full m-col-span-7">
                        <img src="images/<?php echo $image['media_url']; ?>" alt="Project image">
                    </div>
                <?php } ?>

                <?php $image = mysqli_fetch_assoc($mediaResult); ?>
                <?php if ($image) { ?>
                    <div class="bento-box bento-img col-span-full m-col-span-5">
                        <img src="images/<?php echo $image['media_url']; ?>" alt="Project image">
                    </div>
                <?php } ?>

                <?php $image = mysqli_fetch_assoc($mediaResult); ?>
                <?php if ($image) { ?>
                    <div class="bento-box bento-img col-span-full m-col-span-7">
                        <img src="images/<?php echo $image['media_url']; ?>" alt="Project image">
                    </div>
                <?php } ?>

                <?php $image = mysqli_fetch_assoc($mediaResult); ?>
                <?php if ($image) { ?>
                    <div class="bento-box bento-img col-span-full m-col-span-5">
                        <img src="images/<?php echo $image['media_url']; ?>" alt="Project image">
                    </div>
                <?php } ?>

                <?php if ($video) { ?>
                    <div class="bento-box bento-img col-span-full">
                        <video controls class="player">
                            <source src="images/<?php echo $video['media_url']; ?>" type="video/mp4">
                        </video>
                    </div>
                <?php } ?>

            </section>

            <section class="grid-con" id="contact">
                <h2 class="contact-heading col-span-full">
                    Ready to discuss your <span class="green-text">awesome</span> project?
                </h2>
                
                <form method="post" action="email.php" class="col-span-full m-col-start-1 m-col-end-7 contact-form">
                    <input type="text" name="name" id="fname" class="field" placeholder="Your Name">
                    <input type="email" name="email" id="email" class="field" placeholder="Your Email">
                    <textarea name="details" id="details" class="field" placeholder="What would you like to discuss?"></textarea>
                    <input type="submit" name="submit" id="submit" class="submit-button" value="Send!">
                </form>
                <div class="m-col-start-8 m-col-end-13">
                    <object data="images/logo_adldesign_lime.svg" type="image/svg+xml" class="m-hidden" id="contact-logo"></object>
                </div>
            </section>
        </main>
        <footer class="site-footer">
            <h3 class="hidden">Website Footer</h3>
            <div class="grid-con">
                <div class="col-span-full" id="copyright">
                    <object data="images/logo_adldesign_lime.svg" type="image/svg+xml" id="footer-logo"></object>
                    <p>2026 Copyright © Adil Yantizhanov</p>
                    <a class="main-button" href="work.php?id=<?php echo ($project['id']); ?>">Back to the top</a>
                </div>
            </div>
        </footer>
    </body>
    </html>

