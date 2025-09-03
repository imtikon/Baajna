<?php
$action = $this->uri->segment(2);
$hidden_input = null;
if ($action == 'edit') {
    $hidden_input = array('user_id' => $row->app_user_id);
}
$user_role_combo = array('' => '----------SELECT A USER ROLE----------');
if (!empty($user_role_list)) {
    foreach ($user_role_list as $rows) {
        $user_role_combo[$rows['role_id']] = $rows['role_name'];
    }
}
$status_options = array('' => 'SELECT STATUS', '1' => 'Active', '0' => 'Inactive');
$form_attributes = array('class' => 'form-horizontal', 'id' => 'App_user');
?>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-default">
            <div class="box-body">
                <?php echo form_open_multipart("App_user/$action", $form_attributes, $hidden_input); ?>

                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?php echo isset($headline) ? $headline : ""; ?></h3>
                    </div>
                    <div class="panel-body">

                        <div class="panel-heading"></div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">User Role</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                    <?php
                                    echo form_dropdown('user_role', $user_role_combo, set_value('user_role', (isset($row->user_role_id) ? $row->user_role_id : "")), ' id="user_role" class="form-control" autocomplete="off" ');
                                    ?>
                                </div>
                                <?php echo form_error('user_role'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">User Email</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-envelope"></span></span>
                                    <?php
                                    echo form_input(array('name' => 'user_email', 'class' => 'form-control custom_disabled', 'id' => 'user_email', 'type' => 'email', 'placeholder' => 'Enter User Email', 'onblur' => 'blur()'), set_value('user_email', (isset($row->user_email) ? $row->user_email : "")));
                                    ?>
                                </div>
                                <?php echo form_error('user_email'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">User Full Name</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-user-secret"></span></span>
                                    <?php
                                    echo form_input(array('name' => 'full_name', 'class' => 'form-control custom_disabled', 'id' => 'full_name', 'type' => 'text', 'placeholder' => 'Enter User Name', 'onblur' => 'blur()'), set_value('full_name', (isset($row->full_name) ? $row->full_name : "")));
                                    ?>
                                </div>
                                <?php echo form_error('full_name'); ?>
                            </div>
                        </div>

                        <?php if (isset($action) && ($action != 'edit')) { ?>

                            <div class="form-group">
                                <label class="col-md-3 col-xs-12 control-label">Password</label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><span class="fa fa-key"></span></span>
                                        <?php
                                        echo form_input(array('name' => 'password', 'class' => 'form-control custom_disabled', 'id' => 'password', 'type' => 'password', 'placeholder' => 'Enter User Password', 'onblur' => 'blur()'));
                                        ?>
                                    </div>
                                    <?php echo form_error('password'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-md-3 col-xs-12 control-label">Confirm Password</label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><span class="fa fa-key"></span></span>
                                        <?php
                                        echo form_input(array('name' => 'verify_password', 'class' => 'form-control custom_disabled', 'id' => 'verify_password', 'type' => 'password', 'placeholder' => 'Enter User Password Again', 'onblur' => 'blur()'));
                                        ?>
                                    </div>
                                    <?php echo form_error('verify_password'); ?>
                                </div>
                            </div>
                        <?php } ?>
                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Status</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                echo form_dropdown('status', $status_options, set_value('status', (isset($row->status) ? $row->status : "")), 'id="status" class="form-control custom_disabled" ');
                                echo form_error('status');
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <div class="pull-right">
                            <?php
                            echo form_button(array('name' => 'submit', 'id' => 'button',
                                'value' => 'true', 'type' => 'submit', 'content' => 'Save', 'class' => 'btn btn-primary'));

                            echo form_button(array('name' => 'reset', 'id' => 'button',
                                'value' => 'true', 'type' => 'reset', 'content' => 'Reset', 'class' => 'btn btn-danger'));
                            ?>
                        </div>
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
