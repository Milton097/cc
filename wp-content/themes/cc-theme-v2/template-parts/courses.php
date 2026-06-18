<?php
/*
Template Name: courses
*/
// do_action('before_courses_template_part');
?>
<?php get_header();?>

<body class="glassEffect_colors">
    <div class="pageGrid glassPink_layer">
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
                            <a href="<?php echo home_url()?>" class="inner n1-i2 Home_logo text_follow" data-text="Home">
                                <img src="<?php echo get_template_directory_uri();?>/img/Home.png" alt="">
                            </a>
                            <a href="/practice" class="inner n1-i3 Course_logo text_follow" data-text="practice">
                                <img src="<?php echo get_template_directory_uri();?>/img/practice-1.png" alt="">
                            </a>
                            <a href="/skills" class="inner n1-i4 Skills_logo text_follow" data-text="Skills">
                                <img src="<?php echo get_template_directory_uri();?>/img/skills-1.png" alt="">
                            </a>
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
                                <h1>Fundamentals</h1>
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
                        <!-- lessons and scroll functionality -->
                        <div class="simpleGrid n2-i2 HTML_CSS center mt-lg-single" style="--grid:1fr">
                            <div class="slider">
                                <div id="slide_container" class="slide inner-flex gp-sm ">
                                    <!-- <a href="Lessons/lesson1.html" class="inner lesson" data-lesson="1">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Lesson 1</h1>
                                    </a>
                                    <a href="CC Assessment/A1.html" class="inner Assessment">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Assessment 1</h1>
                                    </a> -->
                                    <!-- <a href="Lessons/lesson2.html" class="inner lesson" data-lesson="2">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Lesson 2</h1>
                                    </a>
                                    <a href="CC Assessment/A2.html" class="inner Assessment">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Assessment 2</h1>
                                    </a>
                                    <div class="inner not-completed" data-lesson="">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Lesson 3</h1>
                                    </div>
                                    <div class="inner not-completed">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Assessment 3</h1>
                                    </div>
                                    <div class="inner not-completed" data-lesson="">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Lesson 4</h1>
                                    </div>
                                    <div class="inner not-completed">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Assessment 4</h1>
                                    </div>
                                    <div class="inner not-completed" data-lesson="">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Lesson 5</h1>
                                    </div>
                                    <div class="inner not-completed">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Assessment 5</h1>
                                    </div>
                                    <div class="inner not-completed" data-lesson="">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Lesson 6</h1>
                                    </div>
                                    <div class="inner not-completed">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Assessment 6</h1>
                                    </div>
                                    <div class="inner not-completed" data-lesson="">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Lesson 7</h1>
                                    </div>
                                    <div class="inner not-completed">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Assessment 7</h1>
                                    </div>
                                    <div class="inner not-completed" data-lesson="">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Lesson 8</h1>
                                    </div>
                                    <div class="inner not-completed">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Assessment 8</h1>
                                    </div>
                                    <div class="inner not-completed" data-lesson="">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Lesson 9</h1>
                                    </div>
                                    <div class="inner not-completed">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Assessment 9</h1>
                                    </div>
                                    <div class="inner not-completed" data-lesson="">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Lesson 10</h1>
                                    </div>
                                    <div class="inner not-completed">
                                        <img src="<?php echo get_template_directory_uri();?>/img/bg-img.png" alt="">
                                        <h1>Assessment 10</h1>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
<?php
  // Register and enqueue the script
  wp_register_script('courses-js', get_template_directory_uri(). '/js/courses.js', null, '1.0.28', true);        
  wp_enqueue_script('courses-js');
  wp_dequeue_script('custom-script');
  // Localize the script with data
  wp_localize_script('courses-js', 'data', array(
      'home_url' => esc_url(home_url('/')),
        'student_id' => get_current_user_id(),
      'themeData' => get_template_directory_uri()
  ));
?>
<?php get_footer();?>