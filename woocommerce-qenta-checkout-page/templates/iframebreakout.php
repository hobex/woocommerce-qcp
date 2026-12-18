<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" type="text/css" href="<?php echo esc_url( WOOCOMMERCE_GATEWAY_QCP_URL . 'assets/styles/hobex-cd.css?ver=' . rawurlencode( WOOCOMMERCE_GATEWAY_QCP_VERSION ) ); ?>" />
    <style type="text/css">
        body {
            margin: 0;
            padding: 24px 16px;
            background: var(--hobex-blue-50);
            color: var(--hobex-gray-dark);
            font-family: var(--hobex-font-sans);
            line-height: 1.5;
        }

        .hobex-redirect-card {
            box-sizing: border-box;
            max-width: 480px;
            margin: 32px auto;
            padding: 24px;
            background: var(--hobex-white);
            border: 1px solid var(--hobex-blue-200);
            border-top: 4px solid var(--hobex-red);
            border-radius: 6px;
        }

        h3 {
            margin: 0 0 10px;
            color: var(--hobex-gray-dark);
            font-family: var(--hobex-font-serif);
            font-size: 1.2rem;
            font-weight: 700;
        }

        p {
            margin: 0;
            color: var(--hobex-gray-dark);
            font-size: 0.95rem;
        }

        a {
            color: var(--hobex-red);
            font-weight: 700;
            text-decoration: underline;
        }

        a:hover {
            color: var(--hobex-red-700);
        }

        a:focus-visible {
            outline: 2px solid var(--hobex-red);
            outline-offset: 2px;
        }
    </style>
</head>
<body>
<div class="hobex-redirect-card">
<h3><?php echo esc_html__( 'You will be redirected shortly', 'woocommerce-qcp' ); ?></h3>
<p><?php printf( esc_html__( 'If not, please click %s', 'woocommerce-qcp' ), '<a href="#" id="hobex-iframe-breakout-link">' . esc_html__( 'here', 'woocommerce-qcp' ) . '</a>' ); ?></p>
</div>
<form method="POST" name="redirectForm" action="<?php echo esc_url($url); ?>" target="_parent">
    <input type="hidden" name="redirected" value="1" />
    <?php
    $postdata = $this->get_post_data();
    foreach ($postdata as $k => $v)
    {
        printf('<input type="hidden" name="%s" value="%s" />', esc_attr($k), esc_attr($v));
    }
    ?>
</form>
<script type="text/javascript">
    // <![CDATA[
    function iframeBreakout()
    {
        document.redirectForm.submit();
    }

    var breakoutLink = document.getElementById('hobex-iframe-breakout-link');
    if (breakoutLink) {
        breakoutLink.addEventListener('click', function (e) {
            e.preventDefault();
            iframeBreakout();
        });
    }

    iframeBreakout();
    //]]>
</script>
</body>
</html>