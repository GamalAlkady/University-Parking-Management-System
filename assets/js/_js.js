$(function () {
    //set file name photo in label
    $('#photo ,#photo1 ,#img').on('change', function () {
        const el = $(this);
        var path = el.val();
        path = path.replaceAll('\\', '/');
        el.next().text(path.substr(path.lastIndexOf('/') + 1));
    });

// when switch status on table
    $(".switch_role").on('change', function () {
        $.post("post_role",
            {
                'id': $(this).attr('id'),
                'is_active': $(this).prop('checked')
            },
            function (data, status) {
                console.log(data + "\nStatus: " + status);
            });
    })

// when switch status on table
    $(".switch_student").on('change', function () {
        $.post("post_student",
            {
                'IDUniversity': $(this).attr('id'),
                'block': $(this).prop('checked')
            },
            function (data, status) {
                console.log(data + "\nStatus: " + status);
            });
    })

    // edit parking
    $(".btn-edit").on('click', function () {
        let e = $($(this).parents('.parking'));
        let input1 = $($('.form-parking').find('#parking_id'));
        let input2 = $($('.form-parking').find('input[name="name"]'));
        input1.val($(this).val())
        input1.attr('name', 'edit_parking')
        input2.val(e.find('.title').text());
        console.log(e)
    })

    // edit slot
    $(".btn-edit").on('click', function () {
        let e = $($(this).parents('.slot'));
        let input1 = $($('.form-slot').find('#slot_id'));
        let input2 = $($('.form-slot').find('input[name="name"]'));
        let select = $($('.form-slot').find('.selectpicker'));
        let childs = select.children();

        let park_name = e.find('.card-title span').text();
        $.each(childs, function (index, el) {
            if ($(el).val() == park_name) {
                $(el).prop('selected', true)
                return;
            }
        });

        let slot_name = e.find('.title').text();
        input1.val($(this).val())
        input1.attr('name', 'edit_slot')
        input2.val(slot_name);

        window.scrollTo(0, 0);
    })

    // change role employee
    $('#changeRoleEmp').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget)
        var empId = button.attr('id');
        var role = button.data('role');
        var select = $("#role");
        let childs = select.children();

        $('#changeRole').val(empId)
        $.each(childs, function (index, el) {
            if ($(el).val() == role) {
                $(el).prop('selected', true)
                return;
            }
        });

    })

    let buttonReservedSlot;
    // modal for reserved slot
    $("#reservedSlot").on("show.bs.modal", function (event) {
        buttonReservedSlot = $(event.relatedTarget);
    })

    function isEmpty(...e) {
        let isempty = false;
        $.each(e, function (index, element) {
            let el = $(element);
            // console.log(element);
            if (el.val() === '') {
                isempty = true;
                el.attr("required", '');
                el.attr("data-validation-required-message", "This field is required");
                let next = $(el.next('div'));
                if ($(next.children()).length === 0) {
                    let alert = "<ul role='role' class='text-danger'>";
                    alert += `<li>${el.data("validation-required-message")}</li>`;
                    alert += "</ul>";
                    alert += "</div>";
                    next.append(alert);
                    $(el.parents(`[app-field-wrapper='${el.attr("id")}']`)).addClass("error");
                }
            }
        })
        return isempty;
    }

    $("#new_vehicle").click(function () {
        const el = $(this);
        const select = $("#select_vehicle");
        const model = $("#model");
        const vehicle_name = $("#vehicle_name");

        let required = "required";
        let validation = "data-validation-required-message";
        let validation_msg = "This field is required";

        if (el.prop("checked")) {
            select.removeAttr(required)
            select.removeAttr(validation);

            model.attr(required, "");
            model.attr(validation, validation_msg);

            vehicle_name.attr(required, "");
            vehicle_name.attr(validation, validation_msg);
        } else {
            model.removeAttr(required)
            model.removeAttr(validation);

            vehicle_name.removeAttr(required)
            vehicle_name.removeAttr(validation);

            select.attr(required, "");
            select.attr(validation, validation_msg);
        }
    });

    // reserved slot for student
    $("#reserveVehicle").on("click", function () {
        if ($("#new_vehicle").prop("checked")) {
            if (isEmpty($("#model"), $("#vehicle_name"),$("#start_time"),$("#end_time"))) {
                return;
            }
        } else if (isEmpty($("#select_vehicle"),$("#start_time"),$("#end_time"))) {
            return;
        }
        formdata = new FormData();
        let booking = {};
        booking["slot_id"] = buttonReservedSlot.data("slot_id");
        booking["students_id"] = buttonReservedSlot.data("student_id");
        booking["start_time"] = $("#start_time").val();
        booking["end_time"] = $("#end_time").val();

        if ($("#select_vehicle").val() !== "") {
            booking["vehicle_id "] = $("#select_vehicle").val();
        } else if ($("#new_vehicle").prop("checked")) {
            let vehicle = {};
            vehicle["students_id"] = booking["students_id"];
            vehicle["model"] = $("#model").val();
            vehicle["name"] = $("#vehicle_name").val();
            vehicle["img"] = "";
            formdata.append("img", $("#img")[0].files[0]);
            formdata.append("vehicle", JSON.stringify(vehicle));
        }

        formdata.append("booking", JSON.stringify(booking));

        let url='';
        let path=window.location.href.split('/');
        if ($.inArray('home',path)>-1)
            url='home/';
        url+='post_request';
        console.log(url)
        jQuery.ajax({
            url: url,
            type: "POST",
            data: formdata,
            processData: false,
            contentType: false,
            success: function (result) {
                console.log(result);
                result = JSON.parse(result);
                if (result['response'] === 'On-demand') {
                    buttonReservedSlot.text(result['response'] + "...");
                    buttonReservedSlot.attr('disabled', "true");
                }
            }
        });

        $("#reservedSlot").modal("hide");
    })


    // if show notification
    $(".btn-notify").on("click",function (){
       // console.log($("input[name='idsBooking']"));
        var ids=[];
        $.each($("input[name='idsBooking']"),function (index,element){
            ids.push($(element).val())
        })

        console.log(ids)

        $.post('post_request',{"ids":ids},function (data){
            console.log(data);
        })
    });

    // edit car in profile
    $(function (){
        $("#editVehicleData").on('show.bs.modal',function (event){
            const target= $(event.relatedTarget)
            const vehicleId=target.data('vehicleid')
            const response =jQuery.ajax({
                url: "edit_profile",
                type: "POST",
                data: {'get_vehicle':vehicleId},
                async:false,
                success: function (result) {
                    // console.log(result);
                    return result;
                },
                error: function (errorMessage) {
                    console.log(errorMessage)
                },
            });

            let vehicle=JSON.parse(response.responseText)
            $("input[name='edit_vehicle']").val(vehicle['id'])
            $("input[name='vehicle_name']").val(vehicle['name'])
            $("input[name='model']").val(vehicle['model'])
            $($("input[name='photo1']").next()).html(vehicle['img'])
            $("input[name='img']").val(vehicle['img'])
        })
    })
})
