<?php

return [
    'required' => ':attributeを入力してください。',
    'email' => ':attributeはメール形式で入力してください。',
    'confirmed' => ':attributeと一致しません。',
    'unique' => 'その:attributeは既に使用されています。',
    'min' => [
        'string' => ':attributeは:min文字以上で入力してください。',
    ],
    'max' => [
        'string' => ':attributeは:max文字以内で入力してください。',
    ],
    'date_format' => ':attributeは指定された形式で入力してください。',
    'after' => ':attributeは:dateより後の値を指定してください。',

    'attributes' => [
        'name' => 'お名前',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
        'date' => '勤怠日',
        'clock_in' => '出勤時刻',
        'clock_out' => '退勤時刻',
        'break_in' => '休憩開始時刻',
        'break_out' => '休憩終了時刻',
        'comment' => '備考',
    ],
];
