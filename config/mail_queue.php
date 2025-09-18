<?php
// if we need to know the queue is enabled or not from here
// راح ننشئ كيو خاص برسائل الايميل بحيث يكون عملية الارسال اسرع ولاتأخذ وقت ومن هنا اقدر استخدمه او اعطله
return[
    'is_queue' => env('MAIL_QUEUE', true)  // اذا كانت القيمة true راح يتم استخدام الكيو لارسال الايميل
];