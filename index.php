    <!DOCTYPE html>
    <html lang="en">
    <?php

        require_once __DIR__ . '/includes/scripts/database.php';

        $connection = getConnection();

        $queryResult = mysqli_query($connection, 'SELECT * FROM projects;');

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
        <title>ADL Designs: Portfolio</title>
    </head>

    <body>
        <header class="site-header">
            <h1 class="hidden">Welcome to my portfolio website</h1>
            <div class="grid-con">
                <div class="col-span-1">
                    <object data="images/logo_adldesign_lime.svg" type="image/svg+xml" id="header-logo"></object>
                </div>
                <nav id="main-navigation" class="col-start-3 col-end-5 m-col-start-5 m-col-end-12 l-col-start-8 l-col-end-12">
                    <h2 class="visually-hidden">Main Navigation</h2>
                    <button id="menu-button"></button>
                    <div id="burger-con">
                        <ul id="nav-list">
                            <li><a href="#home-hero">Home</a></li>
                            <li><a href="#about-me">About</a></li>
                            <li><a href="#case-studies">Projects</a></li>
                            <li><a href="#abilities">Skills</a></li>
                                <li><a href="#contact">Contact</a></li>
                        </ul>
                    </div>
                </nav>
            </div>
        </header>
        <main>
            <section class="grid-con" id="home-hero">
                <div class="hero-div col-span-full m-col-span-5">
                    <h2 class="section-heading">Hi!<br><span class="green-text">My name is Adil</span></h2>
                    <p class="main-p">UI & UX<br>
                        Motion & 3D<br>
                        Graphic Design
                    </p>
                    <a class="main-button" href="#">Learn more about me</a>
                </div>
                <div class="my-pic m-col-span-7">
                    <img src="#" alt="">
                </div>
            </section>
            <section class="grid-con" id="about-me">
                <div class="col-span-full m-col-span-4">
                    <div class="bento-box bento-grey">
                        <h3 class="card-heading">
                            ABOUT ME
                        </h3>
                        <p class="main-p">I'm a designer from Almaty, Kazakhstan, currently based in London, Ontario. I study Interactive Media Design at Fanshawe College, where I've had the chance to work across different areas of design and discover what I'm good at.
                            Outside of design, music is one of my biggest interests. I have a background in musical performance, and I'm particularly interested in how sound and visuals work together. Having grown up in Kazakhstan and moved to Canada, I've also had the opportunity to experience different cultures and ways of life.
                        </p>
                    </div>
                </div>
                <div class="col-span-full m-col-span-4">
                    <div class="bento-box bento-green">
                        <h3 class="card-heading">
                            WHAT I DO
                        </h3>
                        <p class="main-p">
                            I'm most proficient in motion design, UI, and graphic design. I especially enjoy working with animation and typography. My experience also extends to 3D modelling, video production, and front-end development, which gives me more freedom when working on a project.
                        </p>
                    </div>
                    <div class="bento-box bento-img">
                        <img src="images/guitar.jpg" alt="guy with a guitar">
                    </div>
                </div>
                <div class="col-span-4">
                    <div class="bento-box">
                        <h3 class="card-heading green-text">
                            CHECK MY MUSIC OUT:
                        </h3>
                        <div class="bento-icons">
                            <div class="bento-box bento-icon" id="notes">
                                <object data="images/notes-icon.svg" type="image/svg+xml"></object>
                            </div>
                            <button type="button" class="bento-box bento-icon" id="play" aria-label="Play or pause music">
                                <img src="images/play-icon.svg" alt="">
                            </button>
                        </div>
                    </div>
                    <div class="bento-box bento-green">
                        <h3 class="card-heading">
                            HOW I DO
                        </h3>
                        <p class="main-p">
                            I pay a lot of attention to the small details. I like experimenting with composition, colour, and movement without limiting myself to a particular style. Sometimes the simplest idea works best, and sometimes it takes a fair amount of trial and error to get things right.
                        </p>
                    </div>
                </div>
            </section>
            <section class="grid-con" id="video">
                <div class="col-span-full">
                    <video controls class="player">
                        <source src="video/main-comp_2.webm" type="video/webm"> 
                        <source src="video/main-comp_2.mp4" type="video/mp4">
                        Your browser does not support video tag
                    </video>
                </div>
                <p class="hidden">A collection of my creative work, featuring graphic design,
                    motion graphics, 3D visuals, and digital projects. A quick look at my skills, style, and approach to design.</p>
            </section>
            <section id="case-studies">
                <div class="grid-con">
                    <h2 class="section-heading col-span-full">
                        SPECIAL WORKS
                    </h2>
                </div>
                <?php while ($project = mysqli_fetch_array($queryResult)): ?>

                    <div class="grid-con">
                        <img src="images/<?php echo htmlspecialchars($project['thumb']); ?>"
                            alt="Project preview"
                            class="case-img col-span-full m-col-span-9">

                        <div class="bento-box cs-bento col-span-full m-col-start-10 m-col-span-3">
                            <h3 class="card-heading">
                                <?php echo htmlspecialchars($project['title']); ?>
                            </h3>

                            <p class="main-p">
                                <?php echo htmlspecialchars($project['description']); ?>
                            </p>

                            <div class="card-button">
                                <a href="work.php?id=<?php echo $project['id']; ?>">
                                    CHECK IT OUT
                                </a>
                                <object data="images/arrow.svg" type="image/svg+xml"></object>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            </section>
            <section class="grid-con" id="abilities">
                <h2 class="section-heading col-span-full">
                    WHAT I AM CAPABLE OF
                </h2>
                <div class="bento-box skill-bento col-span-full m-col-span-3">
                    <object data="images/motion-icon.svg" type="image/svg+xml"></object>
                    <h3 class="card-heading">
                        MOTION DESIGN
                    </h3>
                    <ul class="skills-list">
                        <li>Adobe Premier Pro</li>
                        <li>Adobe After Effects</li>
                        <li>Maxon Cinema4D</li>
                        <li>CapCut</li>
                    </ul>
                </div>
                <div class="bento-box skill-bento col-span-full m-col-span-3">
                    <object data="images/ui-icon.svg" type="image/svg+xml"></object>
                    <h3 class="card-heading">
                        UI/UX Design
                    </h3>
                    <ul class="skills-list">
                        <li>Figma</li>
                        <li>FigJam</li>
                    </ul>
                </div>
                <div class="bento-box skill-bento col-span-full m-col-span-3">
                    <object data="images/code-icon.svg" type="image/svg+xml"></object>
                    <h3 class="card-heading">
                        FRONT-END
                    </h3>
                    <ul class="skills-list">
                        <li>HTML</li>
                        <li>CSS</li>
                        <li>JavaScript</li>
                    </ul>
                </div>
                <div class="bento-box skill-bento col-span-full m-col-span-3">
                    <object data="images/pentool-icon.svg" type="image/svg+xml"></object>
                    <h3 class="card-heading">
                        GRAPHIC DESIGN
                    </h3>
                    <ul class="skills-list">
                        <li>Adobe Photoshop</li>
                        <li>Adobe Illustrator</li>
                        <li>Adobe InDesign</li>
                    </ul>
                </div>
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
                    <a class="main-button" href="index.php">Back to the top</a>
                </div>
            </div>
        </footer>
    </body>
    </html>

