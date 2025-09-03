<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>AdminLTE 2 | Dashboard</title>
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
        <!-- AdminLTE Skins. Choose a skin from the css/skins
             folder instead of downloading all of them to reduce the load. -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>skins/_all-skins.min.css">
        <!-- Morris chart -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>morris.css">
        <!-- jvectormap -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>jquery-jvectormap.css">
        <!-- Date Picker -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>bootstrap-datepicker.min.css">
        <!-- Daterange picker -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>daterangepicker.css">
        <!-- Select2 -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>select2.min.css">
        <!-- bootstrap wysihtml5 - text editor -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>bootstrap3-wysihtml5.min.css">

        <!-- Google Font -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        <!-- jQuery 3 -->
        <script src="<?php echo JS_PATH; ?>jquery.min.js"></script>
        <!-- jQuery UI 1.11.4 -->
        <script src="<?php echo JS_PATH; ?>jquery-ui.min.js"></script>
        <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
        <!-- Bootstrap 3.3.7 -->
        <script src="<?php echo JS_PATH; ?>bootstrap.min.js"></script>
        <style>
            .custom_text_1{
                color:#dd4b39;
            }
            .custom_text_2{
                color:#0073B7;
            }
            .custom_text_3{
                color:#00C86C;
                /*932AB6*/
            }
            .auto_list, #suggestions, #suggestions2, #suggestions3 {       
                border-radius: 5px 5px 5px 5px;
                position: absolute;     
                z-index: 9999;
            }

        </style>
    </head>
    <body class="hold-transition sidebar-mini skin-yellow-light">
        <div class="wrapper">

            <?php $this->load->view('elements/main_header'); ?>

            <!-- Left side column. contains the logo and sidebar -->
            <aside class="main-sidebar">
                <!-- sidebar: style can be found in sidebar.less -->
                <section class="sidebar">
                    <!-- sidebar menu: : style can be found in sidebar.less -->
                    <?php $this->load->view('elements/main_menu'); ?>
                </section>
                <!-- /.sidebar -->
            </aside>

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- Content Header (Page header) -->
                <section class="content-header">
                    <h1>
                        <?php echo isset($headline) ? $headline : "&nbsp;"; ?>
                    </h1>
                    <ol class="breadcrumb">
                        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li class="active"><?php echo BREADCUMB_3; ?></li>
                    </ol>
                </section>

                <!-- Main content -->
                <section class="content">
                    <!-- Small boxes (Stat box) -->
                    <!--                    <div class="row">-->
                    <?php
                    $welcome = $this->session->flashdata('welcome');
                    if (!empty($welcome)) {
                        echo "<div class='col-xs-12' id='Message'><div class='alert alert-info alert-dismissible'>$welcome</div></div>";
                        echo "<br/>";
                    }
                    $success = $this->session->flashdata('success');
                    if (!empty($success)) {
                        echo "<div class='col-xs-12' id='Message'><div class='alert alert-success alert-dismissible'>$success</div></div>";
                        echo "<br/>";
                    }
                    $warning = $this->session->flashdata('warning');
                    if (!empty($warning)) {
                        echo "<div class='col-xs-12' id='Message'><div class='alert alert-warning alert-dismissible'>$warning</div></div>";
                        echo "<br/>";
                    }
                    $error = $this->session->flashdata('error');
                    if (isset($error) && !empty($error)) {
                        echo "<div class='col-xs-12' id='Message'><div class='alert alert-danger alert-dismissible'>$error</div></div>";
                        echo "<br/>";
                    }
                    ?>
                    <!--/************************************** View file will be loaded here ***************************************/-->
                    <?php
                    if (isset($content_for_layout))
                        echo $content_for_layout;
                    ?>
                    <!--/************************************** View file will be loaded here ***************************************/-->

                    <!--                    </div>-->
                </section>
                <!-- /.content -->
            </div>
            <!-- /.content-wrapper -->
            <footer class="main-footer">
                <div class="pull-right hidden-xs">
                    <b>
                        <?php echo 'Memory Used  ' . $this->benchmark->memory_usage() . '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'; ?>
                        <?php echo 'Served in  ' . $this->benchmark->elapsed_time() . '   second'; ?>
                    </b>
                </div>
                <strong>Copyright &copy; <?php echo date('Y'); ?> <a href="http://baajna.com.bd">Baajna -- Mobioapp Limited.</a></strong> All Rights Reserved reserved.

            </footer>

            <!-- Control Sidebar -->

            <!-- /.control-sidebar -->
            <!-- Add the sidebar's background. This div must be placed
                 immediately after the control sidebar -->
            <div class="control-sidebar-bg"></div>
        </div>
        <!-- ./wrapper -->

        <!-- ChartJS -->
        <script src="<?php echo JS_PATH; ?>highcharts.js"></script>
        <script src="<?php echo JS_PATH; ?>no-data-to-display.js"></script>
        <!-- ChartJS -->
        <!--<script src="<?php //echo JS_PATH;                                                                               ?>Chart.js"></script>-->
        <!-- Select2 -->
        <script src="<?php echo JS_PATH; ?>select2.full.min.js"></script>
        <!-- Morris.js charts -->
        <script src="<?php echo JS_PATH; ?>raphael.min.js"></script>
        <script src="<?php echo JS_PATH; ?>morris.min.js"></script>
        <!-- Sparkline -->
        <script src="<?php echo JS_PATH; ?>jquery.sparkline.min.js"></script>
        <!-- jvectormap -->
        <script src="<?php echo JS_PATH; ?>jquery-jvectormap-1.2.2.min.js"></script>
        <script src="<?php echo JS_PATH; ?>jquery-jvectormap-world-mill-en.js"></script>
        <!-- jQuery Knob Chart -->
        <script src="<?php echo JS_PATH; ?>jquery.knob.min.js"></script>
        <!-- daterangepicker -->
        <script src="<?php echo JS_PATH; ?>moment.min.js"></script>
        <script src="<?php echo JS_PATH; ?>daterangepicker.js"></script>
        <!-- datepicker -->
        <script src="<?php echo JS_PATH; ?>bootstrap-datepicker.min.js"></script>
        <!-- time-duration-picker -->
        <script src="<?php echo JS_PATH; ?>jquery-time-duration-picker.js"></script>
        <!-- Bootstrap WYSIHTML5 -->
        <script src="<?php echo JS_PATH; ?>bootstrap3-wysihtml5.all.min.js"></script>
        <!-- Slimscroll -->
        <script src="<?php echo JS_PATH; ?>jquery.slimscroll.min.js"></script>
        <!-- FastClick -->
        <script src="<?php echo JS_PATH; ?>fastclick.js"></script>
        <!-- AdminLTE App -->
        <script src="<?php echo JS_PATH; ?>adminlte.min.js"></script>
        <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
        <script src="<?php echo JS_PATH; ?>dashboard.js"></script>
        <!-- AdminLTE for demo purposes -->
        <script src="<?php echo JS_PATH; ?>demo.js"></script>
        <script src="<?php echo JS_PATH; ?>bootstrap3-typeahead.min.js"></script>
        <script>
            $.widget.bridge('uibutton', $.ui.button);
            $(function () {
                /* For Multiple Select */
                $(".select2").select2();

                //Date picker
                $('#datepicker').datepicker({
                    autoclose: true,
                    format: 'yyyy-mm-dd',
                });

                $('.datepicker').datepicker({
                    autoclose: true,
                    format: 'yyyy-mm-dd',
                });

                $('#duration').timeDurationPicker({
                    defaultValue: function () {
                        return $('#seconds').val();
                    },
                    onSelect: function (element, seconds, duration) {
                        $('#seconds').val(seconds);
                        $('#duration').val(duration);
                    }
                });

                setTimeout(function () {
                    $("#Message").hide('blind', {}, 300)
                }, 3500);


            });
        </script>
    </body>
</html>

