<?php

if (!isset($table)) $table = []; ?>
<!-- Individual column searching (text inputs) table -->

<table id="example" class="table table-striped table-hover table-bordered " style="width:100%">
    <thead>
    <tr>
        <?php

        foreach ($table['columns_header'] as $column) {
            $w = '';
            if (isset($table['width']) and isset($table['width'][$column])) $w = "width=" . $table['width'][$column];
            echo "<th $w>$column</th>";
        } ?>
    </tr>
    </thead>
    <tbody>
    <?php

    foreach ($table['rows'] as $row) {
        echo "<tr>";
        foreach ($table['columns_body'] as $columns) {
                if (($columns == 'actions')) {
                    echo '<td class="" style="padding: 10px">';
                    actions($table, $row);
                    echo '</td>';
                } elseif ($columns == 'dropdown') {
                    echo '<td class="" style="padding: 10px">';
                    echo dropdown($table, $row);
                    echo '</td>';
                } else {
                    echo "<td>";
                    if (is_array($columns)) {
                        foreach ($columns as $column) {
                            echo $row[$column] . ' ';
                        }
                    } else {
                        $value = $row[$columns];
                        if ($columns == 'gender')
                            echo(($value == '1') ? 'ذكر' : 'انثى');
                        elseif ($columns == "status" or $columns == 'is_active' or ($columns == 'block' and EmpPermission::isBlockStudent())) {
                            echo '<div class="form-group m-0">';
                            echo '<input type="checkbox" id="' . (isset($row["id"]) ? $row['id'] : $row['IDUniversity']) . '" ' . ((isset($row['name']) and $row['name'] == EmpRole::Admin->name) ? 'disabled' : "") . '  id="switchery" class="switchery switch_' . $table['name'] . '" ' . (($value == 1) ? 'checked' : "") . '/>';
                            echo '</div>';
                        } elseif ($columns == 'photo' || $columns == 'img' || $columns == 'image') {

                            echo '<img src="' . assets($value) . '" width="150px"/>';
                        } else echo $value;
                    }
                    echo "</td>";
                }
        }
    }
    ?>
    </tbody>
</table>

<!--     functions -->
<?php
function actions($table, $row)
{
    $keys = array_keys($table['actions']);
    $count = count($table['actions']);
    $col = 'col-' . (12 / $count);
    $class_group = 'd-flex h-100';
    $style_group = "flex:1; padding:5px";

    $attr = [
        'id' => $row["id"], 'name' => $table['name'], 'value' => $row["id"],
        'class' => '" btn p-0"', 'style' => 'flex:1;'
    ];

    if (isset($row['role']) and EmpPermission::isAdmin($row['role'])) {
        $attr['disabled'] = '';
    }
    echo '<div class="d-flex justify-content-around flex-nowrap">';

    if (in_array('edit', $keys)) {
        echo render_button($attr, '', '<i class="la la-edit"></i>', $class_group, $style_group,);
    }

    if (in_array('delete', $keys) and EmpPermission::isDeleteEmp()) {
        $attr['class'] = "btn text-danger p-0";
        $attr['name'] = "delete_" . $table["name"];
        echo '<form action="' . $table['actions']['delete'] . '" method="post" style="flex: 1">';
        echo '<input type="text" hidden name="photo" value="'.$row['photo'].'">';
        echo render_button($attr, '', '<i class="la la-trash"></i>', $class_group, $style_group);
        echo '</form>';
    }
    if (in_array('role', $keys) and EmpPermission::isChangeRoleEmp()) {
        $attr['class'] = "btn text-primary p-0";
        $attr['data-toggle']="modal";
        $attr['data-target']="#".$table['actions']['role'];
        $attr['data-role']=$row['role'];
        $icon = '<span class="fas fa-user-secret"></span>';
        echo render_button($attr, '', $icon, $class_group, $style_group);
    }
    echo '</div>';
}

function dropdown($table, $row)
{
    ob_start(); ?>

    <div class="btn-group mr-1 mb-1">
        <button type="button" class="btn text-white dropdown-toggle" style="background-color: cadetblue"
                data-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false">
            <?= __('Actions') ?>
        </button>
        <div class="dropdown-menu arrow">

            <?php
            $emp_role=get_session('role');
            $can_manage_permissions=false;
            $can_delete_role=false;
            ?>

            <?php $actions = $table['actions'];?>

            <?php
            if (isset($actions['permissions'])) { ?>
                <a href="<?= $actions['permissions'] ?><?= $row[(isset($table['value_role']) ? $table['value_role'] : 'id')] ?>"
                   class="dropdown-item"><?= __('Manage Permissions') ?></a>
            <?php } ?>

            <?php if (isset($actions['delete'])) { ?>
                <form action="<?= $actions['delete'] ?>" method="post">
                    <button class="dropdown-item" name="delete_<?= $table['name'] ?>" value="<?= $row['id'] ?>"
                            type="submit"><?= __('Delete') ?></button>
                </form>
            <?php } ?>

        </div>
    </div>
    <?php
    $content = ob_get_contents();
    ob_end_clean();
    return $content;
}

?>

