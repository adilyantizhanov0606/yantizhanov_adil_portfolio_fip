    <!DOCTYPE html>
    <html lang="en">
        <?php
            require_once('includes/connect.php');

            $stmt = $connect->prepare("SELECT * FROM projects");

            $stmt->execute();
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
        <script defer src="js/lenis.js"></script>
        <script defer src="js/main.js"></script>
        <title>ADL Designs: Project</title>
    </head>

    <body>
        <header class="site-header">
            <h1 class="hidden">This is my project</h1>
            <div class="grid-con">
                <div class="col-span-1">
                    <object data="images/logo_adldesign_lime.svg" type="image/svg+xml" id="header-logo"></object>
                </div>
            </div>

        </header>
        <main>
            
            <section class="grid-con" id="present">
                <div class="bento-box col-span-full m-col-span-3">
                    <h2 class="card-heading">
                        ZIMA REBRANDING
                    </h2>
                    <p class="main-p">
                        A rebranding concept for ZIMA alcoholic beverage brand. Combining bold typography, a black and gold colour palette, and 3D visuals to create a modern and premium brand identity.
                    </p>
                </div>
                <div class="bento-box bento-img col-span-full m-col-span-9">
                    <img src="images/zima/zima-preview.jpg" alt="zima preview">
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
                        A conceptual rebrand of ZIMA with a focus on giving the beverage a more modern, premium look. Bold typography and a black and gold colour palette form the foundation of the new identity. The project also explores 3D product visualization, bringing the redesigned packaging to life through lighting, materials and composition.
                    </p>
                </div>
                <div class="bento-box col-span-full m-col-span-3">
                    <h2 class="card-heading">
                        DISCIPLINES
                    </h2>
                    <ul class="skills-list">
                        <li>Adobe Premier Pro</li>
                        <li>Adobe After Effects</li>
                        <li>Maxon Cinema4D</li>
                        <li>CapCut</li>
                    </ul>
                </div>
                <div class="bento-box col-span-full m-col-span-7">
                    <h2 class="card-heading">
                        CHALLENGES
                    </h2>
                    <p class="main-p">
                        The main challenge was to create a distinctive premium identity while keeping the design minimal. I wanted the brand to communicate a sense of coldness and refinement without relying on conventional winter imagery. Another challenge was maintaining visual consistency across three product variations, packaging, promotional materials and the website.
                    </p>
                </div>
                <div class="bento-box bento-img col-span-full m-col-span-5">
                    <img src="images/zima/zima-1.jpg" alt="zima preview">
                </div>
                <div class="bento-box bento-img col-span-full m-col-span-5">
                    <img src="images/zima/zima-pr-1.jpg" alt="zima preview">
                </div>
                <div class="bento-box col-span-full m-col-span-7">
                    <h2 class="card-heading">
                        Process & Solutions
                    </h2>
                    <p class="main-p">
                        Once the branding was established, I moved on to Cinema 4D, where I worked on the bottle models, materials and lighting. I also experimented with different camera angles and compositions for the promotional renders. The website followed the same visual style as the packaging.
                    </p>
                </div>
                <div class="bento-box bento-img col-span-full m-col-span-6">
                    <img src="images/zima/zima-pr-2.jpg" alt="zima preview">
                </div>
                <div class="bento-box bento-img col-span-full m-col-span-6">
                    <img src="images/zima/zima-pr-3.jpg" alt="zima preview">
                </div>
                <div class="bento-box col-span-full m-col-span-7">
                    <h2 class="card-heading">
                        FINAL OUTCOME
                    </h2>
                    <p class="main-p">
                        The final project includes a redesigned brand identity, three beverage variations, promotional renders and a website. I'm particularly happy with how the packaging and 3D renders turned out.                 
                    </p>
                </div>
                <div class="bento-box bento-img col-span-full m-col-span-5">
                    <img src="images/zima/zima-b-1.jpg" alt="zima preview">
                </div>
                <div class="bento-box bento-img col-span-full m-col-span-7">
                    <img src="images/zima/zima-b-2.jpg" alt="zima preview">
                </div>
                <div class="bento-box bento-img col-span-full m-col-span-5">
                    <img src="images/zima/zima-b-3.jpg" alt="zima preview">
                </div>
                <div class="bento-box bento-img col-span-full m-col-span-7">
                    <img src="images/zima/zima-wf-1.jpg" alt="zima preview">
                </div>
                <div class="bento-box bento-img col-span-full m-col-span-5">
                    <img src="images/zima/zima-wf-2.jpg" alt="zima preview">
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
    </body>
    </html>

