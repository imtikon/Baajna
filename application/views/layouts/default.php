<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Baajna</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <!-- Bootstrap 3.3.7 -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>bootstrap.min.css">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>font-awesome.min.css">
        <!-- Ionicons -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>ionicons.min.css">
        <!-- bootstrap datepicker -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>bootstrap-datepicker.min.css">
        <!-- Select2 -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>select2.min.css">
        <!-- Theme style -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>AdminLTE.min.css">
        <!-- AdminLTE Skins. Choose a skin from the css/skins
             folder instead of downloading all of them to reduce the load. -->
        <link rel="stylesheet" href="<?php echo CSS_PATH; ?>_all-skins.min.css">

        <!-- Google Font -->
        <link rel="stylesheet"
              href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        <!-- jQuery 3 -->
        <script src="<?php echo JS_PATH; ?>jquery.min.js"></script>
    </head>

    <body class="hold-transition skin-blue fixed sidebar-mini">

        <div class="wrapper">
            <?php
            $user = $this->session->userdata('system.user');
            ?>

            <!-- Main Header -->
            <header class="main-header">
                <?php $this->load->view('elements/main_header'); ?>
            </header>
            <!-- Left side column. contains the logo and sidebar -->
            <aside class="main-sidebar">
                <!-- sidebar: style can be found in sidebar.less -->
                <section class="sidebar">
                    <!-- Sidebar Menu -->
                    <?php $this->load->view('elements/main_menu'); ?>
                    <!-- /.sidebar-menu -->
                </section>
                <!-- /.sidebar -->
            </aside>

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- Content Header (Page header) -->
                <section class="content-header">
                    <?php $this->load->view('elements/breadcumb'); ?>
                </section>

                <!-- Main content -->
                <section class="content">
                    <!--Message Setting-->
                    <?php
                    $welcome = $this->session->flashdata('welcome');
                    $success = $this->session->flashdata('success');
                    $warning = $this->session->flashdata('warning');
                    $error = $this->session->flashdata('error');

                    if (!empty($welcome)) {
                        $class = "callout callout-info";
                        $message = $welcome;
                    } elseif (!empty($success)) {
                        $class = "callout callout-success";
                        $message = $success;
                    } elseif (!empty($warning)) {
                        $class = "callout callout-warning";
                        $message = $warning;
                    } elseif (!empty($error)) {
                        $class = "callout callout-danger";
                        $message = $error;
                    }

                    if (isset($message) && isset($class)) {
                        echo "<div id='Message' class='" . $class . "'>";
                        echo "<h5>".$message."</h5>";
                        echo "</div>";
                    }
                    ?>
                    <!--------------------------
                    | Your Page Content Here |
                    -------------------------->
                    <?php if (isset($content_for_layout)) echo $content_for_layout; ?>
                </section>
                <!-- /.content -->
            </div>
            <!-- /.content-wrapper -->

            <!-- Main Footer -->
            <?php $this->load->view('elements/main_footer'); ?>

            <!-- Control Sidebar -->
            <!--            <aside class="control-sidebar control-sidebar-dark">
                             Create the tabs 
                            <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
                                <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
                                <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
                            </ul>
                             Tab panes 
                            <div class="tab-content">
                                 Home tab content 
                                <div class="tab-pane" id="control-sidebar-home-tab">
                                    <h3 class="control-sidebar-heading">Recent Activity</h3>
                                    <ul class="control-sidebar-menu">
                                        <li>
                                            <a href="javascript:void(0)">
                                                <i class="menu-icon fa fa-birthday-cake bg-red"></i>
            
                                                <div class="menu-info">
                                                    <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>
            
                                                    <p>Will be 23 on April 24th</p>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)">
                                                <i class="menu-icon fa fa-user bg-yellow"></i>
            
                                                <div class="menu-info">
                                                    <h4 class="control-sidebar-subheading">Frodo Updated His Profile</h4>
            
                                                    <p>New phone +1(800)555-1234</p>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)">
                                                <i class="menu-icon fa fa-envelope-o bg-light-blue"></i>
            
                                                <div class="menu-info">
                                                    <h4 class="control-sidebar-subheading">Nora Joined Mailing List</h4>
            
                                                    <p>nora@example.com</p>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)">
                                                <i class="menu-icon fa fa-file-code-o bg-green"></i>
            
                                                <div class="menu-info">
                                                    <h4 class="control-sidebar-subheading">Cron Job 254 Executed</h4>
            
                                                    <p>Execution time 5 seconds</p>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>
                                     /.control-sidebar-menu 
            
                                    <h3 class="control-sidebar-heading">Tasks Progress</h3>
                                    <ul class="control-sidebar-menu">
                                        <li>
                                            <a href="javascript:void(0)">
                                                <h4 class="control-sidebar-subheading">
                                                    Custom Template Design
                                                    <span class="label label-danger pull-right">70%</span>
                                                </h4>
            
                                                <div class="progress progress-xxs">
                                                    <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)">
                                                <h4 class="control-sidebar-subheading">
                                                    Update Resume
                                                    <span class="label label-success pull-right">95%</span>
                                                </h4>
            
                                                <div class="progress progress-xxs">
                                                    <div class="progress-bar progress-bar-success" style="width: 95%"></div>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)">
                                                <h4 class="control-sidebar-subheading">
                                                    Laravel Integration
                                                    <span class="label label-warning pull-right">50%</span>
                                                </h4>
            
                                                <div class="progress progress-xxs">
                                                    <div class="progress-bar progress-bar-warning" style="width: 50%"></div>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)">
                                                <h4 class="control-sidebar-subheading">
                                                    Back End Framework
                                                    <span class="label label-primary pull-right">68%</span>
                                                </h4>
            
                                                <div class="progress progress-xxs">
                                                    <div class="progress-bar progress-bar-primary" style="width: 68%"></div>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>
                                     /.control-sidebar-menu 
            
                                </div>
                                 /.tab-pane 
                                 Stats tab content 
                                <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>
                                 /.tab-pane 
                                 Settings tab content 
                                <div class="tab-pane" id="control-sidebar-settings-tab">
                                    <form method="post">
                                        <h3 class="control-sidebar-heading">General Settings</h3>
            
                                        <div class="form-group">
                                            <label class="control-sidebar-subheading">
                                                Report panel usage
                                                <input type="checkbox" class="pull-right" checked>
                                            </label>
            
                                            <p>
                                                Some information about this general settings option
                                            </p>
                                        </div>
                                         /.form-group 
            
                                        <div class="form-group">
                                            <label class="control-sidebar-subheading">
                                                Allow mail redirect
                                                <input type="checkbox" class="pull-right" checked>
                                            </label>
            
                                            <p>
                                                Other sets of options are available
                                            </p>
                                        </div>
                                         /.form-group 
            
                                        <div class="form-group">
                                            <label class="control-sidebar-subheading">
                                                Expose author name in posts
                                                <input type="checkbox" class="pull-right" checked>
                                            </label>
            
                                            <p>
                                                Allow the user to show his name in blog posts
                                            </p>
                                        </div>
                                         /.form-group 
            
                                        <h3 class="control-sidebar-heading">Chat Settings</h3>
            
                                        <div class="form-group">
                                            <label class="control-sidebar-subheading">
                                                Show me as online
                                                <input type="checkbox" class="pull-right" checked>
                                            </label>
                                        </div>
                                         /.form-group 
            
                                        <div class="form-group">
                                            <label class="control-sidebar-subheading">
                                                Turn off notifications
                                                <input type="checkbox" class="pull-right">
                                            </label>
                                        </div>
                                         /.form-group 
            
                                        <div class="form-group">
                                            <label class="control-sidebar-subheading">
                                                Delete chat history
                                                <a href="javascript:void(0)" class="text-red pull-right"><i class="fa fa-trash-o"></i></a>
                                            </label>
                                        </div>
                                         /.form-group 
                                    </form>
                                </div>
                                 /.tab-pane 
                            </div>
                        </aside>-->
            <!-- /.control-sidebar -->
            <!-- Add the sidebar's background. This div must be placed
                 immediately after the control sidebar -->
            <div class="control-sidebar-bg"></div>
        </div>
        <!-- ./wrapper -->

        <!--jquery-ui-1.12.1-->
        <script src="<?php echo JS_PATH; ?>jquery-ui.min.js"></script>
        <!-- Bootstrap 3.3.7 -->
        <script src="<?php echo JS_PATH; ?>bootstrap.min.js"></script>
        <!-- Select2 -->
        <script src="<?php echo JS_PATH; ?>select2.full.min.js"></script>
        <!-- bootstrap datepicker -->
        <script src="<?php echo JS_PATH; ?>bootstrap-datepicker.min.js"></script>
        <!-- time-duration-picker -->
        <script src="<?php echo JS_PATH; ?>jquery-time-duration-picker.js"></script>
        <!-- iCheck 1.0.1 -->
        <script src="<?php echo JS_PATH; ?>icheck.min.js"></script>
        <!-- AdminLTE App -->
        <script src="<?php echo JS_PATH; ?>adminlte.min.js"></script>
        <!-- AdminLTE for demo purposes -->
        <script src="<?php echo JS_PATH; ?>demo.js"></script>
        <!-- HighCharts -->
        <script src="<?php echo JS_PATH; ?>highcharts.js"></script>
        <script src="<?php echo JS_PATH; ?>no-data-to-display.js"></script>
        <!--Typehead used for auto suggestions-->
        <script src="<?php echo JS_PATH; ?>bootstrap3-typeahead.min.js"></script>
        <!-- Page script -->
        <script>
            $(function () {
                //Initialize Select2 Elements
                $('.select2').select2()

                //Date picker
                $('#datepicker').datepicker({
                    autoclose: true,
                    format: 'yyyy-mm-dd',
                })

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

                //iCheck for checkbox and radio inputs
                $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
                    checkboxClass: 'icheckbox_minimal-blue',
                    radioClass: 'iradio_minimal-blue'
                })
                //Red color scheme for iCheck
                $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
                    checkboxClass: 'icheckbox_minimal-red',
                    radioClass: 'iradio_minimal-red'
                })
                //Flat red color scheme for iCheck
                $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                    checkboxClass: 'icheckbox_flat-green',
                    radioClass: 'iradio_flat-green'
                })

            })
        </script>
    </body>
</html>
