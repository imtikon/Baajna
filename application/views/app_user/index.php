<!--/********************APP USER INDEX PAGE*********************/-->
<?php
$show_entries = array('' => 'Show Entries', '25' => 25, '50' => 50, '75' => 75, '100' => 100);
$status_options = array('-1' => 'ALL', '1' => 'Active', '0' => 'Inactive');
$form_attributes = array('method' => 'GET', 'class' => 'form-horizontal', 'id' => 'app_user_form', 'role' => 'form');
?>
<script type="text/javascript">

    $(document).ready(function () {
        /* Autocomplete Search Suggestions using bootstrap Typehead */
        $('#app_user_email').typeahead({
            source: function (query, result)
            {
                $.ajax({
                    url: "<?php echo site_url('App_user/ajax_get_app_user_list_auto') ?>",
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
                <?php echo form_open_multipart("App_user/index", $form_attributes); ?>
                <div class="col-md-6">
                    <div class="col-sm-12">
                        <?php
                        echo form_input(array('name' => 'app_user_email', 'class' => 'form-control', 'id' => 'app_user_email', 'type' => 'text', 'placeholder' => 'Enter App User Email', 'onblur' => 'blur()'), set_value('app_user_email', (isset($search_data['app_user_email']) ? $search_data['app_user_email'] : "")));
                        echo form_error('app_user_email');
                        ?>
                        <br/>
                        <div id="suggestions">
                            <div id="autoSuggestionsList">
                            </div>
                        </div>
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
                            <th>SI#</th>
                            <th>User Full Name</th>
                            <th>User Email</th>
                            <th>Device Name</th>
                            <th>User Device ID</th>
                            <th>User Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($app_user_list)) {
                            $serial = isset($counter) ? $counter : 0;
                            foreach ($app_user_list as $key => $row) {
                                $serial++;
                                ?>
                                <tr>
                                    <td> <?php echo $serial; ?> </td>
                                    <td> <?php echo isset($row['full_name']) ? $row['full_name'] : ''; ?> </td>
                                    <td> <?php echo isset($row['user_email']) ? $row['user_email'] : ''; ?> </td>
                                    <td> <?php echo isset($row['device_name']) ? $row['device_name'] : ''; ?> </td>
                                    <td> <?php echo isset($row['device_id']) ? $row['device_id'] : ''; ?> </td>
                                    <td> <?php
                                        if (isset($row['status'])) {
                                            echo ($row['status'] == 1) ? 'Active' : 'Inactive';
                                        }
                                        ?> 
                                    </td>
                                    <td class="action_custom_class">
                                        <?php
                                        if (isset($row['status']) && ($row['status'] == 1)) {
                                            $status = 0;
                                            echo anchor('App_user/set_active_or_inactive/' . $row['app_user_id'] . '/' . $status, img(), array('class' => 'fa fa-lock fa-lg', 'title' => 'Inactive', 'onclick' => "return confirm('" . INACTIVE_CONFIRMATION_MESSAGE . "')"));
                                        } else {
                                            $status = 1;
                                            echo anchor('App_user/set_active_or_inactive/' . $row['app_user_id'] . '/' . $status, img(), array('class' => 'fa fa-unlock fa-lg', 'title' => 'Active', 'onclick' => "return confirm('" . ACTIVE_CONFIRMATION_MESSAGE . "')"));
                                        }
                                        echo '&nbsp &nbsp &nbsp &nbsp' . anchor('App_user/edit/' . $row['app_user_id'], img(), array('class' => 'fa fa-pencil fa-lg', 'title' => 'Edit'));
                                        echo '&nbsp &nbsp &nbsp &nbsp' . anchor('App_user/delete/' . $row['app_user_id'], img(), array('class' => 'fa fa-trash fa-lg', 'title' => 'Delete', 'onclick' => "return confirm('" . DELETE_CONFIRMATION_MESSAGE . "')"));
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
<!--/********************APP USER INDEX PAGE*********************/-->

