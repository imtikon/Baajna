<?php
$action = $this->uri->segment(2);
$hidden_input = null;
if ($action == 'edit') {
    $hidden_input = array('user_id' => $row->user_id);
}
$user_role_combo = array();
$status_options = array('' => 'SELECT STATUS', '1' => 'Active', '0' => 'Inactive');
$user_create_options = array('' => '-------------SELECT-----------', '1' => 'Create Web User', '2' => 'Create User From Existing Royality Holder');
$form_attributes = array('class' => 'form-horizontal', 'id' => 'Genre_form');
?>
<script type="text/javascript">
    $(document).ready(function () {
        $("#create_from_user_type").hide();
        //User Role Change to Create User with proper Role
        $("#user_type").change(function () {
            $('#user_role').empty();
            var selected_user_type = $("#user_type").val();
            if (selected_user_type !== "") {
                $.post("<?php echo site_url('User/ajax_get_user_role') ?>", {user_type: selected_user_type},
                        function (data) {
                            //console.log(data.role_list);
                            if (data.status == 'success') {
                                if (data.role_list.length >= 1) {
                                    $("#create_from_user_type").show();
                                    if (selected_user_type === "1")
                                    {
                                        $("#custom_label").text("User Role");
                                        $('#user_role').append('<option value = "">------Select User Role------</option>');
                                    } else {
                                        $("#custom_label").text("Royalty Holder");
                                        $('#user_role').append('<option value = "">------Select Royalty Holder------</option>');
                                    }
                                    for (var i = 0; i < data.role_list.length; i++) {
                                        $('#user_role').append('<option value = \"' + data.role_list[i].id + '\">' + data.role_list[i].name + '</option>');
                                    }
                                }
                            } else {
                                $('#user_role').append('<option value = "">------No Data Found------</option>');
                            }
                        }, "json");
            } else {
                $("#user_role").prop('disabled', true);
            }
        });

    });
</script>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-default">
            <div class="box-body">
                <?php echo form_open_multipart("User/$action", $form_attributes, $hidden_input); ?>

                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?php echo isset($headline) ? $headline : ""; ?></h3>
                    </div>
                    <div class="panel-body">

                        <div class="panel-heading"></div>

                        <?php if (isset($action) && ($action != "edit")) { ?>

                            <div class="form-group">
                                <label class="col-md-3 col-xs-12 control-label">Create User AS</label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                        <?php
                                        echo form_dropdown('user_type', $user_create_options, set_value('user_type', (isset($row->user_role_id) ? $row->user_role_id : "")), ' id="user_type" class="form-control" autocomplete="off" ');
                                        ?>
                                    </div>
                                    <?php echo form_error('user_type'); ?>
                                </div>
                            </div>

                            <div class="form-group" id="create_from_user_type">
                                <label class="col-md-3 col-xs-12 control-label" id="custom_label"></label>
                                <div class="col-md-6 col-xs-12" >
                                    <?php
                                    echo form_dropdown('user_role', $user_role_combo, set_value('user_role', (isset($row->user_role_id) ? $row->user_role_id : "")), ' id="user_role" style="width:100%" class="form-control" ');
                                    echo form_error('user_role');
                                    ?>
                                </div>
                            </div>

                        <?php } ?>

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