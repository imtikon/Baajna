<!--/********************ROYALTY HOLDER INDEX PAGE*********************/-->
<?php
$status_options = array('-1' => 'ALL', '1' => 'Active', '0' => 'Inactive', '5' => 'Singer', '7' => 'Composer', '6' => 'Distributor');
$show_entries = array('' => 'Show Entries', '25' => 25, '50' => 50, '75' => 75, '100' => 100);
$form_attributes = array('method' => 'GET', 'class' => 'form-horizontal', 'id' => 'royalty_holder', 'role' => 'form');
?>
<script type="text/javascript">
    $(document).ready(function () {
        /* Autocomplete Search Suggestions using bootstrap Typehead */
        $('#royalty_holder_name').typeahead({
            source: function (query, result)
            {
                $.ajax({
                    url: "<?php echo site_url('Royalty_holder/ajax_get_royalty_holder_list_auto') ?>",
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
                <?php echo form_open_multipart("Royalty_holder/index", $form_attributes); ?>
                <div class="col-md-6">
                    <div class="col-sm-12">
                        <?php
                        echo form_input(array('name' => 'royalty_holder_name', 'class' => 'form-control', 'id' => 'royalty_holder_name', 'type' => 'text', 'placeholder' => 'Enter Royalty Holder Name', 'onblur' => 'blur()'), set_value('royalty_holder_name', (isset($search_data['royalty_holder_name']) ? $search_data['royalty_holder_name'] : "")));
                        ?>
                        <br/>
                    </div>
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
                            <th>#SL</th>
                            <th>Cover Image</th>
                            <th>Royalty Holder Name</th>
                            <th width="30%">Biography</th>
                            <th>Royalty Holder Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($royalty_holder_list)) {
                            $serial = isset($counter) ? $counter : 0;
                            foreach ($royalty_holder_list as $key => $row) {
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
                                        ?>
                                    </td>
                                    <td> <?php echo isset($row['details']) ? $row['details'] : ''; ?> </td>
                                    <td>
                                        <?php
                                        $match_type = explode(",", $row['royalty_role']);
                                        $sl = 1;
                                        foreach ($royalty_role_from_user_roles as $list) {
                                            if (in_array($list['id'], $match_type)) {
                                                echo $sl . '.' . '&nbsp;';
                                                echo $list['name'];
                                                $sl++;
                                                echo "<br/>";
                                            }
                                        }
                                        ?>
                                    </td>
                                    <td class="action_custom_class">
                                        <?php
                                        if (isset($row['status']) && ($row['status'] == 1)) {
                                            $status = 0;
                                            echo anchor('Royalty_holder/set_active_or_inactive/' . $row['royalty_holder_id'] . '/' . $status, img(), array('class' => 'fa fa-lock fa-lg', 'title' => 'Inactive', 'onclick' => "return confirm('" . INACTIVE_CONFIRMATION_MESSAGE . "')"));
                                        } else {
                                            $status = 1;
                                            echo anchor('Royalty_holder/set_active_or_inactive/' . $row['royalty_holder_id'] . '/' . $status, img(), array('class' => 'fa fa-unlock fa-lg', 'title' => 'Active', 'onclick' => "return confirm('" . ACTIVE_CONFIRMATION_MESSAGE . "')"));
                                        }
                                        echo '&nbsp &nbsp' . anchor('Royalty_holder/edit/' . $row['royalty_holder_id'], img(), array('class' => 'fa fa-pencil fa-lg', 'title' => 'Edit'));
                                        echo '&nbsp &nbsp' . anchor('Royalty_holder/delete/' . $row['royalty_holder_id'], img(), array('class' => 'fa fa-trash fa-lg', 'title' => 'Delete', 'onclick' => "return confirm('" . DELETE_CONFIRMATION_MESSAGE . "')"));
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

