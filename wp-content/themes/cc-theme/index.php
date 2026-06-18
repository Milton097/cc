<?php wp_head() ?>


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
                            <img src="<?php echo get_template_directory_uri();?>/img/hhc-logo.png" alt="">
                        </div>
                        <!-- Menu bar -->
                        <div class="inner-flex-col menu_bar">
                            <!-- Added text_follow class and data-text attribute -->
                            <a href="index.html" class="inner n1-i2 Home_logo text_follow" data-text="Home">
                                <img src="<?php echo get_template_directory_uri();?>/img/Home.png" alt="">
                            </a>
                            <a href="<?php echo home_url('/practice/?id=F1'); ?>" class="inner n1-i3 Course_logo text_follow"
                                data-text="practice">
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
                            <img src="<?php echo get_template_directory_uri();?>/img/log-out.png" alt="">
                        </div>
                    </div>
                    <!-- Dashboard content -->
                    <div class="inner n0-i2 dashboard_bglayer2 ">
                        <div class="inner-flex n1-i1 user_profile flex-between center center-x-flex center-y-all">
                            <!-- Back button and page title -->
                            <div class="inner-flex center center-y-all gp-sm n2-i2 ">
                                <h1>Creative Coding</h1>
                            </div>
                            <!-- User button -->
                            <button><img src="<?php echo get_template_directory_uri();?>/img/user.svg" alt="" width="30px"> Student name </button>
                        </div>

                        <!-- Course categories and levels -->
                        <div class="customGrid n2-i2 Courses p-sm-single "
                            style="--grid:1fr 0.2fr 1fr 0.2fr 1fr 0.2fr 1fr">
                            <div class="inner-flex-col n3-i1 Fundamental flex-around ">
                                <div class="inner ">
                                    <button class="btn_top green1">Fundamental</button>
                                </div>
                                <div class="inner-flex flex-around">
                                    <div class="inner">
                                        <button class="Creator_btn">Creator</button>
                                    </div>
                                    <div class="inner-flex">
                                        <svg width="150" height="250">
                                            <polyline
                                                points="100,125 40,125 100,125 100,45 140,45 100,45 100,125 140,125 100,125 100,205 140,205 100,205"
                                                stroke="white" ; stroke-width="4" />
                                        </svg>
                                    </div>
                                    <div class="inner-flex-col gp-sm flex-around ">
                                        <div class="inner-flex end-x-flex ">
                                            <button class="btn_top pink1">Web</button>
                                        </div>
                                        <div class="inner-flex end-x-flex ">
                                            <button class="btn_top orangered1">Art</button>
                                        </div>
                                        <div class="inner-flex  end-x-flex ">
                                            <button class="btn_top yellow1">Math</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="inner ">
                                    <button class="btn_bottom skyblue1">Artist</button>
                                </div>
                            </div>
                            <svg width="50" height="420">
                                <!-- <polyline points="25,410 0,410 25,410 25,50 50,50 25,50" stroke="white" ;
                                    stroke-width="4" /> -->
                            </svg>
                            <!-- Courses with icons indicating status -->
                            <div id="col1" class="inner n3-i1 levels p-sm-single">
                                <!-- <a href="<?php echo home_url('/courses/?id=F1'); ?>">
                                    <div class="inner border ">
                                        <span><img src="<?php echo get_template_directory_uri();?>/img/tick.png" class="green" style="cursor: pointer;"></span>
                                        <button class="btn_top green" style="cursor: pointer;">HTML & CSS</button>
                                    </div>
                                </a>
                                <svg width="270" height="50">
                                    <line x1="130" y1="50" x2="130" y2="0" stroke="red" stroke-width="3"></line>
                                </svg>
                                <a href ="<?php echo home_url("/courses/?id=CW1");?>">
                                <div class="inner">
                                    <span><img src="<?php echo get_template_directory_uri();?>/img/play.png" class="pink"></span>
                                    <button class="btn_top pink">User interface</button>
                                </div>
                                </a>
                                <svg width="270" height="30">
                                    <line x1="130" y1="30" x2="130" y2="0" stroke="red" stroke-width="3"></line>
                                </svg>
                                <a href="<?php echo home_url('/courses/?id=CA1'); ?>">
                                <div class="inner">
                                    <span><img src="<?php echo get_template_directory_uri();?>/img/lock.png" class="orangered"></span>
                                    <button class="btn_top orangered">Image art</button>
                                </div>
                                </a>
                                <svg width="270" height="30">
                                    <line x1="130" y1="30" x2="130" y2="0" stroke="red" stroke-width="3"></line>
                                </svg>
                                <a href="<?php echo home_url('/courses/?id=CM1'); ?>">
                                <div class="inner ">
                                    <span><img src="<?php echo get_template_directory_uri();?>/img/lock.png" class="yellow"></span>
                                    <button class="btn_top yellow">Pixel pattern</button>
                                </div>
                                </a>
                                <svg width="270" height="50">
                                    <line x1="130" y1="50" x2="130" y2="0" stroke="white" stroke-width="3"></line>
                                </svg>
                                <a href="<?php echo home_url('/courses/?id=A1'); ?>">
                                <div class="inner ">
                                    <span><img src="<?php echo get_template_directory_uri();?>/img/lock.png" class="skyblue"></span>
                                    <button class="btn_top skyblue">Elementary</button>
                                </div>
                                </a> -->
                            </div>
                            <!-- SVG lines for separation -->
                            <div id="svg1Container">
                            <!-- <svg width="60" height="420">
                                <polyline id="col1_2Connector" points="30,410 0,410 30,410 30,50 60,50 30,50" stroke="white" ;
                                    stroke-width="4" />
                            </svg> -->
                            </div>
                            <!-- Locked course -->
                            <div id="col2" class="inner n3-i1 levels p-sm-single">
                            <!-- <a href="<?php echo home_url('/courses/?id=F2'); ?>">
                                    <div class="inner border ">
                                        <span><img src="<?php echo get_template_directory_uri();?>/img/tick.png" class="green" style="cursor: pointer;"></span>
                                        <button class="btn_top green" style="cursor: pointer;">Web Animation</button>
                                    </div>
                                </a>
                                <svg width="270" height="50">
                                    <line x1="130" y1="50" x2="130" y2="0" stroke="white" stroke-width="3"></line>
                                </svg>
                                <a href ="<?php echo home_url("/courses/?id=CW2");?>">
                                <div class="inner">
                                    <span><img src="<?php echo get_template_directory_uri();?>/img/play.png" class="pink"></span>
                                    <button class="btn_top pink">Landing Page</button>
                                </div>
                                </a>
                                <svg width="270" height="30">
                                    <line x1="130" y1="30" x2="130" y2="0" stroke="white" stroke-width="3"></line>
                                </svg>
                                <a href="<?php echo home_url('/courses/?id=CA2'); ?>">
                                <div class="inner">
                                    <span><img src="<?php echo get_template_directory_uri();?>/img/lock.png" class="orangered"></span>
                                    <button class="btn_top orangered">Parallax Art</button>
                                </div>
                                </a>
                                <svg width="270" height="30">
                                    <line x1="130" y1="30" x2="130" y2="0" stroke="white" stroke-width="3"></line>
                                </svg>
                                <a href="<?php echo home_url('/courses/?id=CM2'); ?>">
                                <div class="inner ">
                                    <span><img src="<?php echo get_template_directory_uri();?>/img/lock.png" class="yellow"></span>
                                    <button class="btn_top yellow">Generative patterns</button>
                                </div>
                                </a>
                                <svg width="270" height="50">
                                    <line x1="130" y1="50" x2="130" y2="0" stroke="white" stroke-width="3"></line>
                                </svg>
                                <a href="<?php echo home_url('/courses/?id=A2'); ?>">
                                <div class="inner ">
                                    <span><img src="<?php echo get_template_directory_uri();?>/img/lock.png" class="skyblue"></span>
                                    <button class="btn_top skyblue">Apprentice</button>
                                </div>
                                </a> -->
                            </div>
                            <!-- SVG lines for separation -->
                            <div id="svg2Container">
                            <!-- <svg width="60" height="420">
                                <polyline id="col2_3Connector" points="30,410 0,410 30,410 30,50 60,50 30,50" stroke="white"
                                    stroke-width="4" />
                            </svg> -->
                            </div>
                            <!-- Locked course -->
                            <div id="col3" class="inner n3-i1 levels p-sm-single">
                            <!-- <a href="<?php echo home_url('/courses/?id=F3'); ?>">
                                    <div class="inner border ">
                                        <span><img src="<?php echo get_template_directory_uri();?>/img/tick.png" class="green" style="cursor: pointer;"></span>
                                        <button class="btn_top green" style="cursor: pointer;">SVG</button>
                                    </div>
                                </a>
                                <svg width="270" height="50">
                                    <line x1="130" y1="50" x2="130" y2="0" stroke="white" stroke-width="3"></line>
                                </svg>
                                <a href ="<?php echo home_url("/courses/?id=CW3");?>">
                                <div class="inner">
                                    <span><img src="<?php echo get_template_directory_uri();?>/img/play.png" class="pink"></span>
                                    <button class="btn_top pink">Animated Poster</button>
                                </div>
                                </a>
                                <svg width="270" height="30">
                                    <line x1="130" y1="30" x2="130" y2="0" stroke="white" stroke-width="3"></line>
                                </svg>
                                <a href="<?php echo home_url('/courses/?id=CA3'); ?>">
                                <div class="inner">
                                    <span><img src="<?php echo get_template_directory_uri();?>/img/lock.png" class="orangered"></span>
                                    <button class="btn_top orangered">Vector Art</button>
                                </div>
                                </a>
                                <svg width="270" height="30">
                                    <line x1="130" y1="30" x2="130" y2="0" stroke="white" stroke-width="3"></line>
                                </svg>
                                <a href="<?php echo home_url('/courses/?id=CM3'); ?>">
                                <div class="inner ">
                                    <span><img src="<?php echo get_template_directory_uri();?>/img/lock.png" class="yellow"></span>
                                    <button class="btn_top yellow">Generative patterns</button>
                                </div>
                                </a>
                                <svg width="270" height="50">
                                    <line x1="130" y1="50" x2="130" y2="0" stroke="white" stroke-width="3"></line>
                                </svg>
                                <a href="<?php echo home_url('/courses/?id=A3'); ?>">
                                <div class="inner ">
                                    <span><img src="<?php echo get_template_directory_uri();?>/img/lock.png" class="skyblue"></span>
                                    <button class="btn_top skyblue">Pro</button>
                                </div>
                                </a> -->
                            </div>
                        </div>
                    </div>
                </div>
    </div>
    </section>
    </main>
    </div>
<?php

?>
<?php wp_footer()?>