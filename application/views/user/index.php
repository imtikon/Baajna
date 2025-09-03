<!--/********************USER INDEX PAGE*********************/-->
<?php
$status_options = array('-1' => 'ALL', '1' => 'Active', '0' => 'Inactive');
?>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-default">

            <div class="box-header with-border"></div>

            <div class="box-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>                                
                            <th>SI#</th>
                            <th>User Full Name</th>
                            <th width="20%">User Role</th>
                            <th>User Name</th>
                            <th>User Email</th>
                            <th>User Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($user_list)) {
                            $serial = isset($counter) ? $counter : 0;
                            foreach ($user_list as $key => $row) {
                                $serial++;
                                ?>
                                <tr>
                                    <td> <?php echo $serial; ?> </td>
                                    <td> <?php echo isset($row['name']) ? $row['name'] : ''; ?> </td>
                                    <td> <?php echo isset($row['user_role']) ? $row['user_role'] : ''; ?> </td>
                                    <td> <?php echo isset($row['user_name']) ? $row['user_name'] : ''; ?> </td>
                                    <td> <?php echo isset($row['user_email']) ? $row['user_email'] : ''; ?> </td>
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
                                            echo anchor('User/set_active_or_inactive/' . $row['user_id'] . '/' . $status, img(), array('class' => 'fa fa-lock fa-lg', 'title' => 'Inactive', 'onclick' => "return confirm('" . INACTIVE_CONFIRMATION_MESSAGE . "')"));
                                        } else {
                                            $status = 1;
                                            echo anchor('User/set_active_or_inactive/' . $row['user_id'] . '/' . $status, img(), array('class' => 'fa fa-unlock fa-lg', 'title' => 'Active', 'onclick' => "return confirm('" . ACTIVE_CONFIRMATION_MESSAGE . "')"));
                                        }
                                        echo '&nbsp &nbsp &nbsp &nbsp' . anchor('User/edit/' . $row['user_id'], img(), array('class' => 'fa fa-pencil fa-lg', 'title' => 'Edit'));
                                        echo '&nbsp &nbsp &nbsp &nbsp' . anchor('User/delete/' . $row['user_id'], img(), array('class' => 'fa fa-trash fa-lg', 'title' => 'Delete', 'onclick' => "return confirm('" . DELETE_CONFIRMATION_MESSAGE . "')"));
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
<!--/********************USER INDEX PAGE*********************/-->

