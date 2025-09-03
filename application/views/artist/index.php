<!--/********************ARTIST INDEX PAGE*********************/-->
<?php
$status_options = array('-1' => 'ALL', '1' => 'Active', '0' => 'Inactive', '2' => 'Top Artist');
$show_entries = array('' => 'Show Entries', '25' => 25, '50' => 50, '75' => 75, '100' => 100);
$form_attributes = array('method' => 'GET', 'class' => 'form-horizontal', 'id' => 'artist_form', 'role' => 'form');
?>
<script type="text/javascript">

    $(document).ready(function () {
        /* Autocomplete Search Suggestions using bootstrap Typehead */
        $('#artist_name').typeahead({
            source: function (query, result)
            {
                $.ajax({
                    url: "<?php echo site_url('Artist/ajax_get_artist_list_auto') ?>",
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
                <?php echo form_open_multipart("Artist/index", $form_attributes); ?>
                <div class="col-md-6">
                    <?php if (isset($search) && ($search == 1)) { ?>
                        <div class="col-sm-12">
                            <?php
                            echo form_input(array('name' => 'artist_name', 'class' => 'form-control', 'id' => 'artist_name', 'type' => 'text', 'placeholder' => 'Enter Album Name', 'onblur' => 'blur()'), set_value('artist_name', (isset($search_data['artist_name']) ? $search_data['artist_name'] : "")));
                            echo form_error('album_name');
                            ?>
                            <br/>
                            <div id="suggestions">
                                <div id="autoSuggestionsList">
                                </div>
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
            $this->load->view('artist/artist_id_wise_all_song_list_modal');
            ?>

            <div class="box-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#SL</th>
                            <th>Cover Image</th>
                            <th>Artist Name</th>
                            <th width="30%">Biography</th>
                            <th>Artist Type</th>
                            <th>Total Songs</th>
                            <th>Set as Top Artist</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($artist_list)) {
                            $serial = isset($counter) ? $counter : 0;
                            foreach ($artist_list as $key => $row) {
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
                                        echo "<br/>";
                                        echo isset($row['name_bn']) ? $row['name_bn'] : '';
                                        if (isset($row['is_top_artist']) && ($row['is_top_artist'] == 1)) {
                                            echo '<br/><span class="custom_text_2">Top Artist &nbsp &nbsp<i class="fa fa-star fa-lg"></i></span>';
                                        }
                                        ?>
                                    </td>
                                    <td> <?php echo isset($row['details']) ? $row['details'] : ''; ?> </td>
                                    <td>
                                        <?php
                                        $match_type = explode(",", $row['artist_type']);
                                        $sl = 1;
                                        foreach ($artist_role_from_user_roles as $list) {
                                            if (in_array($list['id'], $match_type)) {
                                                echo $sl . '.' . '&nbsp;';
                                                echo $list['name'];
                                                $sl++;
                                                echo "<br/>";
                                            }
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="artist_id_wise_song_list_modal btn btn-info" data-id="<?php echo $row['artist_id'] ?>" data-toggle="modal" data-target="#modal-default" data-refresh="true">
                                            <?php echo isset($row['no_of_song']) ? $row['no_of_song'] : ''; ?>
                                        </button>
                                    </td>
                                    <td class="action_custom_class">
                                        <?php
                                        if (isset($row['is_top_artist']) && ($row['is_top_artist'] == 1)) {
                                            $status = 0;
                                            echo anchor('Artist/set_or_unset_top_artist/' . $row['artist_id'] . '/' . $status, img(), array('class' => 'fa fa-toggle-on fa-3x', 'title' => 'UnSet From Top Artist', 'onclick' => "return confirm('Are you sure to set this Artist As top Artist')"));
                                        } else {
                                            $status = 1;
                                            echo anchor('Artist/set_or_unset_top_artist/' . $row['artist_id'] . '/' . $status , img(), array('class' => 'fa fa-toggle-off fa-3x', 'title' => 'Set As Top Artist', 'onclick' => "return confirm('Are you sure to set this Artist As top Artist')"));
                                        }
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
<!--ARTIST INDEX PAGE-->

