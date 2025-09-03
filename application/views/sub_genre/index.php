<!--/********************GENRE INDEX PAGE*********************/-->
<?php
$status_options = array('-1' => 'ALL', '1' => 'Active', '0' => 'Inactive');
$show_entries = array('' => 'Show Entries', '25' => 25, '50' => 50, '75' => 75, '100' => 100);
$form_attributes = array('method' => 'GET', 'class' => 'form-horizontal', 'id' => 'genre_form', 'role' => 'form');
?>

<script type="text/javascript">

    $(document).ready(function () {
        /* Autocomplete Search Suggestions using bootstrap Typehead */
        $('#sub_genre_name').typeahead({
            source: function (query, result)
            {
                $.ajax({
                    url: "<?php echo site_url('Sub_genre/ajax_get_sub_genre_list_auto') ?>",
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
                <?php echo form_open_multipart("Sub_genre/index", $form_attributes); ?>
                <div class="col-md-6">
                    <?php if (isset($search) && ($search == 1)) { ?>
                        <div class="col-sm-12">
                            <?php
                            echo form_input(array('name' => 'sub_genre_name', 'class' => 'form-control', 'id' => 'sub_genre_name', 'type' => 'text', 'placeholder' => 'Enter Sub Genre Name', 'onblur' => 'blur()'), set_value('sub_genre_name', (isset($search_data['sub_genre_name']) ? $search_data['sub_genre_name'] : "")));
                            echo form_error('genre_name');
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

            <div class="box-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>                                
                            <th>SI#</th>
                            <th>Cover Images</th>
                            <th>Sub Genre Title</th>
                            <th>Sub Genre Title Bangla</th>
                            <th>Total Songs</th>                                                              
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($sub_genre_list)) {
                            $serial = isset($counter) ? $counter : 0;
                            foreach ($sub_genre_list as $key => $row) {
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
                                    <td> <?php echo isset($row['name']) ? $row['name'] : ''; ?> </td>
                                    <td> <?php echo isset($row['name_bn']) ? $row['name_bn'] : ''; ?> </td>
                                    <td class="text-center"> <?php echo isset($row['no_of_song']) ? $row['no_of_song'] : ''; ?> </td>
                                    <td class="action_custom_class">
                                        <?php
                                        if (isset($row['status']) && ($row['status'] == 1)) {
                                            $status = 0;
                                            echo anchor('Sub_genre/set_active_or_inactive/' . $row['sub_genre_id'] . '/' . $status, img(), array('class' => 'fa fa-lock fa-lg', 'title' => 'Inactive', 'onclick' => "return confirm('" . INACTIVE_CONFIRMATION_MESSAGE . "')"));
                                        } else {
                                            $status = 1;
                                            echo anchor('Sub_genre/set_active_or_inactive/' . $row['sub_genre_id'] . '/' . $status, img(), array('class' => 'fa fa-unlock fa-lg', 'title' => 'Active', 'onclick' => "return confirm('" . ACTIVE_CONFIRMATION_MESSAGE . "')"));
                                        }
                                        echo '&nbsp &nbsp &nbsp &nbsp' . anchor('Sub_genre/edit/' . $row['sub_genre_id'], img(), array('class' => 'fa fa-pencil fa-lg', 'title' => 'Edit'));
                                        echo '&nbsp &nbsp &nbsp &nbsp' . anchor('Sub_genre/delete/' . $row['sub_genre_id'], img(), array('class' => 'fa fa-trash fa-lg', 'title' => 'Delete', 'onclick' => "return confirm('" . DELETE_CONFIRMATION_MESSAGE . "')"));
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
                    <?php echo $total_rows; ?>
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
<!--/********************GENRE INDEX PAGE*********************/-->

