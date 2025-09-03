<?php
$royalty_role_options = array();
$status_options = array('' => 'SELECT STATUS', '1' => 'Active', '0' => 'Inactive');
if (isset($royalty_role_from_user_roles)) {
    foreach ($royalty_role_from_user_roles as $rows) {
        $royalty_role_options[$rows['id']] = $rows['name'];
    }
}
$action = $this->uri->segment(2);
$hidden_input = null;
$form_attributes = array('class' => 'form-horizontal', 'id' => 'royalty_holder_form');
if ($action == 'edit') {
    $hidden_input = array('royalty_holder_id' => isset($row->royalty_holder_id) ? $row->royalty_holder_id : "");
}
?>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-default">
            <div class="box-body">
                <?php echo form_open_multipart("Royalty_holder/$action", $form_attributes, $hidden_input); ?>

                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?php echo isset($headline) ? $headline : ""; ?></h3>
                    </div>
                    <div class="panel-body">

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Royalty Holder Name</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                    <?php
                                    echo form_input(array('name' => 'name', 'class' => 'form-control', 'id' => 'name', 'type' => 'text', 'placeholder' => 'Enter Royalty Holder Name', 'onblur' => 'blur()'), set_value('name', (isset($row->name) ? $row->name : "")));
                                    ?>
                                </div>
                                <?php echo form_error('name'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Royalty Holder Name Bangla</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                    <?php
                                    echo form_input(array('name' => 'name_bn', 'class' => 'form-control', 'id' => 'name_bn', 'placeholder' => 'Enter Royalty Holder Name in Bangla', 'onblur' => 'blur()'), set_value('name_bn', (isset($row->name_bn) ? $row->name_bn : "")));
                                    ?>
                                </div>
                                <?php echo form_error('name_bn'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Royalty Holder Profile</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                echo form_textarea(array('name' => 'details', 'class' => 'form-control', 'rows' => '2', 'id' => 'details', 'placeholder' => 'Royalty Holder Biography in English'), set_value('details', isset($row->details) ? $row->details : ""));
                                echo form_error('details');
                                ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Royalty Holder Profile Bangla</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                echo form_textarea(array('name' => 'details_bn', 'class' => 'form-control', 'rows' => '2', 'id' => 'details', 'placeholder' => 'Royalty Holder Biography in Bangla'), set_value('details', isset($row->details) ? $row->details : ""));
                                echo form_error('details_bn');
                                ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Select Role of Royalty Holder</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                if (isset($_POST) && isset($_POST['royalty_role'])) {
                                    $type = implode(',', $_POST['royalty_role']);
                                    $selected_type = explode(",", $type);
                                } elseif (isset($row->royalty_role)) {
                                    $selected_type = explode(",", $row->royalty_role);
                                }
                                echo form_dropdown('royalty_role[]', $royalty_role_options, set_value('royalty_role[]', (isset($selected_type) ? $selected_type : "")), 'data-placeholder="Select roles for Royalty Holder" style="width:100%" class="select2" multiple="multiple" ');
                                echo form_error('royalty_role[]');
                                ?>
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

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Upload Royalty Holder Cover Image</label>
                            <div class="col-md-3 col-xs-12">
                                <?php
                                $file = array('name' => 'cover_image', 'id' => 'filename', 'title' => 'Browse file', 'class' => 'fileinput btn-warning');
                                echo form_upload($file);
                                ?>
                                <?php echo form_error('cover_image'); ?>
                            </div>
                        </div>

                        <?php
                        if (isset($row->cover_image)) {
                            ?>
                            <div class='form-group'>
                                <label class="col-md-3 col-xs-12 control-label">Royalty Holder Cover Image</label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="col-sm-3">
                                        <?php echo "<img height='100' width='100' margin='20px' border='1px' src='" . base_url() . GET_IMAGE_PATH . $row->cover_image . "'>";
                                        ?> 
                                    </div>
                                </div>

                            </div>
                        <?php } ?>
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
                    <?php echo form_close() ?>
                </div>
            </div>
        </div>
    </div>
</div>


