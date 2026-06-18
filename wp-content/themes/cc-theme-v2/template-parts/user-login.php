<?php
/*
Template Name: Login
*/

// Check if user is already logged in
if ( is_user_logged_in() ) {
    $redirect_to = isset($_GET['redirect_to']) ? $_GET['redirect_to'] : home_url();
    wp_redirect( $redirect_to );
    exit;
}

// Process login
// if ( isset( $_POST['username'] ) && isset( $_POST['password'] ) ) {
//     $user = wp_authenticate( $_POST['username'], $_POST['password'] );
    
//     if ( !is_wp_error( $user ) ) {
//         wp_set_current_user( $user->ID );
//         wp_set_auth_cookie( $user->ID );

//         do_action( 'wp_login', $user->user_login, $user );
        
//         wp_redirect( home_url() );
//         exit;
//     } else {
//         $error_message = $user->get_error_message();
//     }
// }

if ( isset( $_POST['username'] ) && isset( $_POST['password'] ) ) {
    $creds = array(
        'user_login'    => sanitize_user( $_POST['username'] ),
        'user_password' => $_POST['password'],
        'remember'      => false, 
    );

    $user = wp_signon( $creds, false );

    if ( ! is_wp_error( $user ) ) {
        wp_redirect( home_url() );
        exit;
    } else {
        $error_message = $user->get_error_message();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset= "UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CC user login</title>
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/img/hhc-logoV3.png" type="image/png">
    <link rel="stylesheet" type="text/css" href="<?php echo esc_url(get_stylesheet_directory_uri() . '/css/form-style.css?v=1.0.4'); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo esc_url(get_stylesheet_directory_uri() . '/css/hash.css'); ?>">
</head>
<body>

    <div class="inner login_page">
        <div class="inner center-x-flex center-y-flex center logo">
            <img src="http://el.hashhackcode.com/wp-content/uploads/2025/04/hhc-logo.png" alt="">
        </div>
        <div class="inner line"></div>
        <div class="inner input_field">
            <form method="post" action="">
            <input type="hidden" name="action" value="my_login_action">
            <?php wp_nonce_field('my_login_action'); ?>  
                <div class="inner-flex-col">
                    <label for="username">Email address</label>
                    <input type="text" placeholder="Email address" id="username" name="username" required>
                    <label class="mobile" for="password" style="display: block;">Password</label>
                    <input type="password" placeholder="Password" id="password" name="password" required>
                     <?php if ( isset( $error_message ) ) : ?>
                        <label id="error" style="display: block; margin-bottom: 10px;">
                            Username or Password is incorrect
                        </label>
                    <?php endif; ?>
                </div>
                <div class="sign_btn">
                    <button type="submit">Sign in</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
