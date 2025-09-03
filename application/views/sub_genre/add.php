<?php
$status_options = array('' => 'SELECT STATUS', '1' => 'Active', '0' => 'Inactive');
$genre_options = array('' => 'SELECT GENRE');
if (isset($genre_list)) {
    foreach ($genre_list as $genre_row) {
        $genre_options[$genre_row['id']] = $genre_row['name'];
    }
}
$action = $this->uri->segment(2);
$hidden_input = null;
if ($action == 'edit') {
    $hidden_input = array('sub_genre_id' => $row->sub_genre_id);
}
$form_attributes = array('class' => 'form-horizontal', 'id' => 'Sub_Genre_form');
?>
<script type="text/javascript">
    $(document).ready(function () {
        /***** check_artist_name_exist *****/
        $("#name").blur(function () {
            var eng_name = $("#name").val();
            if (eng_name != '') {
                $.post("<?php echo site_url('Genre/ajax_check_sub_genre_name_exist') ?>", {english_name: eng_name},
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
                $.post("<?php echo site_url('Genre/ajax_check_sub_genre_bangla_name_exist') ?>", {bangla_name: bn_name},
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
                <?php echo form_open_multipart("Sub_genre/$action", $form_attributes, $hidden_input); ?>

                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?php echo isset($headline) ? $headline : ""; ?></h3>
                    </div>
                    <div class="panel-body">

                        <div class="panel-heading"></div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Sub Genre Name</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                    <?php
                                    echo form_input(array('name' => 'name', 'class' => 'form-control', 'id' => 'name', 'type' => 'text', 'placeholder' => 'Enter Sub Genre Name', 'onblur' => 'blur()'), set_value('name', (isset($row->name) ? $row->name : "")));
                                    ?>

                                </div>
                                <?php echo form_error('name'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Sub Genre Name Bangla</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                    <?php
                                    echo form_input(array('name' => 'name_bn', 'class' => 'form-control', 'id' => 'name_bn', 'placeholder' => 'Enter Sub Genre Name in Bangla', 'onblur' => 'blur()'), set_value('name_bn', (isset($row->name_bn) ? $row->name_bn : "")));
                                    ?>
                                </div>
                                <?php echo form_error('name_bn'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Select Genre</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                echo form_dropdown('genre_id', $genre_options, set_value('genre_id', (isset($row->genre_id) ? $row->genre_id : "")), 'class="form-control" ');
                                echo form_error('genre_id');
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
                            <label class="col-md-3 col-xs-12 control-label">Upload Sub Genre Cover Image</label>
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
                                <label class="col-md-3 col-xs-12 control-label">Genre Cover Image</label>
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
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
