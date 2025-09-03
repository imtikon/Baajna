<!--/********************USER ROLE WISE PRIVILEGES PAGE*********************/-->
<?php
$status_options = array();
$action = $this->uri->segment(2);
$hidden_input = null;
if ($action == 'edit') {
    $hidden_input = array('role_id' => $row->role_id);
}
$form_attributes = array('class' => 'form-horizontal');
?>
<script type="text/javascript">
    $(document).ready(function () {
        $(function () {
            $("#all_view").click(function () {
                if ($("#all_view").is(':checked')) {
                    $(".chk_index").prop("checked", true);
                } else {
                    $(".chk_index").prop("checked", false);
                }
            });

            $("#all_add").click(function () {
                if ($("#all_add").is(':checked')) {
                    $(".chk_add").prop("checked", true);
                } else {
                    $(".chk_add").prop("checked", false);
                }
            });


            $("#all_edit").click(function () {
                if ($("#all_edit").is(':checked')) {
                    $(".chk_edit").prop("checked", true);
                } else {
                    $(".chk_edit").prop("checked", false);
                }
            });

            $("#all_delete").click(function () {
                if ($("#all_delete").is(':checked')) {
                    $(".chk_delete").prop("checked", true);
                } else {
                    $(".chk_delete").prop("checked", false);
                }
            });

            $("#all_status").click(function () {
                if ($("#all_status").is(':checked')) {
                    $(".chk_status").prop("checked", true);
                } else {
                    $(".chk_status").prop("checked", false);
                }
            });

        });
        
    });
</script>
<style>
    .bluetableborder{
        border-left: 1px solid #CDCDCD;
        border-right: 1px solid #CDCDCD;
        border-top: 1px solid #CDCDCD;
        margin: 10px 0px;
        width: 100%;
    }
    .bluetableborder tr:hover td { /*background: #ecf2f6;*/ color:#000; background: #dd4b39;}

    .bluetablehead{padding-left:5px;padding-top:3px;padding-bottom:3px;border:1px solid #D7DEEE;padding-right:3px;}
    .bluetablehead05 {
        text-transform: uppercase;
        background-color: #CDCDCD;
        color: #2E2E2E;
        padding-bottom: 2px;
        padding-left: 10px;
        padding-top: 2px;}
    .bluetablehead06 {   
        text-transform: uppercase;
        text-align:left;
        background-color: #555;
        color: #f1f1f1;
        padding-bottom: 4px;
        padding-left: 10px;
        padding-top: 3px;
        font-size: 14px;
    }

    .bluetablehead07 {   
        background-color: #CDCDCD;
        color: #2E2E2E;
        padding-bottom: 4px;
        padding-left: 10px;
        padding-top: 3px;
        font-size: 13px;
    }
    .paddingleft05BottomBorder {
        border-bottom: 1px solid #CDCDCD;
        font-family: Arial;
        padding-left: 5px;
        padding-top: 3px;
    }
    /*    .check_w {
            width:10px;
        }*/
    .paddingleft{
        padding-left: 85px;
    }
</style>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-default">
            <?php echo form_open_multipart(current_url(), $form_attributes, $hidden_input); ?>
            <div class="box-body">

                <div class="box-body table-responsive">
                    <table class="table table-bordered table-hover bluetableborder">
                        <thead>
                            <tr class='bluetablehead06'>
                                <th>Description</th>
                                <th width="50">VIEW</th>
                                <th width="50">ADD</th>
                                <th width="50">EDIT</th>
                                <th width="50">DELETE</th>
                                <th width="50">STATUS</th>
                            </tr>
                            <tr>
                                <td class='paddingleft05BottomBorder'></td>
                                <td class='paddingleft05BottomBorder'><div align="center"><input type="checkbox" class="check_w" value="all_view" id="all_view" name="all_view"></div></td>	
                                <td class='paddingleft05BottomBorder'><div align="center"><input type="checkbox"  class="check_w custom_check" value="all_add" id="all_add" name="all_add"></div></td>	
                                <td class='paddingleft05BottomBorder'><div align="center"><input type="checkbox"  class="check_w custom_check" value="all_edit" id="all_edit" name="all_edit"></div></td>	
                                <td class='paddingleft05BottomBorder'><div align="center"><input type="checkbox"  class="check_w custom_check" value="all_delete" id="all_delete" name="all_delete"></div></td>
                                <td class='paddingleft05BottomBorder'><div align="center"><input type="checkbox"  class="check_w custom_check" value="all_status" id="all_status" name="all_status"></div></td>	
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($items)) {
                                foreach ($items as $group_name => $r0) {
                                    foreach ($r0 as $cntroller => $r1) {
                                        $complete = array();
                                        ?>
                                        <tr>
                                            <td>
                                                <h6 class='paddingleft'>
                                                    <?php echo str_replace('_', '  ', $group_name) ?>
                                                </h6>
                                            </td>
                                            <?php
                                            foreach ($r1['function'] as $function => $r2) { //echo "<pre>"; print_r($r2);
                                                if ($function == "index") {
                                                    ?>
                                                    <td class='paddingleft05BottomBorder'>
                                                        <div align="center">
                                                            <input class="chk_index" id="view_check" type="checkbox" <?php echo isset($saved_data[$cntroller][$function]) ? 'checked="checked"' : ''; ?> name="data[<?php echo $cntroller ?>][<?php echo $function ?>]" />
                                                        </div>
                                                    </td>
                                                    <?php
                                                    $complete['1'] = 1;
                                                    continue;
                                                } else {
                                                    if (!isset($complete['1'])) {
                                                        $complete['1'] = 1;
                                                        ?><td>-</td><?php
                                                    }
                                                }

                                                if ($function == "add") {
                                                    ?>
                                                    <td class='paddingleft05BottomBorder'>
                                                        <div align="center">
                                                            <input class="chk_add custom_check" type="checkbox" <?php echo isset($saved_data[$cntroller][$function]) ? 'checked="checked"' : ''; ?> name="data[<?php echo $cntroller ?>][<?php echo $function ?>]" />
                                                        </div>
                                                    </td>
                                                    <?php
                                                    $complete['2'] = 1;
                                                    continue;
                                                } else {
                                                    if (!isset($complete['2'])) {
                                                        $complete['2'] = 1;
                                                        ?><td>-</td><?php
                                                    }
                                                }

                                                if ($function == "edit") {
                                                    ?>
                                                    <td class='paddingleft05BottomBorder'>
                                                        <div align="center">
                                                            <input class="chk_edit custom_check" type="checkbox" <?php echo isset($saved_data[$cntroller][$function]) ? 'checked="checked"' : ''; ?> name="data[<?php echo $cntroller ?>][<?php echo $function ?>]" />
                                                        </div>
                                                    </td>
                                                    <?php
                                                    $complete['3'] = 1;
                                                    continue;
                                                } else {
                                                    if (!isset($complete['3'])) {
                                                        $complete['3'] = 1;
                                                        ?><td>-</td><?php
                                                    }
                                                }

                                                if ($function == "delete") {
                                                    ?>
                                                    <td class='paddingleft05BottomBorder'>
                                                        <div align="center">
                                                            <input class="chk_delete custom_check" type="checkbox" <?php echo isset($saved_data[$cntroller][$function]) ? 'checked="checked"' : ''; ?> name="data[<?php echo $cntroller ?>][<?php echo $function ?>]" />
                                                        </div>
                                                    </td>
                                                    <?php
                                                    $complete['4'] = 1;
                                                    continue;
                                                } else {
                                                    if (!isset($complete['4'])) {
                                                        $complete['4'] = 1;
                                                        ?><td>-</td><?php
                                                    }
                                                }


                                                if (($function == "set_active_or_inactive") || $function == "set_or_unset_top_artist") {
                                                    ?>
                                                    <td class='paddingleft05BottomBorder'>
                                                        <div align="center">
                                                            <input class="chk_status custom_check" type="checkbox" <?php echo isset($saved_data[$cntroller][$function]) ? 'checked="checked"' : ''; ?> name="data[<?php echo $cntroller ?>][<?php echo $function ?>]" />
                                                        </div>
                                                    </td>
                                                    <?php
                                                    $complete['5'] = 1;
                                                    continue;
                                                } else {
                                                    if (!isset($complete['5'])) {
                                                        $complete['5'] = 1;
                                                        ?><td>-</td><?php
                                                    }
                                                }

                                                if ($function != "index" || $function != "add" || $function != "edit" || $function != "delete" || $function != "set_active_or_inactive") {
                                                    ?>
                                                    <td><?php echo $r2['name']; ?> 
                                                        <input type="checkbox" <?php echo isset($saved_data[$cntroller][$function]) ? 'checked="checked"' : ''; ?> name="data[<?php echo $cntroller ?>][<?php echo $function ?>]" />
                                                    </td>
                                                    <?php
                                                    $complete['6'] = 1;
                                                    continue;
                                                }
                                            }
                                            ?>
                                        </tr>
                                        <?php
                                    }
                                }
                            }
                            ?>
                        </tbody>
                    </table>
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
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
<!--/********************USER ROLE INDEX PAGE*********************/-->

