<?php
$action = $this->uri->segment(2);
if ($action != "edit") {
    $form_attributes = array('class' => 'form-horizontal', 'id' => 'song_form', 'onsubmit' => 'return validate_input_file()');
    $track_options = array('' => 'SELECT TRACK NO.');
} else {
    $track_options = array('', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20');
    $form_attributes = array('class' => 'form-horizontal', 'id' => 'song_form');
}
$hidden_input = null;
if ($action == 'edit') {
    $hidden_input = array('song_id' => isset($row->song_id) ? $row->song_id : "");
}
$artist_combo = array();
$genre_combo = array();
$distributor_combo = array();
$composer_combo = array();
$album_options = array('' => 'SELECT AN ALBUM');
$country_options = array('' => 'SELECT COUNTRY');
$language_options = array('' => 'SELECT LANGUAGE');
$noc_options = array('' => 'SELECT NOC', '1' => 'YES', '0' => 'NO');
$status_options = array('' => 'SELECT STATUS', '1' => 'Active', '0' => 'Inactive');

if (isset($album_list)) {
    foreach ($album_list as $album_row) {
        $album_options[$album_row['id']] = $album_row['name'];
    }
}

if (isset($artist_list)) {
    foreach ($artist_list as $artist_row) {
        $artist_combo[$artist_row['id']] = $artist_row['name'];
    }
}
if (isset($genre_list)) {
    foreach ($genre_list as $genre_row) {
        $genre_combo[$genre_row['id']] = $genre_row['name'];
    }
}
if (isset($composer_list)) {
    foreach ($composer_list as $composer_row) {
        $composer_combo[$composer_row['id']] = $composer_row['name'];
    }
}

if (isset($distributor_list)) {
    foreach ($distributor_list as $distributor_row) {
        $distributor_combo[$distributor_row['id']] = $distributor_row['name'];
    }
}

if (isset($country_list)) {
    foreach ($country_list as $country_row) {
        $country_options[$country_row['id']] = $country_row['name'];
    }
}
if (isset($language_list)) {
    foreach ($language_list as $language_row) {
        $language_options[$language_row['id']] = $language_row['name'];
    }
}
?>

<script type="text/javascript">
    $(document).ready(function () {
        //Album Change to Drag Out Track Number
        $("#album_id").change(function () {
            var selected_album_id = $("#album_id").val();
            if (selected_album_id === "") {
                $("#track_number").prop('disabled', true);
            } else {
                $.post("<?php echo site_url('Song/ajax_get_track_number') ?>", {album_id: selected_album_id},
                        function (data) {
                            //console.log(data.track_list);
                            $('#track_number').empty();
                            if (data.status == 'success') {
                                $("#track_number").prop('disabled', false);
                                $('#track_number').append('<option value = "">------Select A Track Number------</option>');
                                if (data.track_list.length >= 1) {
                                    for (var i = 0; i < data.track_list.length; i++) {
                                        $('#track_number').append('<option value = \"' + data.track_list[i] + '\">' + data.track_list[i] + '</option>');
                                    }
                                }
                            } else {
                                $("#track_number").prop('disabled', true);
                            }
                        }, "json");
            }
        });

        /***** check_song_name_exist *****/
        $("#name").blur(function () {
            var eng_name = $("#name").val();
            if (eng_name != '') {
                $.post("<?php echo site_url('Song/ajax_check_song_name_exist') ?>", {english_name: eng_name},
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

        /***** check_song_bangla_name_exist *****/
        $("#name_bn").blur(function () {
            var bn_name = $("#name_bn").val();
            if (bn_name != '') {
                $.post("<?php echo site_url('Song/ajax_check_song_bangla_name_exist') ?>", {bangla_name: bn_name},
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

        /***** check_song_name_exist *****/
        $("#genre_id").blur(function () {
            var eng_name = $("#genre_id").val();
            alert("ggdjsd");
            if (eng_name != '') {
                $.post("<?php echo site_url('Song/ajax_check_song_name_exist') ?>", {english_name: eng_name},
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


    });

    function validate_input_file()
    {
        var result = true;
        if ($('#file_name').val() == "") {
            alert("Please select Mp3 Audio file");
            result = false;
        } else if ($('#encrypt_file').val() == "") {
            alert("Please select Encrypted Mp3 Audio file");
            result = false;
        }
        return result;
    }

</script>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-default">
            <div class="box-body">
                <?php echo form_open_multipart("Song/$action", $form_attributes, $hidden_input); ?>

                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?php echo isset($headline) ? $headline : ""; ?></h3>
                    </div>
                    <div class="panel-body">

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Audio MP3 File</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
//                            $mp3_file = array('name' => 'file_name', 'id' => 'file_name', 'title' => 'Browse MP3 File', 'class' => 'fileinput btn-warning');
//                            echo form_upload($mp3_file, set_value('file_name', (isset($row->file_name) ? $row->file_name : ""))) . form_error('file_name');
                                echo form_input(array('name' => 'file_name', 'class' => 'fileinput btn-warning', 'id' => 'file_name', 'type' => 'file', 'title' => 'Browse Mp3 File Encrypted'), set_value('file_name', (isset($row->file_name) ? $row->file_name : "")));
                                ?>  
                            </div>
                        </div>

                        <?php
                        if (isset($row->file_name)) {
                            ?>
                            <div class='form-group'>
                                <label class="col-md-3 col-xs-12 control-label">Audio Mp3 File</label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="col-sm-3">
                                        <?php echo '<a target="_blank" href=' . base_url() . GET_MP3 . $row->file_name . ' title="Play"><i class="fa fa-music fa-4x"></i></a>';
                                        ?>
                                    </div>
                                </div>

                            </div>
                        <?php } ?>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Mp3 File Encrypted</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
//                            $encrypt_mp3_file = array('name' => 'encrypt_file', 'id' => 'encrypt_file', 'title' => 'Browse Mp3 File Encrypted', 'class' => 'fileinput btn-info');
//                            echo form_upload($encrypt_mp3_file, set_value('encrypt_file', (isset($row->encrypt_file) ? $row->encrypt_file : ""))) . form_error('encrypt_file');
                                echo form_input(array('name' => 'encrypt_file', 'class' => 'fileinput btn-info', 'id' => 'encrypt_file', 'type' => 'file', 'title' => 'Browse Mp3 File Encrypted'), set_value('encrypt_file', (isset($row->encrypt_file) ? $row->encrypt_file : "")));
                                ?>  
                            </div>
                        </div>

                        <?php
                        if (isset($row->encrypt_file)) {
                            ?>
                            <div class='form-group'>
                                <label class="col-md-3 col-xs-12 control-label">Encrypted  Mp3 File</label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="col-sm-3">
                                        <?php echo '<a target="_blank" href=' . base_url() . GET_MP3 . $row->encrypt_file . ' title="Play"><i class="fa fa-music fa-4x"></i></a>';
                                        ?>
                                    </div>
                                </div>

                            </div>
                        <?php } ?>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Song Cover Image</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
//                            $cover_image = array('name' => 'cover_image', 'id' => 'cover_image', 'title' => 'Browse Cover Image', 'class' => 'fileinput btn-danger');
//                            echo form_upload($cover_image, set_value('cover_image', (isset($row->cover_image) ? $row->cover_image : ""))) . form_error('cover_image');

                                echo form_input(array('name' => 'cover_image', 'class' => 'fileinput btn-danger', 'id' => 'cover_image', 'type' => 'file', 'title' => 'Browse Cover Image'), set_value('cover_image', (isset($row->cover_image) ? $row->cover_image : "")));
                                ?>  
                            </div>
                        </div>

                        <?php
                        if (isset($row->cover_image)) {
                            ?>
                            <div class='form-group'>
                                <label class="col-md-3 col-xs-12 control-label">Song Cover Image</label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="col-sm-3">
                                        <?php echo "<img height='100' width='100' margin='20px' border='1px' src='" . base_url() . GET_IMAGE_PATH . $row->cover_image . "'>";
                                        ?> 
                                    </div>
                                </div>

                            </div>
                        <?php } ?>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Song Title</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                    <?php
                                    echo form_input(array('name' => 'name', 'class' => 'form-control', 'id' => 'name', 'type' => 'text', 'placeholder' => 'Enter Song Title', 'onblur' => 'blur()'), set_value('name', (isset($row->name) ? $row->name : "")));
                                    ?>
                                </div>
                                <?php echo form_error('name'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Song Title in Bangla</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                    <?php
                                    echo form_input(array('name' => 'name_bn', 'class' => 'form-control', 'id' => 'name_bn', 'placeholder' => 'Enter Song Title in Bangla', 'onblur' => 'blur()'), set_value('name_bn', (isset($row->name_bn) ? $row->name_bn : "")));
                                    ?>
                                </div>
                                <?php echo form_error('name_bn'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Song Details</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                echo form_textarea(array('name' => 'details', 'class' => 'form-control', 'rows' => '2', 'id' => 'details', 'placeholder' => 'Song Details in English'), set_value('details', isset($row->details) ? $row->details : ""));
                                echo form_error('details');
                                ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Song Details in Bangla</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                echo form_textarea(array('name' => 'details_bn', 'class' => 'form-control', 'rows' => '2', 'id' => 'details_bn', 'placeholder' => 'Song Details in Bangla'), set_value('details_bn', isset($row->details_bn) ? $row->details_bn : ""));
                                echo form_error('details_bn');
                                ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Select Artist</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                if (isset($_POST) && isset($_POST['artist'])) {
                                    $artist_type = implode(',', $_POST['artist']);
                                    $selected_artist_type = explode(",", $artist_type);
                                } elseif (isset($row->artist_id)) {
                                    $selected_artist_type = explode(",", $row->artist_id);
                                }
                                echo form_dropdown('artist[]', $artist_combo, set_value('artist', (isset($selected_artist_type) ? $selected_artist_type : "")), 'style="width:100%" class="select2" multiple="multiple" data-placeholder="Select an artist" ');
                                echo form_error('artist[]');
                                ?>
                            </div>
                        </div>

                        <div class = "form-group">
                            <label class = "col-md-3 col-xs-12 control-label">Select Album</label>
                            <div class = "col-md-6 col-xs-12">
                                <div class = "input-group">
                                    <span class = "input-group-addon"><i class = "fa fa-caret-down" aria-hidden = "true"></i></span>
                                    <?php
                                    echo form_dropdown('album_id', $album_options, set_value('album_id', (isset($row->album_id) ? $row->album_id : "")), 'id="album_id" class="form-control" ');
                                    ?>
                                </div>
                                <?php echo form_error('album_id'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Select Track No</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-caret-down" aria-hidden="true"></i></span>
                                    <?php
                                    echo form_dropdown('track_number', $track_options, set_value('track_number', (isset($row->track_number) ? $row->track_number : "")), 'id="track_number" class="form-control" ');
                                    ?>
                                </div>
                                <?php echo form_error('track_number'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Song Release Date</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><span class="fa fa-calendar"></span></span>
                                    <?php
                                    $release_date = array('name' => 'release_date', 'id' => 'datepicker', 'class' => 'form-control datepicker', 'placeholder' => 'Album Release Date');
                                    echo form_input($release_date, set_value('release_date', isset($row->release_date) ? $row->release_date : ""));
                                    ?>
                                </div>
                                <?php echo form_error('release_date'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Songs Duration</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group bootstrap-timepicker">
                                    <span class="input-group-addon"><span class="fa fa-clock-o"></span></span>
                                    <?php
                                    $duration = array('name' => 'duration', 'readonly' => 'readonly', 'id' => 'duration', 'class' => 'form-control', 'placeholder' => 'Song Duration');
                                    echo form_input($duration, set_value('duration', isset($row->duration) ? $row->duration : ""));
                                    ?>
                                </div>
                                <?php echo form_error('duration'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Select Genre</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                if (isset($_POST) && isset($_POST['genre'])) {
                                    $genre_type = implode(',', $_POST['genre']);
                                    $selected_genre_type = explode(",", $genre_type);
                                } elseif (isset($row->genre)) {
                                    $selected_genre_type = explode(",", $row->genre);
                                }
                                echo form_dropdown('genre[]', $genre_combo, set_value('genre', (isset($selected_genre_type) ? $selected_genre_type : "")), ' class="form-control select2" multiple="multiple" onblur="blur()" id="genre_id" style="width:100%" data-placeholder="Select a Genre" ');
                                echo form_error('genre[]');
                                ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Select Distributor</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                if (isset($_POST) && isset($_POST['distributor'])) {
                                    $distributor_type = implode(',', $_POST['distributor']);
                                    $selected_distributor_type = explode(",", $distributor_type);
                                } elseif (isset($row->distributor_id)) {
                                    $selected_distributor_type = explode(",", $row->distributor_id);
                                }
                                echo form_dropdown('distributor[]', $distributor_combo, set_value('distributor', (isset($selected_distributor_type) ? $selected_distributor_type : "")), 'style="width:100%" class="select2" multiple="multiple" data-placeholder="Select a Distributor" ');
                                echo form_error('distributor');
                                ?>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Select Composer</label>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                if (isset($_POST) && isset($_POST['composer'])) {
                                    $composer_type = implode(',', $_POST['composer']);
                                    $selected_composer_type = explode(",", $composer_type);
                                } elseif (isset($row->composer_id)) {
                                    $selected_composer_type = explode(",", $row->composer_id);
                                }
                                echo form_dropdown('composer[]', $composer_combo, set_value('composer', (isset($selected_composer_type) ? $selected_composer_type : "")), 'style="width:100%" class="select2" multiple="multiple" data-placeholder="Select a Composer" ');
                                echo form_error('composer');
                                ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Select Country</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-globe" aria-hidden="true"></i></span>
                                    <?php
                                    echo form_dropdown('country_list', $country_options, set_value('country_list', (isset($row->country_id) ? $row->country_id : "")), 'class="form-control" ');
                                    ?>
                                </div>
                                <?php echo form_error('country_list'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Select Language</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-language" aria-hidden="true"></i></span>
                                    <?php
                                    echo form_dropdown('language_list', $language_options, set_value('language_list', (isset($row->language_id) ? $row->language_id : "")), 'class="form-control" ');
                                    ?>
                                </div>
                                <?php echo form_error('language_list'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Select NOC (YES/NO)</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-caret-down" aria-hidden="true"></i></span>
                                    <?php
                                    echo form_dropdown('noc', $noc_options, set_value('noc', (isset($row->noc) ? $row->noc : "")), 'class="form-control" ');
                                    ?>
                                </div>
                                <?php echo form_error('noc'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Status</label>
                            <div class="col-md-6 col-xs-12">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-caret-down" aria-hidden="true"></i></span>
                                    <?php
                                    echo form_dropdown('status', $status_options, set_value('status', (isset($row->status) ? $row->status : "")), 'class="form-control" ');
                                    ?>
                                </div>
                                <?php echo form_error('status'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Add to featured play list</label>
                            <div class="col-md-6 col-xs-12">
                                <label class="check">
                                    <?php
                                    $is_checked = FALSE;
                                    if ((isset($_POST) && isset($_POST['featured_list'])) || (isset($row->featured_list) && ($row->featured_list == 1))) {
                                        $is_checked = 'checked';
                                    }
                                    $is_featured_list = array(
                                        "name" => "featured_list",
                                        'class' => 'icheckbox',
                                        'checked' => $is_checked,
                                        'value' => 1,
                                    );
                                    echo form_checkbox($is_featured_list) . '&nbsp;&nbsp;&nbsp;';
                                    ?>
                                    Please check it if want to add featured play list</label>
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
                    <?php echo form_close() ?>
                </div>
            </div>
        </div>
    </div>
</div>


