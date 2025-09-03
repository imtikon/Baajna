<?php
$user = $this->session->userdata('system.user');
$name = $user['name'];
$user_email = $user['user_email'];
$status = 'Active';
?>
<div class="row">
    <div class="col-md-3">

        <!-- Profile Image -->
        <div class="box box-primary">
            <div class="box-body box-profile">

                <i class="fa fa-user-o fa-5x" aria-hidden="true"></i>

                <h3 class="profile-username text-center"><?php echo!empty($name) ? $name : ""; ?></h3>

                <p class="text-muted text-center"> </p>

                <ul class="list-group list-group-unbordered">
                    <li class="list-group-item">
                        <b>Name</b> <a class="pull-right"><?php echo!empty($name) ? $name : ""; ?></a>
                    </li>
                    <li class="list-group-item">
                        <b>Email Address</b> <a class="pull-right"><?php echo!empty($user_email) ? $user_email : ""; ?></a>
                    </li>
                    <li class="list-group-item">
                        <b>User Name</b> <a class="pull-right"><?php echo!empty($user_email) ? $user_email : ""; ?></a>
                    </li>
                </ul>

                <a href="#" class="btn btn-success btn-block"><b><?php echo!empty($status) ? $status : ""; ?></b></a>
            </div>
            <!-- /.box-body -->
        </div>
        <!-- /.box -->

        <!-- About Me Box -->
        <!--        <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">About Me</h3>
                    </div>
                     /.box-header 
                    <div class="box-body">
                        <strong><i class="fa fa-book margin-r-5"></i> Education</strong>
        
                        <p class="text-muted">
                            B.S. in Computer Science from the University of Tennessee at Knoxville
                        </p>
        
                        <hr>
        
                        <strong><i class="fa fa-map-marker margin-r-5"></i> Location</strong>
        
                        <p class="text-muted">Malibu, California</p>
        
                        <hr>
        
                        <strong><i class="fa fa-pencil margin-r-5"></i> Skills</strong>
        
                        <p>
                            <span class="label label-danger">UI Design</span>
                            <span class="label label-success">Coding</span>
                            <span class="label label-info">Javascript</span>
                            <span class="label label-warning">PHP</span>
                            <span class="label label-primary">Node.js</span>
                        </p>
        
                        <hr>
        
                        <strong><i class="fa fa-file-text-o margin-r-5"></i> Notes</strong>
        
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam fermentum enim neque.</p>
                    </div>
                     /.box-body 
                </div>-->
        <!-- /.box -->
    </div>
    <!-- /.col -->
    <div class="col-md-9">
        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#settings" data-toggle="tab">Change Password</a></li>
                <!--<li><a href="#timeline" data-toggle="tab">About Me</a></li>-->


                <!--<li><a href="#settings" data-toggle="tab">Change Password</a></li>-->
            </ul>
            <div class="tab-content">
                <!--                <div class="active tab-pane" id="activity">
                                     Post 
                                    <div class="post">
                                        <div class="user-block">
                                            <img class="img-circle img-bordered-sm" src="../../dist/img/user1-128x128.jpg" alt="user image">
                                            <span class="username">
                                                <a href="#">Jonathan Burke Jr.</a>
                                                <a href="#" class="pull-right btn-box-tool"><i class="fa fa-times"></i></a>
                                            </span>
                                            <span class="description">Shared publicly - 7:30 PM today</span>
                                        </div>
                                         /.user-block 
                                        <p>
                                            Lorem ipsum represents a long-held tradition for designers,
                                            typographers and the like. Some people hate it and argue for
                                            its demise, but others ignore the hate as they create awesome
                                            tools to help create filler text for everyone from bacon lovers
                                            to Charlie Sheen fans.
                                        </p>
                                        <ul class="list-inline">
                                            <li><a href="#" class="link-black text-sm"><i class="fa fa-share margin-r-5"></i> Share</a></li>
                                            <li><a href="#" class="link-black text-sm"><i class="fa fa-thumbs-o-up margin-r-5"></i> Like</a>
                                            </li>
                                            <li class="pull-right">
                                                <a href="#" class="link-black text-sm"><i class="fa fa-comments-o margin-r-5"></i> Comments
                                                    (5)</a></li>
                                        </ul>
                
                                        <input class="form-control input-sm" type="text" placeholder="Type a comment">
                                    </div>
                                     /.post 
                
                                     Post 
                                    <div class="post clearfix">
                                        <div class="user-block">
                                            <img class="img-circle img-bordered-sm" src="../../dist/img/user7-128x128.jpg" alt="User Image">
                                            <span class="username">
                                                <a href="#">Sarah Ross</a>
                                                <a href="#" class="pull-right btn-box-tool"><i class="fa fa-times"></i></a>
                                            </span>
                                            <span class="description">Sent you a message - 3 days ago</span>
                                        </div>
                                         /.user-block 
                                        <p>
                                            Lorem ipsum represents a long-held tradition for designers,
                                            typographers and the like. Some people hate it and argue for
                                            its demise, but others ignore the hate as they create awesome
                                            tools to help create filler text for everyone from bacon lovers
                                            to Charlie Sheen fans.
                                        </p>
                
                                        <form class="form-horizontal">
                                            <div class="form-group margin-bottom-none">
                                                <div class="col-sm-9">
                                                    <input class="form-control input-sm" placeholder="Response">
                                                </div>
                                                <div class="col-sm-3">
                                                    <button type="submit" class="btn btn-danger pull-right btn-block btn-sm">Send</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                     /.post 
                
                                     Post 
                                    <div class="post">
                                        <div class="user-block">
                                            <img class="img-circle img-bordered-sm" src="../../dist/img/user6-128x128.jpg" alt="User Image">
                                            <span class="username">
                                                <a href="#">Adam Jones</a>
                                                <a href="#" class="pull-right btn-box-tool"><i class="fa fa-times"></i></a>
                                            </span>
                                            <span class="description">Posted 5 photos - 5 days ago</span>
                                        </div>
                                         /.user-block 
                                        <div class="row margin-bottom">
                                            <div class="col-sm-6">
                                                <img class="img-responsive" src="../../dist/img/photo1.png" alt="Photo">
                                            </div>
                                             /.col 
                                            <div class="col-sm-6">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <img class="img-responsive" src="../../dist/img/photo2.png" alt="Photo">
                                                        <br>
                                                        <img class="img-responsive" src="../../dist/img/photo3.jpg" alt="Photo">
                                                    </div>
                                                     /.col 
                                                    <div class="col-sm-6">
                                                        <img class="img-responsive" src="../../dist/img/photo4.jpg" alt="Photo">
                                                        <br>
                                                        <img class="img-responsive" src="../../dist/img/photo1.png" alt="Photo">
                                                    </div>
                                                     /.col 
                                                </div>
                                                 /.row 
                                            </div>
                                             /.col 
                                        </div>
                                         /.row 
                
                                        <ul class="list-inline">
                                            <li><a href="#" class="link-black text-sm"><i class="fa fa-share margin-r-5"></i> Share</a></li>
                                            <li><a href="#" class="link-black text-sm"><i class="fa fa-thumbs-o-up margin-r-5"></i> Like</a>
                                            </li>
                                            <li class="pull-right">
                                                <a href="#" class="link-black text-sm"><i class="fa fa-comments-o margin-r-5"></i> Comments
                                                    (5)</a></li>
                                        </ul>
                
                                        <input class="form-control input-sm" type="text" placeholder="Type a comment">
                                    </div>
                                     /.post 
                                </div>-->
                <!-- /.tab-pane -->
                <!--                <div  id="timeline">
                                     The timeline 
                                    <ul class="timeline timeline-inverse">
                                         timeline time label 
                                        <li class="time-label">
                                            <span class="bg-red">
                <?php //echo date('D-M-Y');  ?>
                                            </span>
                                        </li>
                                         /.timeline-label 
                                         timeline item 
                                        <li>
                                            <i class="fa fa-info bg-blue"></i>
                
                                            <div class="timeline-item">
                                                <span class="time"><i class="fa fa-clock-o"></i> 12:05</span>
                
                                                <h3 class="timeline-header"><a href="#">Support Team</a> sent you an email</h3>
                
                                                <div class="timeline-body">
                                                    Etsy doostang zoodles disqus groupon greplin oooj voxy zoodles,
                                                    weebly ning heekya handango imeem plugg dopplr jibjab, movity
                                                    jajah plickers sifteo edmodo ifttt zimbra. Babblely odeo kaboodle
                                                    quora plaxo ideeli hulu weebly balihoo...
                                                </div>
                                                <div class="timeline-footer">
                                                    <a class="btn btn-primary btn-xs">Read more</a>
                                                    <a class="btn btn-danger btn-xs">Delete</a>
                                                </div>
                                            </div>
                                        </li>
                                                                 END timeline item 
                                                                 timeline item 
                                                                <li>
                                                                    <i class="fa fa-user bg-aqua"></i>
                                        
                                                                    <div class="timeline-item">
                                                                        <span class="time"><i class="fa fa-clock-o"></i> 5 mins ago</span>
                                        
                                                                        <h3 class="timeline-header no-border"><a href="#">Sarah Young</a> accepted your friend request
                                                                        </h3>
                                                                    </div>
                                                                </li>
                                                                 END timeline item 
                                                                 timeline item 
                                                                <li>
                                                                    <i class="fa fa-comments bg-yellow"></i>
                                        
                                                                    <div class="timeline-item">
                                                                        <span class="time"><i class="fa fa-clock-o"></i> 27 mins ago</span>
                                        
                                                                        <h3 class="timeline-header"><a href="#">Jay White</a> commented on your post</h3>
                                        
                                                                        <div class="timeline-body">
                                                                            Take me to your leader!
                                                                            Switzerland is small and neutral!
                                                                            We are more like Germany, ambitious and misunderstood!
                                                                        </div>
                                                                        <div class="timeline-footer">
                                                                            <a class="btn btn-warning btn-flat btn-xs">View comment</a>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                 END timeline item 
                                                                 timeline time label 
                                                                <li class="time-label">
                                                                    <span class="bg-green">
                                                                        3 Jan. 2014
                                                                    </span>
                                                                </li>
                                                                 /.timeline-label 
                                                                 timeline item 
                                                                <li>
                                                                    <i class="fa fa-camera bg-purple"></i>
                                        
                                                                    <div class="timeline-item">
                                                                        <span class="time"><i class="fa fa-clock-o"></i> 2 days ago</span>
                                        
                                                                        <h3 class="timeline-header"><a href="#">Mina Lee</a> uploaded new photos</h3>
                                        
                                                                        <div class="timeline-body">
                                                                            <img src="http://placehold.it/150x100" alt="..." class="margin">
                                                                            <img src="http://placehold.it/150x100" alt="..." class="margin">
                                                                            <img src="http://placehold.it/150x100" alt="..." class="margin">
                                                                            <img src="http://placehold.it/150x100" alt="..." class="margin">
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                 END timeline item 
                                                                <li>
                                                                    <i class="fa fa-clock-o bg-gray"></i>
                                                                </li>
                                    </ul>
                                </div>-->
                <!-- /.tab-pane -->

                <div class="active tab-pane" id="settings">
                    <input type="hidden" name="cbo_is_manager"  value="<?php echo isset($row->is_manager) ? $row->is_manager : ""; ?>"/>	

                    <?php
                    $form_attributes = array('class' => 'form-horizontal', 'id' => 'change_password', 'role' => 'form');
                    echo form_open("Pages/change_password", $form_attributes);
                    echo form_input(array('name' => 'user_id', 'class' => 'form-control', 'id' => 'user_id', 'type' => 'hidden'), set_value('user_id', (isset($user['user_id']) ? $user['user_id'] : "")));
                    ?>
                    <div class="form-group">
                        <label for="inputName" class="col-sm-2 control-label">Old Password</label>

                        <div class="col-sm-10">
                            <?php
                            echo form_input(array('name' => 'old_password', 'class' => 'form-control', 'id' => 'old_password', 'type' => 'password', 'placeholder' => 'Old Password', 'required' => 'required'));
                            echo form_error('old_password');
                            ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputName" class="col-sm-2 control-label">New Password</label>

                        <div class="col-sm-10">
                            <?php
                            echo form_input(array('name' => 'new_password', 'class' => 'form-control', 'id' => 'new_password', 'type' => 'password', 'placeholder' => 'New Password', 'required' => 'required'));
                            echo form_error('new_password');
                            ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="inputName" class="col-sm-2 control-label">Confirm Password</label>

                        <div class="col-sm-10">
                            <?php
                            echo form_input(array('name' => 'verify_password', 'class' => 'form-control', 'id' => 'verify_password', 'type' => 'password', 'placeholder' => 'Confirm Password', 'required' => 'required'));
                            echo form_error('verify_password');
                            ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-10">
                            <button type="submit" class="btn btn-danger">Submit</button>
                        </div>
                    </div>
                    <?php echo form_close() ?>
                </div>
                <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
        </div>
        <!-- /.nav-tabs-custom -->
    </div>
    <!-- /.col -->
</div>
<!-- /.row -->
