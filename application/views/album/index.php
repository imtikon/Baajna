<!--/********************ALBUM INDEX PAGE*********************/-->
<?php
$status_options = array('-1' => 'ALL', '1' => 'Active', '0' => 'Inactive', '2' => 'Virtual Album', '3' => 'Featured Album');
$show_entries = array('' => 'Show Entries', '25' => 25, '50' => 50, '75' => 75, '100' => 100);
$form_attributes = array('method' => 'GET', 'class' => 'form-horizontal', 'id' => 'album_form', 'role' => 'form');
?>
<script type="text/javascript">

    $(document).ready(function () {
        /* Autocomplete Search Suggestions using bootstrap Typehead */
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
                <?php echo form_open_multipart("Album/index", $form_attributes); ?>
                <div class="col-md-6">
                    <?php if (isset($search) && ($search == 1)) { ?>
                        <div class="col-sm-12">
                            <?php
                            echo form_input(array('name' => 'album_name', 'class' => 'form-control', 'id' => 'album_name', 'type' => 'text', 'placeholder' => 'Enter Album Name', 'onblur' => 'blur()'), set_value('album_name', (isset($search_data['album_name']) ? $search_data['album_name'] : "")));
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
            $this->load->view('album/album_id_wise_all_song_list_modal');
            ?>

            <div class="box-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>                                
                            <th>SI#</th>
                            <th>Cover Images</th>
                            <th>Album Title</th>
                            <th width="30%">Details</th>
                            <th>Total Songs</th>
                            <th>Release Date</th>                                                                  
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($album_list)) {
                            $serial = isset($counter) ? $counter : 0;
                            foreach ($album_list as $key => $row) {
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
                                        echo isset($row['name_bn']) ? '<span class="custom_text_1">' . $row['name_bn'] . '</span>' : '';
                                        if (isset($row['is_virtual_album']) && ($row['is_virtual_album'] == 1)) {
                                            echo '<br/><span class="custom_text_2">Album Type : Virtual Album</span>';
                                        }
                                        if (isset($row['is_featured_list']) && ($row['is_featured_list'] == 1)) {
                                            echo '<br/><span class="custom_text_3">Featured Album</span>';
                                        }
                                        ?>
                                    </td>
                                    <td> <?php echo isset($row['details']) ? $row['details'] : ''; ?> </td>
                                    <td><button type="button" class="album_id_wise_song_list_modal btn btn-info" data-id="<?php echo $row['album_id'] ?>" data-toggle="modal" data-target="#modal-default" data-refresh="true">
                                            <?php echo isset($row['no_of_song']) ? $row['no_of_song'] : 0; ?>
                                        </button>
                                    </td>
                                    <!--<td class="text-center"> <?php //echo isset($row['no_of_song']) ? $row['no_of_song'] : '';         ?> </td>-->
                                    <td> <?php echo isset($row['release_date']) ? $row['release_date'] : ''; ?> </td>
                                    <td class="action_custom_class">
                                        <?php
                                        if (isset($row['status']) && ($row['status'] == 1)) {
                                            $status = 0;
                                            echo anchor('Album/set_active_or_inactive/' . $row['album_id'] . '/' . $status, img(), array('class' => 'fa fa-lock fa-lg', 'title' => 'Inactive', 'onclick' => "return confirm('" . INACTIVE_CONFIRMATION_MESSAGE . "')"));
                                        } else {
                                            $status = 1;
                                            echo anchor('Album/set_active_or_inactive/' . $row['album_id'] . '/' . $status, img(), array('class' => 'fa fa-unlock fa-lg', 'title' => 'Active', 'onclick' => "return confirm('" . ACTIVE_CONFIRMATION_MESSAGE . "')"));
                                        }
                                        echo '&nbsp &nbsp' . anchor('Album/edit/' . $row['album_id'], img(), array('class' => 'fa fa-pencil fa-lg', 'title' => 'Edit'));
                                        echo '&nbsp &nbsp' . anchor('Album/delete/' . $row['album_id'], img(), array('class' => 'fa fa-trash fa-lg', 'title' => 'Delete', 'onclick' => "return confirm('" . DELETE_CONFIRMATION_MESSAGE . "')"));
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
<!--/********************ALBUM INDEX PAGE*********************/-->
