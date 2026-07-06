$(document).ready(function () {
    // console.log($('#form_login'));
    $('#form_login, #form_sign').on('submit', function () {
        // console.log($(this));
        const form = $(this);
        const data = form.serialize();
        console.log(data);
        $.post(form.attr('action'), data,
            function (response) {
                console.log(response);
                response = JSON.parse(response);
                if (response['response'] == 'success') {
                    if (typeof (response['message'])=="undefined")
                        window.location=response['url'];
                    toastr.success(response['message']);
                    $(form.parents('.modal')).modal('hide');
                    $('.modal-backdrop').remove();
                } else {
                    $('.alert').text(response['message']).show();
                }
                return false;
            }
        );
        // console.log(response);
        return false;

    });

    // $('.modal').on('shown.bs.modal',function (){
    //     $('body').css('overflow','hidden')
    // });
    //
    // $('.modal').on('hidden.bs.modal',function (){
    //     $('body').css('overflow','')
    // });
});

