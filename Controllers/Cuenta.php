<?php


    class Cuenta extends Controllers{

        public function __construct()
        {       

               parent::__construct();
                
    
        }


        public function cuenta($idcuenta){

    try {

        $method = $_SERVER['REQUEST_METHOD'];

        if ($method !== "GET") {
            $response = [
                'status' => false,
                'msg' => 'Metodo no permitido: ' . $method
            ];
            JsonResponse($response, 405);
            die();
        }

        if (empty($idcuenta) || !is_numeric($idcuenta)) {
            $response = [
                'status' => false,
                'msg' => 'Error en los parametros'
            ];
            JsonResponse($response, 400);
            die();
        }

        $buscar_cuenta = $this->model->getcuenta($idcuenta);

        if (empty($buscar_cuenta)) {
            $response = [
                'status' => false,
                'msg' => 'Cuenta no encontrada'
            ];
            $code = 404;
        } else {
                $arrMoviemientos = $this->model->getMovimientos($idcuenta);   
                $buscar_cuenta['movimientos'] = $arrMoviemientos;
        $response = [
                'status' => true,
                'msg' => 'Datos encontrados',
                'data' => $buscar_cuenta
            ];
            $code = 200;
        }

        JsonResponse($response, $code);
        die();

    } catch (Exception $e) {

        JsonResponse([
            'status' => false,
            'msg' => $e->getMessage()
        ], 500);

        die();
    }
}


        public function cuentas(){

    try {

        $method = $_SERVER['REQUEST_METHOD'];
        $response = [];

        if ($method === "GET"){

            $arrCuentas = $this->model->getCuentas();

            if(empty($arrCuentas)){
                $response = [
                    'status' => false,
                    'msg' => 'no hay datos que mostrar',
                    'data' => []
                ];
            }else{
                $response = [
                    'status' => true,
                    'msg' => 'datos encontrados correctamente',
                    'data' => $arrCuentas
                ];
            }

            $code = 200;

        }else{
            $response = [
                'status' => false,
                'msg' => 'metodo no permitido ' .$method
            ];
            $code = 400;
        }

        JsonResponse($response,$code);
        die();

    }catch (Exception $e) {

        http_response_code(500);
        echo json_encode([
            'status' => false,
            'msg' => $e->getMessage()
        ]);
        die();
    }
}


        public function registro(){

            try {

                $method = $_SERVER['REQUEST_METHOD'];
                $response = [];

                 if ($method === "POST"){
                 
                 
                 $_POST = json_decode(file_get_contents('php://input'),true);
                 
                 

                if(empty($_POST['personaId']) or !is_numeric($_POST['personaId'])){
                             $response = array('status' => false , 'msg' => 'el cliente es requerido');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }

                if(empty($_POST['productoId']) or !is_numeric($_POST['productoId'])){
                             $response = array('status' => false , 'msg' => 'el producto es requerido');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }

                if(empty($_POST['frecuenciaId']) or !is_numeric($_POST['frecuenciaId'])){
                             $response = array('status' => false , 'msg' => 'la frecuencia es requerida');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }
                
                if(empty($_POST['monto']) or !is_numeric($_POST['monto'])){
                             $response = array('status' => false , 'msg' => 'el monto es requerido');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }

                if(empty($_POST['cuotas']) or !is_numeric($_POST['cuotas'])){
                             $response = array('status' => false , 'msg' => 'la cuota es requerida');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }

                if(empty($_POST['monto_cuota']) or !is_numeric($_POST['monto_cuota'])){
                             $response = array('status' => false , 'msg' => 'el monto de la cuota es requerido');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }

                if(empty($_POST['cargo']) or !is_numeric($_POST['cargo'])){
                             $response = array('status' => false , 'msg' => 'el cargo es requerido');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }

                if(empty($_POST['saldo']) or !is_numeric($_POST['saldo'])){
                             $response = array('status' => false , 'msg' => 'el saldo es requerido');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }
                        $intPersonasId = strClean($_POST['personaId']);
                        $intProductoId = strClean($_POST['productoId']);
                        $intFrecuenciaId = strClean($_POST['frecuenciaId']);
                        $strMonto = strClean($_POST['monto']);
                        $strCuotas = strClean($_POST['cuotas']);
                        $strMontocuotas = strClean($_POST['monto_cuota']);
                        $strCargo = strClean($_POST['cargo']);
                        $strSaldo = strClean($_POST['saldo']);

                    $request = $this->model->setCuenta(
                     $intPersonasId,
                      $intProductoId,
                      $intFrecuenciaId,
                      $strMonto,
                      $strCuotas,
                      $strMontocuotas,
                      $strCargo,
                      $strSaldo
                    );


                
                if(is_numeric($request) and $request > 0){

                    $arrCuenta = array(
                                        'idContrato' => $request
);
                    $response = array('status' => true, 'msg' => 'datos guardados correctamente', 'data' => $arrCuenta);
                }else{
                     $arrCuenta = array(
                                        'msg_tecnico' => $request
);
                    $response = [
                                    'status' => false,
                                    'msg' => 'crear el contraro',
                                    'msg_tecnico' =>$request
                            ]; 
                }
                            
                 $code = 200;
                 }else{
                     $response = [
                                    'status' => false,
                                    'msg' => 'metodo no permitido ' .$method
                            ];
                            $code = 400;}

                            JsonResponse($response,$code);
                                 die();
                }catch (Exception $e) {

                        http_response_code(500);
                         echo json_encode([
                         'status' => false,
                         'msg' => $e->getMessage()
                          ]);}

                        die();

        }

    public function orden($idcuenta){

        try {

        $method = $_SERVER['REQUEST_METHOD'];

        if ($method !== "GET") {
            $response = [
                'status' => false,
                'msg' => 'Metodo no permitido: ' . $method
            ];
            JsonResponse($response, 405);
            die();
        }

        if (empty($idcuenta) || !is_numeric($idcuenta)) {
            $response = [
                'status' => false,
                'msg' => 'Error en los parametros'
            ];
            JsonResponse($response, 400);
            die();
        }

        $buscar_cuenta = $this->model->getcuenta($idcuenta);

        if (empty($buscar_cuenta)) {
            $response = [
                'status' => false,
                'msg' => 'Cuenta no encontrada'
            ];
            $code = 404;
        } else {
               
        $response = [
                'status' => true,
                'msg' => 'Datos encontrados',
                'data' => $buscar_cuenta
            ];
            $code = 200;
        }

        JsonResponse($response, $code);
        die();

    } catch (Exception $e) {

        JsonResponse([
            'status' => false,
            'msg' => $e->getMessage()
        ], 500);

        die();
    }

    }  
    }