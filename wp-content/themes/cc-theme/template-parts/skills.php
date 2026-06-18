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
                            <img src="<?php echo get_template_directory_uri();?>/img/hhc-logo.png" alt="">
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
                            <img src="<?php echo get_template_directory_uri();?>/img/log-out.png" alt="">
                        </div>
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
                            <button><img src="<?php echo get_template_directory_uri();?>/img/user.svg" alt="" width="30px"> Student name </button>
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
<script>
   document.addEventListener("DOMContentLoaded", function() {
    const studentData = JSON.parse(sessionStorage.getItem('studentData'));

    if (studentData && studentData.Skills) {
        const skillsContainer = document.getElementById('skillsContainer');

        // Define an array of image paths and href values based on their position
        const items = [
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-syntax.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-syntax.svg", href: "skills-page/?sk=syntax" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-tag.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-tag.svg", href: "skills-page/?sk=tags" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-nesting.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-nesting.svg", href: "skills-page/?sk=nesting" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-selector.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-selector.svg", href: "skills-page/?sk=selectors" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-border.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-border.svg", href: "skills-page/?sk=borderandshadow" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-background.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-background.svg", href: "skills-page/?sk=background" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-layout.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-layout.svg", href: "skills-page/?sk=layoutandspacing" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-transform.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-transform.svg", href: "skills-page/?sk=transform" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-font.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-font.svg", href: "skills-page/?sk=fontandtext" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-image filter.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-image filter.svg", href: "skills-page/?sk=imagefilter" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-animation.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-animation.svg", href: "skills-page/?sk=animation" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-math.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-math.svg", href: "skills-page/?sk=conceptualmath" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-algebra.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-algebra.svg", href: "skills-page/?sk=algebra" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-geometry.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-geometry.svg", href: "skills-page/?sk=geometry" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-pattern.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-pattern.svg", href: "skills-page/?sk=patternrecognition" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-arithmatic thinking.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-algorithmic thinking.svg", href: "skills-page/?sk=algorithmicthinking" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-logic.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-logic.svg", href: "skills-page/?sk=logicalreasoning" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-visual composition.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-visual composition.svg", href: "skills-page/?sk=visualcomposition" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-color theory.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-color theory.svg", href: "skills-page/?sk=colortheory" },
            { defaultImg: "<?php echo get_template_directory_uri();?>/img/grey-story telling.svg", activeImg: "<?php echo get_template_directory_uri();?>/img/purple-story telling.svg", href: "skills-page/?sk=storytelling" }
            // Add more items as needed
        ];

        // Iterate through the Skills array
        for (let i = 0; i < studentData.Skills.length; i++) {
            const skillKey = `skill${i + 1}`;
            const skillValues = studentData.Skills[i][skillKey];

            // Check if all properties are true
            const allSkillsTrue = Object.values(skillValues).every(value => value === true);

            // Determine the image source based on the check
            const imgSrc = allSkillsTrue ? items[i].activeImg : items[i].defaultImg;
            const hrefValue = items[i].href;

            // Create the skill element
            const skillElement = document.createElement('a');
            skillElement.href = hrefValue;
            skillElement.innerHTML = `<img src="${imgSrc}" alt="${skillKey}">`;

            // Append the skill element to the container
            skillsContainer.appendChild(skillElement);
        }
    }
});

</script>
<?php get_footer();?>
