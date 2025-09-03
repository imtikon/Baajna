<?php
$status_options = array('' => 'SELECT STATUS', '1' => 'Active', '0' => 'Inactive');
$action = $this->uri->segment(2);
$hidden_input = null;
$form_attributes = array('class' => 'form-horizontal', 'id' => 'album_form');
if ($action == 'edit') {
    $hidden_input = array('album_id' => isset($row->album_id) ? $row->album_id : "");
}
?>
<script type="text/javascript">
    $(document).ready(function () {
        /***** check_artist_name_exist *****/
        $("#name").blur(function () {
            var eng_name = $("#name").val();
            if (eng_name != '') {
                $.post("<?php echo site_url('Album/ajax_check_album_name_exist') ?>", {english_name: eng_name},
                        function (data)
                        {
                            if (data.status == 'failure')
                            {
                                $('#name').val("");
                                alert(data.message);

                            }
                        }, "json")
            }
        });

        /***** check_artist_bangla_name_exist *****/
        $("#name_bn").blur(function () {
            var bn_name = $("#name_bn").val();
            if (bn_name != '') {
                $.post("<?php echo site_url('Album/ajax_check_album_bangla_name_exist') ?>", {bangla_name: bn_name},
                        function (data)
                        {
                            if (data.status == 'failure')
                            {
                                $('#name_bn').val("");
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
                <?php echo form_open_multipart("Album/$action", $form_attributes, $hidden_input); ?>

                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?php echo isset($headline) ? $headline : ""; ?></h3>
                    </div>
                    <div class="panel-body">

                        <div class="panel-heading"></div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Album Name</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                    <?php
                                    echo form_input(array('name' => 'name', 'class' => 'form-control', 'id' => 'name', 'type' => 'text', 'placeholder' => 'Enter Album Name', 'onblur' => 'blur()'), set_value('name', (isset($row->name) ? $row->name : "")));
                                    ?>
                                </div>
                                <?php echo form_error('name'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Album Name Bangla</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                    <?php
                                    echo form_input(array('name' => 'name_bn', 'class' => 'form-control', 'id' => 'name_bn', 'placeholder' => 'Enter Album Name in Bangla', 'onblur' => 'blur()'), set_value('name_bn', (isset($row->name_bn) ? $row->name_bn : "")));
                                    ?>
                                </div>
                                <?php echo form_error('name_bn'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Album Profile</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                echo form_textarea(array('name' => 'details', 'class' => 'form-control', 'rows' => '1', 'id' => 'details', 'placeholder' => 'Album Biography in English',), set_value('details', isset($row->details) ? $row->details : ""));
                                echo form_error('details');
                                ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Album Profile Bangla</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                echo form_textarea(array('name' => 'details_bn', 'class' => 'form-control', 'rows' => '1', 'id' => 'details_bn', 'placeholder' => 'Album Biography in Bangla',), set_value('details_bn', isset($row->details_bn) ? $row->details_bn : ""));
                                echo form_error('details_bn');
                                ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Release Date</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-calendar"></span></span>
                                    <?php
                                    $release_date = array('name' => 'release_date', 'id' => 'datepicker', 'class' => 'form-control datepicker', 'placeholder' => 'yyyy-mm-dd',);
                                    echo form_input($release_date, set_value('release_date', isset($row->release_date) ? $row->release_date : ""));
                                    ?>
                                </div>
                                <?php echo form_error('release_date'); ?>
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
                            <label class="col-md-3 col-xs-12 control-label">Is album Virtual</label>
                            <div class="col-md-6 col-xs-12">
                                <label class="check">
                                    <?php
                                    $is_checked = FALSE;
                                    if ((isset($_POST) && isset($_POST['is_virtual_album'])) || (isset($row->is_virtual_album) && ($row->is_virtual_album == 1) )) {
                                        $is_checked = 'checked';
                                    }
                                    $is_virtual = array(
                                        "name" => "is_virtual_album",
                                        'class' => 'icheckbox',
                                        'checked' => $is_checked,
                                        'value' => 1,
                                    );
                                    echo form_checkbox($is_virtual) . '&nbsp;&nbsp;&nbsp;';
                                    ?>
                                    Please check it if album is Virtual
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Add to featured play list</label>
                            <div class="col-md-6 col-xs-12">
                                <label class="check">
                                    <?php
                                    $is_checked = FALSE;
                                    if ((isset($_POST) && isset($_POST['is_featured_list'])) || (isset($row->is_featured_list) && ($row->is_featured_list == 1))) {
                                        $is_checked = 'checked';
                                    }
                                    $is_featured_list = array(
                                        "name" => "is_featured_list",
                                        'class' => 'icheckbox',
                                        'checked' => $is_checked,
                                        'value' => 1,
                                    );
                                    echo form_checkbox($is_featured_list) . '&nbsp;&nbsp;&nbsp;';
                                    ?>
                                    Please check it if want to add featured play list</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Upload Album Cover Image</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="col-sm-3">
                                    <?php
                                    $file = array('name' => 'cover_image', 'id' => 'filename', 'title' => 'Browse file', 'class' => 'fileinput btn-warning');
                                    echo form_upload($file);
                                    ?> 
                                </div>
                                <?php echo form_error('cover_image'); ?>
                            </div>
                        </div>
                        <?php
                        if (isset($row->cover_image)) {
                            ?>
                            <div class='form-group'>
                                <label class="col-md-3 col-xs-12 control-label">Album Cover Image</label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="col-sm-3">
                                        <?php echo "<img height='100' width='100' margin='20px' border='1px' src='" . base_url() . GET_IMAGE_PATH . $row->cover_image . "'>";
                                        ?> 
                                    </div>
                                </div>

                            </div>
                        <?php } ?>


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
                <?php echo form_close() ?>
            </div>
        </div>
    </div>
</div>
