<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>AdminLTE 2 | Log in</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <!-- Bootstrap 3.3.7 -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>bootstrap.min.css">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>font-awesome.min.css">
        <!-- Ionicons -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>ionicons.min.css">
        <!-- Theme style -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>AdminLTE.min.css">
        <!-- iCheck -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>icheck_blue.css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->

        <!-- Google Font -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    </head>
    <body class="hold-transition login-page">
        <div class="login-box">
            <div class="login-logo">
                <a href="../../index2.html"><b>Admin</b>LTE</a>
            </div>
            <!-- /.login-logo -->
            <div class="login-box-body">
                <p class="login-box-msg">Sign in to start your session</p>

                <?php
                $form_attributes = array('class' => 'form-horizontal', 'id' => 'loginform');
                $user_role_options = array('' => '----Log in As----');
                ?>
                <?php echo form_open('Auth/login', $form_attributes); ?>
                <div class="form-group has-feedback">
                    <input type="text" name="txt_email" class="form-control" value="<?php echo set_value('user_email', isset($_COOKIE['remember_me']) ? $_COOKIE['remember_me'] : ''); ?>" placeholder="Email">
                    <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                </div>
                <div class="form-group has-feedback">
                    <input type="password" name="txt_password" class="form-control" value="<?php echo set_value('password', isset($_COOKIE['remember_ps']) ? $_COOKIE['remember_ps'] : ''); ?>" placeholder="Password">
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                </div>


                <div class="form-group has-feedback"> 
                    <div class="col-md-12 col-xs-12">
                        <div class="col-md-6">
                            <?php
                            $is_checked = FALSE;
                            if (isset($_COOKIE['remember_me'])) {
                                $is_checked = 'checked';
                            }
                            $remember_me = array(
                                'name' => 'remember_me',
                                'id' => 'remember_me',
                                'value' => 'accept',
                                'checked' => $is_checked
                            );
                            echo form_checkbox($remember_me) . '&nbsp;&nbsp;&nbsp;';
                            ?>

                            <label class="check">Remember Me</label>
                        </div>

                        <div class="col-md-6">
                            <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>
                <div class="social-auth-links text-center">
                    <p>- OR -</p>
                    <a href="#" class="btn btn-block btn-social btn-facebook btn-flat"><i class="fa fa-facebook"></i> Sign in using
                        Facebook</a>
                    <a href="#" class="btn btn-block btn-social btn-google btn-flat"><i class="fa fa-google-plus"></i> Sign in using
                        Google+</a>
                </div>
                <!-- /.social-auth-links -->

                <a href="#">I forgot my password</a><br>
                <a href="register.html" class="text-center">Register a new membership</a>

            </div>
            <!-- /.login-box-body -->
        </div>
        <!-- /.login-box -->

        <!-- jQuery 3 -->
        <script src="<?php echo JS_PATH; ?>jquery.min.js"></script>
        <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
        <!-- Bootstrap 3.3.7 -->
        <script src="<?php echo JS_PATH; ?>bootstrap.min.js"></script>
        <!-- iCheck -->
        <script src="<?php echo JS_PATH; ?>icheck.min.js"></script>
<!--        <script>
            $(function () {
                $('input').iCheck({
                    checkboxClass: 'icheckbox_square-blue',
                    radioClass: 'iradio_square-blue',
                    increaseArea: '20%' // optional
                });
            });
        </script>-->
    </body>
</html>
