<?php




function generatePassword($length)
{
    $generated_password = "";

    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!?&%$<>^+-*/()[]{}';

    for ($i = 0; $i < $length; $i++) {
        $random_character = rand(0, strlen($characters) - 1);
        $picked_character = $characters[$random_character];
        $generated_password .= $picked_character;
    }
    return $generated_password;
}
