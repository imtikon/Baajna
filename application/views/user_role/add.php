<?php
$status_options = array('' => 'SELECT STATUS', '1' => 'Active', '0' => 'Inactive');
$action = $this->uri->segment(2);
$hidden_input = null;
if ($action == 'edit') {
    $hidden_input = array('role_id' => $row->role_id);
}
$form_attributes = array('class' => 'form-horizontal', 'id' => 'Genre_form');
$parent_options = array('' => '------------Select-----------');
if (isset($parent_list) && is_array($parent_list)) {
    foreach ($parent_list as $rows) {
        $parent_options[$rows['role_id']] = $rows['role_name'];
    }
}
?>
<script type="text/javascript">
    $(document).ready(function () {
        /***** check_artist_name_exist *****/
        $("#role_name").blur(function () {
            var eng_name = $("#role_name").val();
            if (eng_name != '') {
                $.post("<?php echo site_url('User_role/ajax_check_role_name_exist') ?>", {english_name: eng_name},
                        function (data)
                        {
                            if (data.status == 'failure')
                            {
                                $('#role_name').val("");
                                alert(data.message);

                            }
                        }, "json")
            }
        });

    });
</script>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-default">
            <div class="box-body">
                <?php echo form_open_multipart("User_role/$action", $form_attributes, $hidden_input); ?>

                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?php echo isset($headline) ? $headline : ""; ?></h3>
                    </div>
                    <div class="panel-body">

                        <div class="panel-heading"></div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Parent</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                    <?php
                                    echo form_dropdown('cbo_parent', $parent_options, set_value('cbo_parent', (isset($row->parent_id) ? $row->parent_id : "")), 'class="form-control" id="cbo_parent" ');
                                    ?>
                                </div>
                                <?php echo form_error('cbo_parent'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Role Name</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                    <?php
                                    echo form_input(array('name' => 'role_name', 'class' => 'form-control', 'id' => 'role_name', 'type' => 'text', 'placeholder' => 'Enter User Role Name', 'onblur' => 'blur()'), set_value('role_name', (isset($row->role_name) ? $row->role_name : "")));
                                    ?>
                                </div>
                                <?php echo form_error('role_name'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Status</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                echo form_dropdown('status', $status_options, set_value('status', (isset($row->status) ? $row->status : "")), 'class="form-control" ');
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