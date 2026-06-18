<?php
/*
Template Name: skills-page
*/
do_action('before_courses_template_part');
?>
<?php get_header()?>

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
                            <a href="/projects-page" class="inner n1-i4 Project_logo text_follow" data-text="Projects">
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
                                <a href="<?php echo home_url()."/skills" ?>">
                                    <i class="fa-solid fa-arrow-left"></i>
                                </a>
                                <h1>Creative Coding</h1>
                                <h1>/</h1>
                                <h1>Skills</h1>
                                <h1>/</h1>
                                <h1 id="mod"></h1>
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
                        <div class="simpleGrid n2-i2 logical " style="--grid:1fr">
                            <div id="skillsPageContainer" class="inner-flex center-x-flex center-y-all gp-xs logical_badges">
                                <!-- <div class="inner">
                                    <img src="img/logical-orange.png" alt="">
                                    <button>Completed</button>
                                    <button class="btn">Unlocked!</button>
                                    <button class="btn1">Try again</button>
                                </div>
                                <div class="inner ">
                                    <img src="img/logical-yellow.png" alt="">
                                    <button>Completed</button>
                                    <button class="btn">Unlocked!</button>
                                    <button class="btn1">Try again</button>
                                </div>
                                <div class="inner">
                                    <img src="img/logical-green.png" alt="">
                                    <button>Completed</button>
                                    <button class="btn">Completed</button>
                                    <button class="btn1">Try again</button>
                                </div>
                                <div class="inner">
                                    <img src="img/logical-blue.png" alt="">
                                    <button>Completed</button>
                                    <button class="btn">Locked</button>
                                    <button class="btn1">Try again</button>
                                </div>
                                <div class="inner">
                                    <img src="img/logical-purple.png" alt="">
                                    <button>Completed</button>
                                    <button class="btn">Locked</button>
                                    <button class="btn1">Try again</button>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <div class="inner  mobile">
        <p>Please rotate your device.</p>
        <img src="img/rotate.svg" alt="">
    </div>

    <?php
  // Register and enqueue the script
  wp_register_script('skills-page-js', get_template_directory_uri(). '/js/skills-page.js', null, '1.0.3', true);        
  wp_enqueue_script('skills-page-js');
  wp_dequeue_script('custom-script');
  // Localize the script with data
  wp_localize_script('skills-page-js', 'data', array(
      'home_url' => esc_url(home_url('/')),
      'themeData' => get_template_directory_uri()
  ));
?>
    <?php get_footer();?>