import $ from 'jquery';
/**
 * عرض كلمة المرور عند الضغط على الأيقونة
 */
$('.toggle-password').on('click', function(){
    let field = $('.password');
    if(field.attr('type') =='password'){
        field.attr('type', 'text');
    }
    else{
        field.attr('type', 'password');
    }
});

$('.toggle-password2').on('click', function(){
    let field2 = $('.password2');
    if(field2.attr('type') =='password'){
        field2.attr('type', 'text');
    }
    else{
        field2.attr('type', 'password');
    }
});