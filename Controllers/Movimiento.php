<?php


    class Movimiento extends Controllers{

        public function __construct()
        {       
               parent::__construct();
                
    
        }


        public function registroTipoMovimiento(){


                try {

                $method = $_SERVER['REQUEST_METHOD'];
                $response = [];

                 if ($method === "POST"){
                 
                 
                 $_POST = json_decode(file_get_contents('php://input'),true);

                 
                if(empty($_POST['movimiento']))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'movimiento es requerido'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }

                if(empty($_POST['tipo_movimiento']) or ($_POST['tipo_movimiento'] != 1 and $_POST['tipo_movimiento'] != 2))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'error en tipo de movimiento'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }
                if(empty($_POST['descripcion']))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'descripcion es requerida'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }    

                 
                $srtMovimiento = ucwords(strClean($_POST['movimiento']));
                $intTipoMovimiento = $_POST['tipo_movimiento'];
                $srtDescripcion = strClean($_POST['descripcion']);
                $request = $this->model->setTipoMovimiento($srtMovimiento,$intTipoMovimiento,$srtDescripcion);
                if($request > 0){

                    $arrfrecuencia = array(
                                        'idtipomovimiento' => $request,
                                        'movimiento' => $srtMovimiento,
                                        'tipo_movimiento' => $intTipoMovimiento,
                                        'descripcion' => $srtDescripcion
                    );
                    $response = array('status' => true, 'msg' => 'datos guardados correctamente', 'data' => $arrfrecuencia);
                }else{
                    $response = [
                                    'status' => false,
                                    'msg' => 'movimiento ya existente'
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

       
        public function TipoMovimiento(){

            try {

                $method = $_SERVER['REQUEST_METHOD'];
                $response = [];

                 if ($method === "GET"){
                 
                 $arrData = $this->model->getTiposMoviemiento();


                 
                if(empty($arrData))
                    {
                      $response = [
                                    'status' => true,
                                    'msg' => 'no hay movimientos que mostrar',
                                    'data' => ""
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }else{
                        $response = [
                                    'status' => true,
                                    'msg' => 'datos encontrados',
                                    'data' => $arrData
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die(); 
                    }



                $srtMovimiento = ucwords(strClean($_POST['movimiento']));
                $intTipoMovimiento = $_POST['tipo_movimiento'];
                $srtDescripcion = strClean($_POST['descripcion']);
                $request = $this->model->setTipoMovimiento($srtMovimiento,$intTipoMovimiento,$srtDescripcion);
                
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



        ///////////////////////////////////////// tabla movimiento //////////////////////////////////////////////

        public function registroMovimiento(){

                try {

                $method = $_SERVER['REQUEST_METHOD'];
                $response = [];

                 if ($method === "POST"){
                 
                 
                 $_POST = json_decode(file_get_contents('php://input'),true);
                 
                 

                if(empty($_POST['cuentaId']) or !is_numeric($_POST['cuentaId'])){
                             $response = array('status' => false , 'msg' => 'error en la cuenta');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }

                if(empty($_POST['tipoMovimientoId']) or !is_numeric($_POST['tipoMovimientoId'])){
                             $response = array('status' => false , 'msg' => 'error en el id del tipo de movimiento');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }
                
                if(empty($_POST['movimiento']) or ($_POST['movimiento'] != 1)){
                             $response = array('status' => false , 'msg' => 'error en el movimiento');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }

                if(empty($_POST['monto']) or !is_numeric($_POST['monto'])){
                             $response = array('status' => false , 'msg' => 'erro en el monto');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }
                
                if(empty($_POST['descripcion'])){
                             $response = array('status' => false , 'msg' => 'descripcion');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }

                
                        $intCuentaId = intval($_POST['cuentaId']);
                        $inttipoMovimientoId = intval($_POST['tipoMovimientoId']);
                        $intMovimiento = intval($_POST['movimiento']);
                        $dblMonto = floatval($_POST['monto']);
                        $strDescripcion = strClean($_POST['descripcion']);

                    $request = $this->model->setMovimiento(
                    $intCuentaId,
                    $inttipoMovimientoId,
                    $intMovimiento,
                    $dblMonto,
                    $strDescripcion
                    );


                
                if(is_numeric($request) and $request > 0){

                    $request = array(
                                        'idMovimiento' => $request
);
                    $response = array('status' => true, 'msg' => 'datos guardados correctamente', 'data' => $request);
                }else{
                     $arrCuenta = array(
                                        'msg_tecnico' => $request
);
                    $response = [
                                    'status' => false,
                                    'msg' => 'crear el contraro',
                                    'msg_tecnico' =>$arrCuenta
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


        public function movimiento($idmovimiento){
    try {

        $method = $_SERVER['REQUEST_METHOD'];
        $response = [];

        if($method == "GET") {

            if(empty($idmovimiento) or !is_numeric($idmovimiento)){
                $response = array('status' => false , 'msg' => 'Error en los parametros');
                jsonResponse($response,400);
                die();
            }

            $idmovimiento = strClean($idmovimiento);
            $arrMovimiento = $this->model->getMovimiento($idmovimiento);

            if(empty($arrMovimiento)){
                $response = array('status' => false , 'msg' => 'Registro no encontrado');
            }else{
                $response = array(
                    'status' => true,
                    'msg' => 'Datos encontrados',
                    'data' => $arrMovimiento
                );
            }

            $code = 200;

        }else{
            $response = array(
                'status' => false,
                'msg' => 'Error en la solicitud '.$method
            );
            $code = 400;
        }

        jsonResponse($response,$code);
        die();

    } catch (Exception $e) {

        http_response_code(500);
        echo json_encode([
            'status' => false,
            'msg' => $e->getMessage()
        ]);
        die();
    }
}



public function movimientos(){
    try {

                $method = $_SERVER['REQUEST_METHOD'];
                $response = [];

                 if ($method === "GET"){

                    $arrMovimientos = $this->model->getMovimientos();
                
                if(empty($arrMovimientos)){
                             $response = array('status' => false , 'msg' => 'no hay datos para mostrar', 'data' => "");
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                }else{
                    $response = array('status' => true , 'msg' => 'datos encontrados', 'data' => $arrMovimientos);
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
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
}    