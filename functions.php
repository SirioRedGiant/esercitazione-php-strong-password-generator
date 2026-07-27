<?php




function generatePassword($length, $wants_letters, $wants_numbers, $wants_symbols)
{
    $generated_password = "";

    $characters = "";

    if ($wants_letters) {
        $characters .= 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    }
    if ($wants_numbers) {
        $characters .= '0123456789';
    }
    if ($wants_symbols) {
        $characters .= '!?&%$<>^+-*/()[]{}';
    }

    if (strlen($characters) === 0) {
        return "";
    }
    // $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!?&%$<>^+-*/()[]{}';

    for ($i = 0; $i < $length; $i++) {
        $random_character = rand(0, strlen($characters) - 1);
        $picked_character = $characters[$random_character];
        $generated_password .= $picked_character;
    }
    return $generated_password;
}
