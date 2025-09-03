<ul class="sidebar-menu" data-widget="tree">
    <li class="header">BAAJNA WEB PANEL</li>
<!--    <li>
        <a href="<?php //echo site_url('Pages/profile'); ?>">
            <i class="fa fa-home"></i> <span>Home</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
            </span>
        </a>
    </li>-->

    <?php
    $user = $this->session->userdata('system.user');
    if (isset($user['user_role']) && is_array($user['user_role'])) {
        ?>
        <li class="treeview">
            <a href="#">
                <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu">
                <?php
                echo form_open_multipart("Pages/set_dashboard");
                foreach ($user['user_role'] as $user_roles) {
                    echo '<li>';
                    echo form_button(array('name' => 'role_name', 'id' => 'button',
                        'value' => $user_roles['name'], 'type' => 'submit',
                        'content' => '&nbsp;' . $user_roles['name'], 'class' => 'btn bg-orange btn-block btn-sm dashboard-margin'));
                    echo '</li>';
                }
                echo form_close();
                ?>
            </ul>
        </li>
        <?php
    } else {
        ?>
        <li>
            <a href="<?php echo site_url('Pages/dashboard'); ?>">
                <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
        </li>
        <?php
    }
    ?>
    <?php if (((isset($user['is_super_admin'])) && ($user['is_super_admin'] == 1)) || ((isset($user['is_admin'])) && ($user['is_admin'] == 1))) { ?>
        <li class="treeview">
            <a href="#">
                <i class="fa fa-users"></i> <span>Users</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu">
                <?php if (isset($user['is_super_admin']) && ($user['is_super_admin'] == 1)) { ?>
                    <li class="treeview">
                        <a href="#"><i class="fa fa-wrench"></i> Manage User Role
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="active"><a href="<?php echo site_url('User_role'); ?>"><span class="fa fa-th-list"></span> User Roles </a></li>
                            <li><a href="<?php echo site_url('User_role/add'); ?>"><span class="fa fa-plus-square"></span> Add User Role </a></li>
                        </ul>
                    </li>
                <?php } ?>
                <li><a href="<?php echo site_url('User'); ?>"><span class="fa fa-th-list"></span> User List </a></li>
                <li><a href="<?php echo site_url('User/add'); ?>"><span class="fa fa-plus-square"></span> Add User </a></li>
            </ul>
        </li>
    <?php } ?>

    <!--    <li class="treeview">
            <a href="#">
                <i class="fa fa-cogs"></i> <span>Configuration</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu">
                <li><a href="<?php echo site_url('Configuration/Album'); ?>"><span class="fa fa-plus-square"></span> Album Configuration</a></li>
                <li><a href="<?php echo site_url('Configuration/Artist'); ?>"><span class="fa fa-plus-square"></span> Artist Configuration</a></li>
                <li><a href="<?php echo site_url('Configuration/song'); ?>"><span class="fa fa-plus-square"></span> Songs Configuration</a></li>
            </ul>
        </li>-->

    <?php if (((isset($user['is_super_admin'])) && ($user['is_super_admin'] == 1)) || ((isset($user['is_admin'])) && ($user['is_admin'] == 1))) { ?>
        <li class="treeview">
            <a href="#">
                <i class="fa fa-money"></i>
                <span>Royalty Holder</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu">
                <li><a href="<?php echo site_url('Royalty_holder'); ?>"><span class="fa fa-th-list"></span> Royalty Holder List </a></li>
                <li><a href="<?php echo site_url('Royalty_holder/add'); ?>"><span class="fa fa-plus-square"></span> Add Royalty Holder </a></li>
            </ul>
        </li>
    <?php } ?>


    <li class="treeview">
        <a href="#">
            <i class="fa fa-folder-open"></i>
            <span>Album</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
            </span>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?php echo site_url('Album'); ?>"><span class="fa fa-th-list"></span> Album List </a></li>
            <li><a href="<?php echo site_url('Album/add'); ?>"><span class="fa fa-plus-square"></span> Add Album </a></li>
        </ul>
    </li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-microphone"></i>
            <span>Artist</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
            </span>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?php echo site_url('Artist'); ?>"><span class="fa fa-th-list"></span> Artist List </a></li>
            <!--<li><a href="<?php //echo site_url('Artist/add');       ?>"><span class="fa fa-plus-square"></span> Add Artist </a></li>-->
        </ul>
    </li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-music"></i> <span>Genre</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
            </span>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?php echo site_url('Genre'); ?>"><span class="fa fa-th-list"></span> Genre List </a></li>
            <li><a href="<?php echo site_url('Genre/add'); ?>"><span class="fa fa-plus-square"></span> Add Genre </a></li>
        </ul>
    </li>

    <li class="treeview">
        <a href="#">
            <i class="fa fa-music"></i> <span>Sub Genre</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
            </span>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?php echo site_url('Sub_genre'); ?>"><span class="fa fa-th-list"></span>Sub Genre List </a></li>
            <li><a href="<?php echo site_url('Sub_genre/add'); ?>"><span class="fa fa-plus-square"></span> Add Sub Genre </a></li>
        </ul>
    </li>
    <li class="treeview">
        <a href="#">
            <i class="fa fa-file-audio-o"></i> <span>Song</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
            </span>
        </a>
        <ul class="treeview-menu">
            <li><a href="<?php echo site_url('Song'); ?>"><span class="fa fa-th-list"></span> Song List </a></li>
            <li><a href="<?php echo site_url('Song/add'); ?>"><span class="fa fa-plus-square"></span> Add Song </a></li>
        </ul>
    </li>
    <?php if (((isset($user['is_super_admin'])) && ($user['is_super_admin'] == 1)) || ((isset($user['is_admin'])) && ($user['is_admin'] == 1))) { ?>
        <li>
            <a href="<?php echo site_url('App_user'); ?>">
                <i class="fa fa-mobile-phone fa-lg"></i> <span>App User</span>   
            </a>
        </li>
    <?php } ?>
</ul>