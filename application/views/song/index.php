<!--/********************SONG INDEX PAGE*********************/-->
<?php
$status_options = array('-1' => 'ALL', '1' => 'Active', '0' => 'Inactive', '2' => 'Featured Song');
$show_entries = array('' => 'Show Entries', '25' => 25, '50' => 50, '75' => 75, '100' => 100);
$action = $this->uri->segment(2);
$hidden_input = null;
if ($action == 'edit') {
    $hidden_input = array('album_id' => isset($row->album_id) ? $row->album_id : "");
}
$form_attributes = array('method' => 'GET', 'class' => 'form-horizontal', 'id' => 'song_name_form', 'role' => 'form');
?>
<script type="text/javascript">

    $(document).ready(function () {
        $('.album_cursor').css('cursor', 'pointer');

        /* Autocomplete Search Suggestions using bootstrap Typehead */
        $('#song_name').typeahead({
            source: function (query, result)
            {
                $.ajax({
                    url: "<?php echo site_url('Song/ajax_get_song_list_auto') ?>",
                    method: "POST",
                    data: {query: query},
                    dataType: "json",
                    success: function (data)
                    {
                        result($.map(data, function (item) {
                            return item;
                        }));
                    }
                })
            }
        });

        $('#album_name').typeahead({
            source: function (query, result)
            {
                $.ajax({
                    url: "<?php echo site_url('Album/ajax_get_album_list_auto') ?>",
                    method: "POST",
                    data: {query: query},
                    dataType: "json",
                    success: function (data)
                    {
                        result($.map(data, function (item) {
                            return item;
                        }));
                    }
                })
            }
        });

    });

</script>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-default">

            <div class="box-header with-border">
                <?php echo form_open_multipart("Song/index", $form_attributes, $hidden_input); ?>
                <div class="col-md-6">
                    <?php if (isset($search) && ($search == 1)) { ?>
                        <div class="col-sm-12">
                            <?php
                            echo form_input(array('name' => 'song_name', 'class' => 'form-control', 'id' => 'song_name', 'type' => 'text', 'placeholder' => 'Enter Song Name', 'autocomplete' => 'off'), set_value('song_name', (isset($search_data['song_search']) ? $search_data['song_search'] : "")));
                            echo form_error('song_name');
                            ?>
                            <br/>
                            <div id="suggestions">
                                <div id="autoSuggestionsList"></div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="col-md-6">
                    <div class="col-sm-4">
                        <?php
                        echo form_dropdown('status', $status_options, set_value('status', (isset($search_data['status']) ? $search_data['status'] : "")), 'class="form-control" ');
                        ?>
                        <br/>
                    </div>

                    <div class="col-sm-4">
                        <?php
                        echo form_dropdown('show_entries', $show_entries, set_value('show_entries', (isset($search_data['show_entries']) ? $search_data['show_entries'] : "")), 'class="form-control" ');
                        ?>
                        <br/>
                    </div>
                    <div class="col-sm-4">
                        <?php
                        echo form_submit(array('name' => 'submit', 'id' => 'submit', 'class' => 'form-control btn btn-danger pull-right'), 'Search');
                        ?>
                    </div>
                </div>
                <?php echo form_close() ?>
            </div>

            <?php
            $this->load->view('album/album_id_wise_all_song_list_modal');
            ?>

            <div class="box-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>SI#</th>
                                <th>Cover Images</th>
                                <th>Song Details</th>
                                <th>Artist</th>
                                <th>Genre</th>
                                <th>Release Date</th>
                                <!--<th>File</th>--> 
                                <th>Composer</th>                                                                                   
                                <th>Action</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($song_list)) {
                                $serial = isset($counter) ? $counter : 0;
                                foreach ($song_list as $key => $row) {
                                    $serial++;
                                    ?>
                                    <tr>
                                        <td> <?php echo $serial; ?> </td>
                                        <td>
                                            <?php
                                            if (!empty($row['cover_image'])) {
                                                ?>
                                                <img src="<?php echo base_url() . GET_IMAGE_PATH . $row['cover_image'] ?>" class='cover_image_height' border="0" height="80px" width="80px" />
                                            <?php }
                                            ?>

                                        </td>
                                        <td>
                                            <?php
                                            echo isset($row['name']) ? $row['name'] : '';
                                            echo isset($row['name_bn']) ? '<br/>' . $row['name_bn'] : '';
                                            echo isset($row['album_id']) ? '<br/><span class="custom_text_1">Album : <a data-toggle="modal" data-id=' . $row['album_id'] . ' data-target="#modal-default" class="form-content album_id_wise_song_list_modal album_cursor">' . $row['album_name'] . '</a></span>' : '';
                                            echo isset($row['duration']) ? '<br/><span class="custom_text_2">Duration : ' . $row['duration'] . '</span>' : '';
                                            if (isset($row['featured_list']) && ($row['featured_list'] == 1)) {
                                                echo '<br/><span class="custom_text_3">Song Type : Featured Song</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            echo isset($row['artist_name']) ? $row['artist_name'] : '';
                                            echo isset($row['artist_bangla_name']) ? '<br/>' . $row['artist_bangla_name'] : '';
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            if (!empty($row['genre'])) {
                                                $match_type = explode(",", $row['genre']);
                                                $sl = 1;
                                                foreach ($genre_list as $list) {
                                                    if (in_array($list['id'], $match_type)) {
                                                        echo $sl . '.' . '&nbsp;';
                                                        echo $list['name'];
                                                        $sl++;
                                                        echo "<br/>";
                                                    }
                                                }
                                            }
                                            ?>
                                        </td>
                                        <td> <?php echo isset($row['release_date']) ? $row['release_date'] : ''; ?> </td>
                                        <td>
                                            <?php
                                            if (!empty($row['composer_id'])) {
                                                $match_type = explode(",", $row['composer_id']);
                                                $sl = 1;
                                                foreach ($composer_list as $list) {
                                                    if (in_array($list['id'], $match_type)) {
                                                        echo $sl . '.' . '&nbsp;';
                                                        echo $list['name'];
                                                        $sl++;
                                                        echo "<br/>";
                                                    }
                                                }
                                            }
                                            ?>
                                        </td>
                                        <td class="action_custom_class">
                                            <?php
                                            if (isset($row['status']) && ($row['status'] == 1)) {
                                                $status = 0;
                                                echo anchor('Song/set_active_or_inactive/' . $row['song_id'] . '/' . $status, img(), array('class' => 'fa fa-lock fa-lg', 'title' => 'Inactive', 'onclick' => "return confirm('" . INACTIVE_CONFIRMATION_MESSAGE . "')"));
                                            } else {
                                                $status = 1;
                                                echo anchor('Song/set_active_or_inactive/' . $row['song_id'] . '/' . $status, img(), array('class' => 'fa fa-unlock fa-lg', 'title' => 'Active', 'onclick' => "return confirm('" . ACTIVE_CONFIRMATION_MESSAGE . "')"));
                                            }
                                            echo '&nbsp &nbsp' . anchor('Song/edit/' . $row['song_id'], img(), array('class' => 'fa fa-pencil fa-lg', 'title' => 'Edit'));
                                            echo '&nbsp &nbsp' . anchor('Song/delete/' . $row['song_id'], img(), array('class' => 'fa fa-trash fa-lg', 'title' => 'Delete', 'onclick' => "return confirm('" . DELETE_CONFIRMATION_MESSAGE . "')"));
                                            ?>

                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <div class="box-footer">
                <div class="pull-left custom_text_1">
                    <?php echo isset($total_rows) ? $total_rows : ""; ?>
                </div>
                <div class="pull-right">
                    <?php echo $this->pagination->create_links(); ?>
                </div>
            </div>
            <!-- /.box-body -->
        </div>
        <!-- /.box -->
    </div>
</div>
<!--/********************SONG INDEX PAGE*********************/-->
