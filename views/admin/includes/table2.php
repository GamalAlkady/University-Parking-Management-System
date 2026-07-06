<?php if (!isset($table)) $table = []; ?>
<!-- Individual column searching (text inputs) table -->

<!--<table class="table table-striped table-bordered datatable-select-inputs ">-->
<table class="table table-striped table-bordered dataex-html5-export">
    <!--                                <table class="table table-striped table-bordered datatable-select-inputs">-->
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
        foreach ($table['columns_body'] as $column) {
            if (($column == 'actions')) {
                echo '<td class="" style="padding: 0px">';

                $keys = array_keys($table['actions']);
                $count = count($table['actions']);
                $col = 'col-' . (12 / $count);
                $class_group = 'd-flex h-100';
                $style_group = "flex:1; padding:5px";

                $attr = [
                    'id' => $row["id"], 'value' => $row["id"],
                    'class' => 'btn p-0 bg-success', 'style' => 'flex:1;'
                ];

                echo '<div class="d-flex  justify-content-around flex-nowrap" style="height: 40px">';

                echo '<form action="' . $table['actions']['url'] . '" method="post" class="d-flex" style="flex: 1">';
                echo '<input hidden type="text" name="end_time" value="'.$row['end_time'].'">';
                echo '<input hidden type="text" name="slot_id" value="'.$row['slot_id'].'">';

                if (in_array('accept', $keys)) {
                    $attr['name'] = "accept_" . $table["table"];
                    echo render_button($attr, _('Accept'), '', $class_group, $style_group,);
                }

                if (in_array('reject', $keys)) {
                    $attr['class'] = "btn bg-danger p-0";
                    $attr['name'] = "reject_" . $table["table"];
                    echo render_button($attr, __('Reject'), '', $class_group, $style_group);
                }

                if (in_array('completed', $keys) and $row['status_booking']!='reject') {
                    echo '<input hidden type="text" name="return_url" value="reservation">';
                    $btntext='completed';
                    if ($row['status_booking']=='completed'){
                        $attr['class'] = "btn bg-success bg-accent-2  p-0";
                        $attr['name'] = "accept_" . $table["table"];
                        $btntext='UnCompleted';
                    }else{
                        $attr['class'] = "btn bg-success p-0";
                        $attr['name'] = "completed_" . $table["table"];
                    }
                    echo render_button($attr, __($btntext), '', $class_group, $style_group);
                }

                echo '</form>';
                if (in_array('role', $keys)) {
                    $attr['class'] = "btn text-primary p-0";
                    $icon = '<span class="material-icons">manage_accounts</span>';
                    echo render_button($attr, '', $icon, $class_group, $style_group);
                }
                echo '</div>';

                echo '</td>';
            }

            else {
                $attr='';
                if ($column=='status_booking'){
                    $value = $row[$column];
                    if ($value=='completed') $attr='class="bg-success"';
                    if ($value=='reserved') $attr='style="background: #ffffcd;"';
                    if ($value=='reject') $attr='class="bg-danger"';
                }

                echo "<td $attr >";

                    $value = $row[$column];

                  if ($column == "status_booking") {
                        $value = $row[$column];
                        if ($value == 'reserved') echo '<span class="">'.$value.'</span>';
                        else echo '<span class="text-white ">'.$value.'</span>';
//                        echo $value;
                    }
                    else echo $value;

                echo "</td>";
            }
        }
    }
    ?>
    </tbody>
</table>
