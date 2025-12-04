<?php

// CREARE UN SOFTWARE CHE GESTISCA LA CREAZIONE DI UNA PASSWORD. QUESTA PASSWORD DOVRA' AVERE DETERMINATE CARATTERISTICHE:
// 1. Minimo 8 caratteri
// 2. Dovrà contenere almeno un numero
// 3. Dovrà contenere una lettere maiuscola
// 4. Dovrà contenere un carattere speciale
// 5. Effettuare un test che mi dica se tutti i 4 punti precedenti siano rispettati

$pwd = readline("Inserisci qui la password che vuoi creare:");

function check_length($string){
    $length = strlen($string);
    if($length>=8){
        return true;
    }else{
        echo "La password deve essere di almeno 8 caratteri \n";
        return false;
    }
}



function check_number($string){
    for($i = 0; $i < strlen($string); $i++){
        if(is_numeric($string[$i])){
            return true;
        }
    }
    echo "La password deve contenere almeno un numero \n";
    return false;
}



function check_uppercase($string){
    for($i = 0; $i < strlen($string); $i++){
        if(ctype_upper($string[$i])){
            return true;
        }
    }
    echo "La password deve contenere almeno un carattere maiuscolo \n";
    return false;
}



function check_special_chars($string){
    $special_chars = ["!", "@", "#", "$","?"];
    
    for($i = 0; $i < strlen($string); $i++){
        if(in_array($string[$i], $special_chars)){
            return true;
        }
    }
     echo "La password deve contenere almeno un carattere speciale \n";
    return false;

}



function check_password($string){
    $check_length = check_length($string);
    $check_number = check_number($string);
    $check_uppercase = check_uppercase($string);
    $check_special_chars = check_special_chars($string);

    if($check_length && $check_number && $check_uppercase && $check_special_chars){
        echo "Password inserita correttamente \n";
        return true;
    }else{
         echo "Password non valida \n";
        return false;
    }
}


do {
    $valid = check_password($pwd);

    if(!$valid){
        $pwd = readline("Inserisci una password valida: ");
    }

} while(!$valid);

echo "La password è stata accettata!\n";