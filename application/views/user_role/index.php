<!--/********************USER ROLE INDEX PAGE*********************/-->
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
                            <th>Role Name</th>                                                              
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($user_role_list)) {
                            $serial = isset($counter) ? $counter : 0;
                            foreach ($user_role_list as $key => $row) {
                                $serial++;
                                ?>
                                <tr>
                                    <td> <?php echo $serial; ?> </td>
                                    <td> <?php echo isset($row['role_name']) ? $row['role_name'] : ''; ?> </td>
                                    <td class="action">
                                        <?php
                                        echo '&nbsp &nbsp &nbsp &nbsp' . anchor('User_role/user_role_wise_privileges/' . $row['role_id'], img(), array('class' => 'fa fa-pencil-square-o fa-lg', 'title' => 'Edit Permission'));

                                        if (isset($row['status']) && ($row['status'] == 1)) {
                                            $status = 0;
                                            echo '&nbsp &nbsp &nbsp &nbsp' . anchor('User_role/set_active_or_inactive/' . $row['role_id'] . '/' . $status, img(), array('class' => 'fa fa-lock fa-lg', 'title' => 'Inactive', 'onclick' => "return confirm('" . INACTIVE_CONFIRMATION_MESSAGE . "')"));
                                        } else {
                                            $status = 1;
                                            echo '&nbsp &nbsp &nbsp &nbsp' . anchor('User_role/set_active_or_inactive/' . $row['role_id'] . '/' . $status, img(), array('class' => 'fa fa-unlock fa-lg', 'title' => 'Active', 'onclick' => "return confirm('" . ACTIVE_CONFIRMATION_MESSAGE . "')"));
                                        }
                                        echo '&nbsp &nbsp &nbsp &nbsp' . anchor('User_role/edit/' . $row['role_id'], img(), array('class' => 'fa fa-pencil fa-lg', 'title' => 'Edit'));
                                        echo '&nbsp &nbsp &nbsp &nbsp' . anchor('User_role/delete/' . $row['role_id'], img(), array('class' => 'fa fa-trash fa-lg', 'title' => 'Delete', 'onclick' => "return confirm('" . DELETE_CONFIRMATION_MESSAGE . "')"));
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
<!--/********************USER ROLE INDEX PAGE*********************/-->

