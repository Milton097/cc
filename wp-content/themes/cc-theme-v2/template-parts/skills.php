<?php
/*
Template Name: skills
*/
?>
<?php  get_header();?>


<body class="glassEffect_colors">
    <div class="pageGrid glassPink_layer">
        <!-- Main section of the page -->
        <main>
            <section id="m1">
                <!-- logo and menu -->
                <div class="customGrid m-sm-single dashboard_bglayer1" style="--grid:0.2fr 3fr ">
                    <div class="inner-flex-col n0-i1 flex-around center">
                        <!-- Logo -->
                        <div class="inner n1-i1 logo">
                            <a href="<?php echo home_url(); ?>">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/hhc-logo.png" alt="Home">
                            </a>                        
                        </div>
                        <!-- Menu bar -->
                        <div class="inner-flex-col menu_bar ">
                            <!-- Added text_follow class and data-text attribute -->
                            <a href="<?php echo home_url();?>">
                                <div class="inner n1-i2 Home_logo text_follow" data-text="Home">
                                    <img src="<?php echo get_template_directory_uri();?>/img/Home-1.png" alt="">
                                </div>
                            </a>
                            <a href="/practice" class="inner n1-i3 Course_logo text_follow"
                                data-text="Courses">
                                <img src="<?php echo get_template_directory_uri();?>/img/practice-1.png" alt="">
                            </a>
                            <div class="inner n1-i4 Skills_logo text_follow" data-text="Skills">
                                <img src="<?php echo get_template_directory_uri();?>/img/skills.png" alt="">
                            </div>
                            <a href="/projects" class="inner n1-i4 Project_logo text_follow" data-text="Projects">
                                <img src="<?php echo get_template_directory_uri();?>/img/project-1.png" alt="">
                            </a>
                        </div>
                        <!-- Logout button -->
                        <div class="inner n1-i4 log-out_logo text_follow" data-text="Log Out">
                        <a id="logoutButton" href="<?php echo wp_logout_url(home_url()); ?>"><img src="<?php echo get_template_directory_uri();?>/img/log-out.png" alt=""></a>                        </div>
                    </div>
                    <!-- Dashboard content -->
                    <div class="inner n0-i2 dashboard_bglayer2 ">
       
                        <div class="inner-flex n1-i1 user_profile flex-between center center-x-flex center-y-all">
                            <!-- Back button and page title -->
                            <div class="inner-flex center center-y-all gp-sm n2-i2 ">
                                <a href="<?php echo home_url() ?>">
                                    <i class="fa-solid fa-arrow-left"></i>
                                </a>
                                <h1>Creative Coding</h1>
                                <h1>/</h1>
                                <h1>Skills</h1>
                        
                            </div>
                            <!-- User button -->
                            <button id="student-name"><img src="<?php echo get_template_directory_uri();?>/img/user.svg" alt="" width="30px">  <?php
    // Get current user object
    $current_user = wp_get_current_user();
    
    // Check if the user is logged in and has a display name
    if ( $current_user->exists() ) {
        echo esc_html( $current_user->display_name ); // Display user's display name
    } else {
        echo 'Guest'; // Fallback if no user is logged in
    }
    ?> </button>
                        </div>

                        <!-- Course categories and levels -->
                        <div class="simpleGrid n2-i2 Skills " style="--grid:1fr">
                            <div id="skillsContainer" class="customGrid Skills_badges" style="--grid:2fr 2fr 2fr 2fr">
                              
                            </div>
                        </div>
               
                </div>
            </section>
        </main>
    </div>

    <div class="inner  mobile">
        <p>Please rotate your device.</p>
        <img src="<?php echo get_template_directory_uri();?>/img/rotate.svg" alt="">
    </div>
<script>
document.addEventListener("DOMContentLoaded", function() {
    let studentData = JSON.parse(sessionStorage.getItem('studentData'));
    if (studentData && studentData.Skills) {
        const skillsContainer = document.getElementById('skillsContainer');

        // Define an array of base image paths and href values based on their position
        const items = [
            { skillName: "syntax", href: "skills-page/?sk=syntax" },
            { skillName: "tags", href: "skills-page/?sk=tags" },
            { skillName: "nesting", href: "skills-page/?sk=nesting" },
            { skillName: "selectors", href: "skills-page/?sk=selectors" },
            { skillName: "borderandshadow", href: "skills-page/?sk=borderandshadow" },
            { skillName: "background", href: "skills-page/?sk=background" },
            { skillName: "layoutandspacing", href: "skills-page/?sk=layoutandspacing" },
            { skillName: "transform", href: "skills-page/?sk=transform" },
            { skillName: "fontandtext", href: "skills-page/?sk=fontandtext" },
            { skillName: "imagefilter", href: "skills-page/?sk=imagefilter" },
            { skillName: "animation", href: "skills-page/?sk=animation" },
            { skillName: "conceptualmath", href: "skills-page/?sk=conceptualmath" },
            { skillName: "algebra", href: "skills-page/?sk=algebra" },
            { skillName: "geometry", href: "skills-page/?sk=geometry" },
            { skillName: "patternrecognition", href: "skills-page/?sk=patternrecognition" },
            { skillName: "algorithmicthinking", href: "skills-page/?sk=algorithmicthinking" },
            { skillName: "logicalreasoning", href: "skills-page/?sk=logicalreasoning" },
            { skillName: "visualcomposition", href: "skills-page/?sk=visualcomposition" },
            { skillName: "colortheory", href: "skills-page/?sk=colortheory" },
            { skillName: "storytelling", href: "skills-page/?sk=storytelling" }
        ];

        // Function to determine the image path based on skill values
        const determineImagePath = (skillValues, skillName) => {
            const levels = ['functional', 'competent', 'advanced', 'proficient', 'expert'];
            for (let i = levels.length - 1; i >= 0; i--) { // Check from highest to lowest level
                const level = levels[i];
                const skillLevel = `sk${i + 1}`;
                if (skillValues[skillLevel]) {
                    const extension = level === 'expert' ? 'svg' : 'png';
                    return `<?php echo get_template_directory_uri();?>/img/Skills/${level}/${skillName}.${extension}`;
                }
            }
            return `<?php echo get_template_directory_uri();?>/img/Skills/grey-${skillName}.svg`; // Default to grey if no skills are true
        };

        // Iterate through the Skills array
        for (let i = 0; i < studentData.Skills.length; i++) {
            const skillKey = `skill${i + 1}`;
            const skillValues = studentData.Skills[i][skillKey];
            const { skillName, href } = items[i];

            // Determine the image source based on the skill values
            const imgSrc = determineImagePath(skillValues, skillName);

            // Create the skill element
            const skillElement = document.createElement('a');
            skillElement.href = href;
            skillElement.innerHTML = `<img src="${imgSrc}" alt="${skillKey}" style="width: 232px;">`;

            // Append the skill element to the container
            skillsContainer.appendChild(skillElement);
        }
    }
});


</script>
<?php get_footer();?>
