<?php

 require_once __DIR__ . '/../vendor/autoload.php';

    use Firebase\JWT\JWT;
    use Firebase\JWT\Key;

function base_url(){
    return BASE_URL;
}

function media(){
    return BASE_URL."/Assets";
}

//mostrar informacion formateada
function dep($data){

  $format =print_r('<pre>');
  $format =print_r($data);
  $format =print_r('</pre>');

  return $format;
}

//previene inyeccciones sql
    function strClean($strCadena){
        $string = preg_replace(['/\s+/','/^\s|\s$/'],[' ',''], $strCadena);
        $string = trim($string); //Elimina espacios en blanco al inicio y al final
        $string = stripslashes($string); // Elimina las \ invertidas
        $string = str_ireplace("<script>","",$string);
        $string = str_ireplace("</script>","",$string);
        $string = str_ireplace("<script src>","",$string);
        $string = str_ireplace("<script type=>","",$string);
        $string = str_ireplace("SELECT * FROM","",$string);
        $string = str_ireplace("DELETE FROM","",$string);
        $string = str_ireplace("INSERT INTO","",$string);
        $string = str_ireplace("SELECT COUNT(*) FROM","",$string);
        $string = str_ireplace("DROP TABLE","",$string);
        $string = str_ireplace("OR '1'='1","",$string);
        $string = str_ireplace('OR "1"="1"',"",$string);
        $string = str_ireplace('OR ´1´=´1´',"",$string);
        $string = str_ireplace("is NULL; --","",$string);
        $string = str_ireplace("is NULL; --","",$string);
        $string = str_ireplace("LIKE '","",$string);
        $string = str_ireplace('LIKE "',"",$string);
        $string = str_ireplace("LIKE ´","",$string);
        $string = str_ireplace("OR 'a'='a","",$string);
        $string = str_ireplace('OR "a"="a',"",$string);
        $string = str_ireplace("OR ´a´=´a","",$string);
        $string = str_ireplace("OR ´a´=´a","",$string);
        $string = str_ireplace("--","",$string);
        $string = str_ireplace("^","",$string);
        $string = str_ireplace("[","",$string);
        $string = str_ireplace("]","",$string);
        $string = str_ireplace("==","",$string);
        return $string;
    }


    function JsonResponse(array $arrData, int $code) {
        if(is_array($arrData)){

            header("HTTP/1.1 ".$code);
            header("Content-Type: application/json");
            echo json_encode($arrData,true);
        }
                                 
    }


    function TestString(string $data){
        $re = '/^[A-Za-zÑñÁáÉéÍíÓóÚúÜü]+$/m';
        
        if(preg_match($re,$data))
            {
                return true;
            }else{
                return false;
            }


    }

    function TestEntero ($numero){

    $re = '/^[0-9]+$/m';

     if(preg_match($re,$numero))
            {
                return true;
            }else{
                return false;
            }
    }

    function testEmail(string $email)
    {
    $re = '/[a-zA-Z0-9-]+(\.[_a-zA-Z0-9-]+)*@[a-zA-Z0-9-]+(\.[a-zA-Z0-9-]+)*(\.[a-zA-Z]{2,3})$/m';


     if(preg_match($re,$email))
            {
                return true;
            }else{
                return false;
            }
    
    
            }



            function ftnAuthorization($arrHeaders) {
    


    


    $authHeader = null;
    foreach ($arrHeaders as $key => $value) {
        if (strtolower($key) === 'authorization') {
            $authHeader = $value;
            break;
        }
    }


    if (empty($authHeader)) {
        $response = array('status' => false, 'msg' => 'Autorización requerida');
        jsonResponse($response, 401);
        die();
    }

  
    $arrTokenBearer = explode(" ", $authHeader);
    
    if (!isset($arrTokenBearer[0]) || $arrTokenBearer[0] != 'Bearer') {
        $arrResponse = array('status' => false, 'msg' => 'Error de formato: se espera Bearer <token>');
        jsonResponse($arrResponse, 400);
        die();
    }

    if (!isset($arrTokenBearer[1])) {
        $arrResponse = array('status' => false, 'msg' => 'Token no proporcionado');
        jsonResponse($arrResponse, 400);
        die();
    }

    $token = $arrTokenBearer[1];

    try {
        $decoded = JWT::decode($token, new Key(KEY_SECRET, 'HS256'));
        return (array) $decoded; 
    } catch (Exception $e) {
  
        $arrResponse = array('status' => false, 'msg' => 'Token inválido: ' . $e->getMessage());
        jsonResponse($arrResponse, 401);
        die();
    }
}  
                     
                    
                    