<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- External CSS files -->
    <link rel="stylesheet" type="text/css" href="css/hash.css">
    <link rel="stylesheet" type="text/css" href="css/styles.css">
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/img/hhc-logoV3.png" type="image/png">

    <?php wp_head(); ?>
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <style>
        .img {
            cursor: pointer;
        }

        /* popup image */
        .popup {
            display: none;
            /* initially hidden */
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 100vw;
            height: 100vh;
            z-index: 1000;
            background-color: rgba(0, 0, 0, 0.8);
            cursor: pointer;
        }

        .popup img {
            max-width: 90%;
            max-height: 90%;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* close icon */

        .close-icon {
            position: absolute;
            top: 10px;
            right: 100px;
            font-size: 50px;
            color: white;
            cursor: pointer;
        }

        .close-icon:hover {
            color: red;
        }
    </style>
</head>


<body class="glassEffect_colors">
    <div class="pageGrid glassPink_layer">
        <!-- Popup for displaying activity completion -->
        <div class="popup" id="popup">
            <!-- close icon -->
            <span class="close-icon">&times;</span>
            <!-- popup image -->
            <img id="popupImage" src="" alt="">
        </div>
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
                        <a href="<?php echo wp_logout_url(home_url()); ?>"><img src="<?php echo get_template_directory_uri();?>/img/log-out.png" alt=""></a>                        </div>
                    </div>
                    <!-- Dashboard content -->
                    <div class="inner n0-i2 dashboard_bglayer2 ">
                        <div class="inner-flex n1-i1 user_profile flex-between center center-x-flex center-y-all">
                            <!-- Back button and page title -->
                            <div class="inner-flex center center-y-all gp-sm n2-i2 ">
                                <a href="/projects-page">
                                    <i class="fa-solid fa-arrow-left"></i>
                                </a>
                            </div>
                        </div>
                        <div class="inner-flex project gp-sm p-md-single">
                        <div class="inner-flex left-box  center center-x-flex center-y-all">