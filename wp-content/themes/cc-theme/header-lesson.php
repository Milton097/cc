<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <?php wp_head(); ?>

</head>

<body>
    <div id="warning-message">
       <div class="inner">
         <p>* Note *</p>
         <p>Please use a larger screen to view the app</p>
       </div>
    </div>
    <div class="pageGrid">
        <header>
            <div class="slideSettings">
                <div class="top-menu">
                    <a id="exitBtn" href="" class="exitButton"><i class="fa-solid fa-circle-xmark fa-xl" style="color: #004aad;;"></i></a>
                </div>
                <div class="navigation-indicators">
                    <div class="section-counter">
                        <input id="currentSection" type="number" min="1" max="9" value="1"> / <span
                            id="totalSections"></span>
                    </div>
                    <div class="dots-container"></div>
                </div>
            </div>
        </header>
        <main>