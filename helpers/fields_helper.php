<?php

defined('BASEPATH') or exit('No direct script access allowed');

function render_alert($text, $class = 'alert-danger')
{
    if (is_array($text)) {
        foreach ($text as $txt) {
            echo '<div class="alert mb-2 ' . $class . '" role="alert">';
            echo $txt;
            echo '</div>';
        }
    } else {
        echo '<div class="alert mb-2 ' . $class . '" role="alert">';
        echo $text;
        echo '</div>';
    }
}


function render_toaster($text="", Toaster $toaster = Toaster::SUCCESS)
{
    if ($toaster == Toaster::SUCCESS) {
        echo '<script> toastr.success("' . $text . '")</script>';
        clear_success();
    } elseif ($toaster == Toaster::ERROR) {
        echo '<script> toastr.error("' . $text . '")</script>';
        clear_error();
    } elseif ($toaster == Toaster::INFO)
        echo '<script> toastr.info("' . $text . '")</script>';
}

function render_button($attr, $text, $icon, $class_group = '', $style_group = '', $action = '', $method = 'post',$elements=''): string
{
    $_attrs = '';
    foreach ($attr as $key => $val) {
        // tooltips
        if ($key == 'title') {
            $val = __($val);
        }
        $_attrs .= $key . '=' . '"' . $val . '" ';
    }

    $btn = '<div class="' . $class_group . '" style="' . $style_group . '">';
    $btn .= "<button  $_attrs>";
    $btn .= $icon;
    $btn .= $text;
    $btn .= '</button>';
    $btn .= '</div>';

    if (!empty($action)) {
        $attr = "action=" . $action . ' method=' . $method;
        $form = "<form $attr >" .$elements. $btn . "</form>";
        $btn = $form;
    }
    return $btn;
}

function render_checkbox($attr, $items, $checked_values = '', $attr_group = '')
{
    foreach ($items as $key => $item) {
        $checked = (in_array($key, $checked_values)) ? 'checked' : "";
        echo '<fieldset>';
        echo "<div $attr_group >";
        echo '<label for="input-15">' . $item . '</label>';
        echo '<input type="checkbox" ' . $attr . ' value="' . $key . '" id="' . $key . '" ' . $checked . '>';
        echo '</div>';
        echo '<div class="dropdown-divider"></div>';
        echo '</fieldset>';
    }
}

/**
 * For more readable code created this function to render only yes or not values for settings
 * @param string $option_value option from database to compare
 * @param string $label input label
 * @param string $tooltip tooltip
 */
function render_yes_no_option($name, $label, $tooltip = '', $required = false, $replace_yes_text = '', $replace_no_text = '',$checkedValue='', $replace_1 = '', $replace_0 = '')
{
    ob_start(); ?>
    <div class="form-group col-md-3 mb-2">
        <label for="<?php echo $name; ?>" class="control-label clearfix">
            <?php echo ($tooltip != '' ? '<i class="fa fa-question-circle" data-toggle="tooltip" data-title="' . __($tooltip, '', false) . '"></i> ' : '') . __($label, '', false); ?>
            <?php if ($required) echo '<span class="required d-inline-block">*</span>' ?>
        </label>
        <div class="controls mt-1">
            <div class="custom-control custom-radio d-inline-block col-6">
                <input type="radio" id="y_opt_1_<?php echo $label; ?>" name="<?php echo $name; ?>"
                       value="<?php echo $replace_1 == '' ? 1 : $replace_1; ?>"
                    <?php if ($checkedValue== ($replace_1 == '' ? 1 : $replace_1)) {
                        echo 'checked ';
                    }
                    if ($required) echo 'required '; ?> class="custom-control-input">
                <label for="y_opt_1_<?php echo $label; ?>" class="custom-control-label">
                    <?php echo $replace_yes_text == '' ? __('settings_yes') : __($replace_yes_text); ?>
                </label>
            </div>
            <div class="custom-control custom-radio d-inline-block">
                <input type="radio" id="y_opt_2_<?php echo $label; ?>" name="<?php echo $name; ?>"
                       value="<?php echo $replace_0 == '' ? 0 : $replace_0; ?>"
                    <?php if ($checkedValue == ($replace_0 == '' ? '0' : $replace_0)) {
                        echo 'checked ';
                    }
                    if ($required) echo 'required '; ?> class="custom-control-input">
                <label for="y_opt_2_<?php echo $label; ?>" class="custom-control-label">
                    <?php echo $replace_no_text == '' ? __('settings_no') : __($replace_no_text); ?>
                </label>
            </div>
        </div>
    </div>
    <?php
    $settings = ob_get_contents();
    ob_end_clean();
    echo $settings;
}

function render_cart($items, $reserved_for = '')
{
    ob_start();
    foreach ($items as $item) {
        ?>
        <div class="col-xl-3 col-md-6 col-sm-12 bg-re" style="padding: 5px">
            <div class="card" style="background-color: #eee">
                <div class="card-content p-0 box-shadow-1">
                    <form action="delete_slot" method="post">
                        <input type="text" hidden name="photo" value="<?=$item['img']?>">
                    <img class="card-img-top img-fluid"
                         src="<?= assets($item['img'], 'assets/images/slot.jpg') ?>"
                         style="height: 150px" alt="image slot">
                    <div class="card-body slot pb-1">
                        <h3 class="card-title"> <?= __("Parking") . " : " ?>
                            <span><?= $item['parking_name'] ?></span>
                        </h3>
                        <h3 class="title"><?= $item['name'] ?></h3>
                        <!--                                        <p class="card-text">Icing powder caramels macaroon. Toffee sugar plum brownie pastry-->
                        <!--                                            gummies jelly.</p>-->

                        <div class="d-flex justify-content-between w-100 mt-1">
                            <?php
                            if (empty($reserved_for)) {
                                if (EmpPermission::isEditSlot()) {
                                    $attr = ['name' => 'edit_slot', 'class' => 'btn btn-outline-primary btn-edit', 'value' => $item['id'],'type'=>'button'];
                                    echo render_button($attr, '', '<i class="la la-edit"></i>', '', '',);
                                }
                                if (EmpPermission::isDeleteSlot()) {
                                    $attr = ['name' => 'delete_slot', 'class' => 'btn btn-outline-danger btn-delete', 'value' => $item['id']];
                                    echo render_button($attr, '', '<i class="la la-trash"></i>', '', '', '');
                                }
                            } else {
                                echo '<span class="text-primary">' . $item[$reserved_for] . '</span>';
                            }
                            ?>
                        </div>
                    </div>
                    </form>

                </div>
            </div>
        </div>
    <?php } // end for
    $cart = ob_get_contents();
    ob_end_clean();
    return $cart;
}

/**
 * Function that renders input for admin area based on passed arguments
 * @param string $name input name
 * @param string $label label name
 * @param string $value default value
 * @param string $type input type eq text,number
 * @param array $input_attrs attributes on <input
 * @param array $form_group_attr <div class="form-group"> html attributes
 * @param string $form_group_class additional form group class
 * @param string $input_class additional class on input
 * @return string
 */
function render_input($name, $label = '', $value = '', $type = 'text', $input_attrs = [], $form_group_attr = [], $form_group_class = '', $input_class = '', $controls_class = '')
{
    $input = '';
    $_form_group_attr = '';
    $_input_attrs = '';
    foreach ($input_attrs as $key => $val) {
        // tooltips
        if ($key == 'title') {
            $val = __($val);
        }
        $_input_attrs .= $key . '=' . '"' . $val . '" ';
    }

    $_input_attrs = rtrim($_input_attrs);

    $form_group_attr['app-field-wrapper'] = $name;

    foreach ($form_group_attr as $key => $val) {
        // tooltips
        if ($key == 'title') {
            $val = __($val);
        }
        $_form_group_attr .= $key . '=' . '"' . $val . '" ';
    }

    $_form_group_attr = rtrim($_form_group_attr);

    if (!empty($form_group_class)) {
        $form_group_class = ' ' . $form_group_class;
    }
    if (!empty($input_class)) {
        $input_class = ' ' . $input_class;
    }
    $input .= '<div class="form-group' . $form_group_class . '" ' . $_form_group_attr . '>';
    if ($label != '') {
        $input .= '<label for="' . $name . '" class="control-label">' . __($label);
        if (isset($input_attrs['required']))
            $input .= '<span class="required text-danger" style="margin-left:5px">*</span>';
        $input .= '</label>';
    }
    $input .= '<div class="controls ' . $controls_class . '">';
    $input .= '<input type="' . $type . '" id="' . $name . '" name="' . $name . '" class="form-control' . $input_class . '" ' . $_input_attrs . ' value="' . $value . '"' . 'placeholder="' . ucfirst($name) . '">';
    $input .= '</div></div>';

    return $input;
}

/**
 * Function that renders input for admin area based on passed arguments
 * @param string $name input name
 * @param string $label label name
 * @param string $value default value
 * @param string $type input type eq text,number
 * @param array $input_attrs attributes on <input
 * @param array $form_group_attr <div class="form-group"> html attributes
 * @param string $form_group_class additional form group class
 * @param string $input_class additional class on input
 * @return string
 */
function render_file_input($name, $label = '', $value = '', $type = 'text', $input_attrs = [], $form_group_attr = [], $form_group_class = '', $input_class = '')
{
    $input = '';
    $_form_group_attr = '';
    $_input_attrs = '';
    foreach ($input_attrs as $key => $val) {
        // tooltips
        if ($key == 'title') {
            $val = __($val);
        }
        $_input_attrs .= $key . '=' . '"' . $val . '" ';
    }

    $_input_attrs = rtrim($_input_attrs);

    $form_group_attr['app-field-wrapper'] = $name;

    foreach ($form_group_attr as $key => $val) {
        // tooltips
        if ($key == 'title') {
            $val = __($val);
        }
        $_form_group_attr .= $key . '=' . '"' . $val . '" ';
    }

    $_form_group_attr = rtrim($_form_group_attr);

    if (!empty($form_group_class)) {
        $form_group_class = ' ' . $form_group_class;
    }
    if (!empty($input_class)) {
        $input_class = ' ' . $input_class;
    }
    $input .= '<div class="form-group' . $form_group_class . '" ' . $_form_group_attr . '>';
    if ($label != '') {
        $input .= '<label for="' . $name . '" class="control-label">' . __($label, '', false);
        if (isset($input_attrs['required']))
            $input .= '<span class="required text-danger" style="margin-left:5px">*</span>';
        $input .= '</label>';
    }
    $input .= '<div class="custom-file">';
    $input .= '<input type="' . $type . '" id="' . $name . '" name="' . $name . '" class="form-control' . $input_class . '" ' . $_input_attrs . ' value="' . $value . '"' . 'placeholder="' . $label . '">';
    $input .= '<label class="photo custom-file-label" for="' . $name . '">' . $value . '</label>';
    $input .= '</div></div>';

    return $input;
}


/**
 * Render color picker input
 * @param string $name input name
 * @param string $label field name
 * @param string $value default value
 * @param array $input_attrs <input sttributes
 * @return string
 */
function render_color_picker($name, $label = '', $value = '', $input_attrs = [])
{
    $_input_attrs = '';
    foreach ($input_attrs as $key => $val) {
        // tooltips
        if ($key == 'title') {
            $val = __($val);
        }
        $_input_attrs .= $key . '=' . '"' . $val . '"';
    }

    $picker = '';
    $picker .= '<div class="form-group" app-field-wrapper="' . $name . '">';
    $picker .= '<label for="' . $name . '" class="control-label">' . $label . '</label>';
    $picker .= '<div class="input-group mbot15 colorpicker-input">
    <input type="text" value="' . $value . '" name="' . $name . '" id="' . $name . '" class="form-control" ' . $_input_attrs . ' />
    <span class="input-group-addon"><i></i></span>
</div>';
    $picker .= '</div>';

    return $picker;
}

/**
 * Render date picker input for admin area
 * @param  [type] $name             input name
 * @param string $label input label
 * @param string $value default value
 * @param array $input_attrs input attributes
 * @param array $form_group_attr <div class="form-group"> div wrapper html attributes
 * @param string $form_group_class form group div wrapper additional class
 * @param string $input_class <input> additional class
 * @return string
 */
function render_date_input($name, $label = '', $value = '', $input_attrs = [], $form_group_attr = [], $form_group_class = '', $input_class = '')
{
    $input = '';
    $_form_group_attr = '';
    $_input_attrs = '';
    foreach ($input_attrs as $key => $val) {
        // tooltips
        if ($key == 'title') {
            $val = __($val);
        }
        $_input_attrs .= $key . '=' . '"' . $val . '" ';
    }

    $_input_attrs = rtrim($_input_attrs);

    $form_group_attr['app-field-wrapper'] = $name;

    foreach ($form_group_attr as $key => $val) {
        // tooltips
        if ($key == 'title') {
            $val = __($val);
        }
        $_form_group_attr .= $key . '=' . '"' . $val . '" ';
    }

    $_form_group_attr = rtrim($_form_group_attr);

    if (!empty($form_group_class)) {
        $form_group_class = ' ' . $form_group_class;
    }
    if (!empty($input_class)) {
        $input_class = ' ' . $input_class;
    }
    $input .= '<div class="form-group' . $form_group_class . '" ' . $_form_group_attr . '>';
    if ($label != '') {
        $input .= '<label for="' . $name . '" class="control-label">' . __($label, '', false) . '</label>';
    }
    $input .= '<div class="input-group date">';
    $input .= '<input type="text" id="' . $name . '" name="' . $name . '" class="form-control datepicker' . $input_class . '" ' . $_input_attrs . ' value="' . $value . '" autocomplete="off">';
    $input .= '<div class="input-group-addon">
    <i class="fa fa-calendar calendar-icon"></i>
</div>';
    $input .= '</div>';
    $input .= '</div>';

    return $input;
}

/**
 * Render date time picker input for admin area
 * @param  [type] $name             input name
 * @param string $label input label
 * @param string $value default value
 * @param array $input_attrs input attributes
 * @param array $form_group_attr <div class="form-group"> div wrapper html attributes
 * @param string $form_group_class form group div wrapper additional class
 * @param string $input_class <input> additional class
 * @return string
 */
function render_datetime_input($name, $label = '', $value = '', $input_attrs = [], $form_group_attr = [], $form_group_class = '', $input_class = '')
{
    $html = render_date_input($name, $label, $value, $input_attrs, $form_group_attr, $form_group_class, $input_class);
    $html = str_replace('datepicker', 'datetimepicker', $html);

    return $html;
}

/**
 * Render textarea for admin area
 * @param  [type] $name             textarea name
 * @param string $label textarea label
 * @param string $value default value
 * @param array $textarea_attrs textarea attributes
 * @param array $form_group_attr <div class="form-group"> div wrapper html attributes
 * @param string $form_group_class form group div wrapper additional class
 * @param string $textarea_class <textarea> additional class
 * @return string
 */
function render_textarea($name, $label = '', $value = '', $textarea_attrs = [], $form_group_attr = [], $form_group_class = '', $textarea_class = '')
{
    $textarea = '';
    $_form_group_attr = '';
    $_textarea_attrs = '';
    if (!isset($textarea_attrs['rows'])) {
        $textarea_attrs['rows'] = 4;
    }

    if (isset($textarea_attrs['class'])) {
        $textarea_class .= ' ' . $textarea_attrs['class'];
        unset($textarea_attrs['class']);
    }

    foreach ($textarea_attrs as $key => $val) {
        // tooltips
        if ($key == 'title') {
            $val = __($val);
        }
        $_textarea_attrs .= $key . '=' . '"' . $val . '" ';
    }

    $_textarea_attrs = rtrim($_textarea_attrs);

    $form_group_attr['app-field-wrapper'] = $name;

    foreach ($form_group_attr as $key => $val) {
        if ($key == 'title') {
            $val = __($val);
        }
        $_form_group_attr .= $key . '=' . '"' . $val . '" ';
    }

    $_form_group_attr = rtrim($_form_group_attr);

    if (!empty($textarea_class)) {
        $textarea_class = trim($textarea_class);
        $textarea_class = ' ' . $textarea_class;
    }
    if (!empty($form_group_class)) {
        $form_group_class = ' ' . $form_group_class;
    }
    $textarea .= '<div class="form-group' . $form_group_class . '" ' . $_form_group_attr . '>';
    if ($label != '') {
        $textarea .= '<label for="' . $name . '" class="control-label">' . __($label, '', false) . '</label>';
    }

    $v = clear_textarea_breaks($value);
    if (strpos($textarea_class, 'tinymce') !== false) {
        $v = html_purify($value);
    }
    $textarea .= '<textarea id="' . $name . '" name="' . $name . '" class="form-control' . $textarea_class . '" ' . $_textarea_attrs . '>' . $value . '</textarea>';

    $textarea .= '</div>';

    return $textarea;
}


function render_select($name, $options, $option_attrs = [], $label = '', $selected = '', $select_attrs = [], $form_group_attr = [], $form_group_class = '', $select_class = '', $include_blank = true)
{
    $callback_translate = '';
    if (isset($options['callback_translate'])) {
        $callback_translate = $options['callback_translate'];
        unset($options['callback_translate']);
    }
    $select = '';
    $_form_group_attr = '';
    $_select_attrs = '';
    if (!isset($select_attrs['data-width'])) {
        $select_attrs['data-width'] = '100%';
    }
    if (!isset($select_attrs['data-none-selected-text'])) {
        $select_attrs['data-none-selected-text'] = __('dropdown_non_selected_tex');
    }
    foreach ($select_attrs as $key => $val) {
        // tooltips
        if ($key == 'title') {
            $val = __($val);
        }
        $_select_attrs .= $key . '=' . '"' . $val . '" ';
    }

    $_select_attrs = rtrim($_select_attrs);

    $form_group_attr['app-field-wrapper'] = $name;
    foreach ($form_group_attr as $key => $val) {
        // tooltips
        if ($key == 'title') {
            $val = __($val);
        }
        $_form_group_attr .= $key . '=' . '"' . $val . '" ';
    }
    $_form_group_attr = rtrim($_form_group_attr);
    if (!empty($select_class)) {
        $select_class = ' ' . $select_class;
    }
    if (!empty($form_group_class)) {
        $form_group_class = ' ' . $form_group_class;
    }

    $select .= '<div class="select-placeholder form-group' . $form_group_class . '" ' . $_form_group_attr . '>';
    if ($label != '') {
        $select .= '<label for="' . $name . '" class="control-label">' . __($label) . '</label>';
    }
    $select .= '<div class="controls">';
    $select .= '<select id="' . $name . '" name="' . $name . '" class="selectpicker' . $select_class . '" ' . $_select_attrs . ' data-live-search="true">';
    if ($include_blank) {
        $select .= '<option value="">' . __($label) . '</option>';
    }
    foreach ($options as $option) {
        $val = '';
        $_selected = '';
        $key = '';
        if (isset($option[$option_attrs[0]]) && !empty($option[$option_attrs[0]])) {
            $key = $option[$option_attrs[0]];
        }
        if (!is_array($option_attrs[1])) {
            $val = $option[$option_attrs[1]];
        } else {
            foreach ($option_attrs[1] as $_val) {
                $val .= $option[$_val] . ' ';
            }
        }
        $val = trim($val);

        if ($callback_translate != '') {
            if (function_exists($callback_translate) && is_callable($callback_translate)) {
                $val = call_user_func($callback_translate, $key);
            }
        }

        $data_sub_text = '';
        if (!is_array($selected)) {
            if ($selected != '') {
                if ($selected == $key) {
                    $_selected = ' selected';
                }
            }
        } else {
            foreach ($selected as $id) {
                if ($key == $id) {
                    $_selected = ' selected';
                }
            }
        }
        if (isset($option_attrs[2])) {
            if (strpos($option_attrs[2], ',') !== false) {
                $sub_text = '';
                $_temp = explode(',', $option_attrs[2]);
                foreach ($_temp as $t) {
                    if (isset($option[$t])) {
                        $sub_text .= $option[$t] . ' ';
                    }
                }
            } else {
                if (isset($option[$option_attrs[2]])) {
                    $sub_text = $option[$option_attrs[2]];
                } else {
                    $sub_text = $option_attrs[2];
                }
            }
            $data_sub_text = ' data-subtext=' . '"' . $sub_text . '"';
        }
        $data_content = '';
        if (isset($option['option_attributes'])) {
            foreach ($option['option_attributes'] as $_opt_attr_key => $_opt_attr_val) {
                $data_content .= $_opt_attr_key . '=' . '"' . $_opt_attr_val . '"';
            }
            if ($data_content != '') {
                $data_content = ' ' . $data_content;
            }
        }
        $select .= '<option value="' . $key . '"' . $_selected . $data_content . $data_sub_text . '>' . $val . '</option>';
    }
    $select .= '</select>';
    $select .= '</div>';
    $select .= '</div>';

    return $select;
}

function render_select_with_input_group($name, $options, $option_attrs = [], $label = '', $selected = '', $input_group_contents = '', $select_attrs = [], $form_group_attr = [], $form_group_class = '', $select_class = '', $include_blank = true)
{
    $select_class .= ' _select_input_group';
    $select = render_select($name, $options, $option_attrs, $label, $selected, $select_attrs, $form_group_attr, $form_group_class, $select_class, $include_blank);
    $select = str_replace('form-group', 'input-group input-group-select select-' . $name, $select);
    $select = str_replace('select-placeholder ', '', $select);
    $select = str_replace('</select>', '</select><div class="input-group-addon">' . $input_group_contents . '</div>', $select);

    $re = '/<label.*<\/label>/i';
    preg_match($re, $select, $label);

    if (count($label) > 0) {
        $select = preg_replace($re, '', $select);
        $select = '<div class="select-placeholder form-group form-group-select-input-' . $name . ' input-group-select">' . $label[0] . $select . '</div>';
    }

    return $select;
}


/**
 * Render Estimate request status select
 */
function render_estimate_request_status_select($statuses, $selected = '', $lang_key = '', $name = 'status', $select_attrs = [])
{
    if ($selected == '') {
        foreach ($statuses as $key => $status) {
            if ($status['flag'] == 'processing') {
                $selected = $status['id'];
                break;
            }
        }
    }
    return render_select($name, $statuses, ['id', 'name'], $lang_key, $selected, $select_attrs);
}
