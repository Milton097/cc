<?php
/*
Template Name: projects-page
*/
do_action('before_courses_template_part');
?>
<?php get_header()?>
<body class="glassEffect_colors">
    <div class="pageGrid glassPink_layer">
        <!-- Main section of the page -->
        <main>
            <section id="m1">
                <div class="customGrid m-sm-single dashboard_bglayer1" style="--grid:0.2fr 3fr ">
                <!-- logo and menu -->
                    <div class="inner-flex-col n0-i1 flex-around center">
                        <!-- Logo -->
                        <div class="inner n1-i1 logo">
                            <a href="<?php echo home_url(); ?>">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/hhc-logo.png" alt="Home">
                            </a>                        
                        </div>
                        <!-- Menu bar -->
                        <div class="inner-flex-col menu_bar">
                            <!-- Added text_follow class and data-text attribute -->
                            <a href="<?php echo home_url()?>" class="inner n1-i2 Home_logo text_follow" data-text="Home">
                                <img src="<?php echo get_template_directory_uri();?>/img/Home-1.png" alt="">
                            </a>
                            <a href="/practice" class="inner n1-i3 practice_logo  text_follow"
                                data-text="practice">
                                <img src="<?php echo get_template_directory_uri();?>/img/practice-1.png" alt="">
                            </a>
                            <a href="/skills" class="inner n1-i4 Skills_logo  text_follow"
                                data-text="Skills">
                                <img src="<?php echo get_template_directory_uri();?>/img/skills-1.png" alt="">
                            </a>
                            <a href="/projects-page" class="inner n1-i4 Project_logo  text_follow"
                                data-text="Projects">
                                <img src="<?php echo get_template_directory_uri();?>/img/project.png" alt="">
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
                            <div class="inner-flex center center-y-all n2-i2 ">
                                <h1>Projects</h1>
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
                        <div class="inner ">
                            <!-- module navigation -->
                            <div class="inner navbar center center-x-flex center-y-all">

                                <div id="navContainer" class="inner-flex module_nav btn center gp-xs ">
                                    <!-- <button class="btn1"><a>HTML & CSS</a></button>
                                    <button class="btn2"><a>User Interface</a></button>
                                    <button class="btn2"><a>Image art</a></button>
                                    <button class="btn2"><a>Pixel Pattern</a></button>
                                    <button class="btn2"><a>Pixel Pattern</a></button>
                                    <button class="btn2"><a>Pixel Pattern</a></button>
                                    <button class="btn2"><a>Pixel Pattern</a></button>
                                    <button class="btn2"><a>Pixel Pattern</a></button> -->
                                </div>
                                <div class="inner-flex n2-i2 EL_btn end-x-flex gp-xs pb-xs-single" id="categorySelect">
                                    <button class="btn_all" value="All">All</button>
                                    <button class="btn_easy" value="Easy">Easy</button>
                                    <button class="btn_medium" value="Medium">Medium</button>
                                    <button class="btn_hard" value="Hard">Hard</button>
                                </div>
                            </div>
                            <div id="projectContainer" class="customGrid projects gp-sm p-sm-single"
                                style="--grid:1fr 1fr 1fr">
                                <!-- <div class="inner Easy">
                                    <h3>Easy</h3>
                                    <h1>Project 1</h1>
                                    <h2>skill name</h2>
                                </div>
                                <div class="inner Medium locked">
                                    <h3>Medium</h3>
                                    <h1>Project 1</h1>
                                    <h2>skill name</h2>
                                </div>
                                <div class="inner Hard locked">
                                    <h3>Hard</h3>
                                    <h1>Project 1</h1>
                                    <h2>skill name</h2>
                                </div>
                                <div class="inner Easy locked">
                                    <h3>Easy</h3>
                                    <h1>Project 1</h1>
                                    <h2>skill name</h2>
                                </div>
                                <div class="inner Medium locked" >
                                    <h3>Medium</h3>
                                    <h1>Project 1</h1>
                                    <h2>skill name</h2>
                                </div>
                                <div class="inner Hard locked">
                                    <h3>Hard</h3>
                                    <h1>Project 1</h1>
                                    <h2>skill name</h2>
                                </div>
                                <div class="inner Easy locked">
                                    <h3>Easy</h3>
                                    <h1>Project 1</h1>
                                    <h2>skill name</h2>
                                </div>
                                <div class="inner Medium locked">
                                    <h3>Medium</h3>
                                    <h1>Project 1</h1>
                                    <h2>skill name</h2>
                                </div>
                                <div class="inner Hard locked">
                                    <h3>Hard</h3>
                                    <h1>Project 1</h1>
                                    <h2>skill name</h2>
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
        <img src="<?php echo get_template_directory_uri();?>/img/rotate.svg" alt="">
    </div>

    <?php
  // Register and enqueue the script
  wp_register_script('projects-page-js', get_template_directory_uri(). '/js/projects-page.js', null, '1.0.23', true);        
  wp_enqueue_script('projects-page-js');
  wp_dequeue_script('custom-script');
  // Localize the script with data
  wp_localize_script('projects-page-js', 'data', array(
      'home_url' => esc_url(home_url('/')),
      'themeData' => get_template_directory_uri()
  ));
?>

<script>

 
    $(document).ready(function () {
        $('.text_follow').hover(function () {
            var text = $(this).data('text');
            // Create the follow-text element and append it to the body
            $('<div id="follow-text"></div>').text(text).appendTo('body');
        }, function () {
            // Remove the follow-text element when the hover ends
            $('#follow-text').remove();
        });

        // Move the follow-text element with the mouse cursor
        $(document).on('mousemove', function (e) {
            $('#follow-text').css({
                left: e.pageX + 15,
                top: e.pageY + -1,
            });
        });
    });


</script>
<?php get_footer();?>