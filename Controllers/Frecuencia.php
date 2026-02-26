<?php


    class Frecuencia extends Controllers{

        public function __construct()
        {       
               parent::__construct();
                
    
        }


        public function frecuencia($idfrecuencia){

            try {

                $method = $_SERVER['REQUEST_METHOD'];
                $response = [];

                 if ($method === "GET"){
                    if(empty($idfrecuencia) or !is_numeric($idfrecuencia)){
                        $response = array('status' => false , 'msg' => 'Error en los parametros');
                         $code = 400;
                         jsonResponse($response,$code);
                         die();
                    }

                        $buscar_frecuencia = $this->model->getFrecuencia($idfrecuencia);
                        if(empty($buscar_frecuencia)){
                        $response = [
                                    'status' => false,
                                    'msg' => 'el registro no existe'
                            ];

                                 die();  
                 }else{
                    
                                        $response = [
                                                       'status' => true,
                                                       'msg' => 'datos actualizados correctamente', 'data' => $buscar_frecuencia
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

        public function registro($idfrecuencia){


                try {

                $method = $_SERVER['REQUEST_METHOD'];
                $response = [];

                 if ($method === "POST"){
                 
                 
                 $_POST = json_decode(file_get_contents('php://input'),true);

                 
                if(empty($_POST['frecuencia']))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'frecuencia es requerida'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }
                 
                $srtFrecuencia = ucwords(strClean($_POST['frecuencia']));
                $request = $this->model->setFrecuencia($srtFrecuencia);
                if($request > 0){

                    $arrfrecuencia = array(
                                        'idFrecuencia' => $request,
                                        'frecuencia' => $srtFrecuencia
                    );
                    $response = array('status' => true, 'msg' => 'datos guardados correctamente', 'data' => $arrfrecuencia);
                }else{
                    $response = [
                                    'status' => false,
                                    'msg' => 'frecuencia ya existente'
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


        public function actualizar($idfrecuencia){


            try{
                $method = $_SERVER['REQUEST_METHOD'];
                $response = [];

                 if ($method === "PUT"){
                    
                 $arrData = json_decode(file_get_contents('php://input'),true);

                 if(empty($idfrecuencia) or !is_numeric($idfrecuencia)){
                        $response = array('status' => false , 'msg' => 'Error en los parametros');
                         $code = 400;
                         jsonResponse($response,$code);
                         die();
                    }
                 if(empty($arrData['frecuencia']))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'frecuencia es requerida'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }
                 $srtFrecuencia = ucwords(strClean($arrData['frecuencia']));
                 $buscar_frecuencia = $this->model->getFrecuencia($idfrecuencia);
                 
                 if(empty($buscar_frecuencia)){
                    $response = [
                                    'status' => false,
                                    'msg' => 'el registro no existe'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                 }


                $request = $this->model->putFrecuencia($idfrecuencia,$srtFrecuencia);
                if(empty($request)){

                    $arrfrecuencia = array(
                                        'idFrecuencia' => $idfrecuencia,
                                        'frecuencia' => $srtFrecuencia
                                        );
                    
                                        $response = [
                                                       'status' => true,
                                                       'msg' => 'datos actualizados correctamente', 'data' => $arrfrecuencia
                                               ];

                                               $code = 200;

                }else{

                                         $response = [
                                                       'status' => false,
                                                       'msg' => 'el registro ya existe'
                                               ];

                }
                die();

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

        public function eliminar($idfrecuencia){

                try{
                        $method = $_SERVER['REQUEST_METHOD'];
                        $response = [];
                
                        if ($method == "DELETE"){

                             if(empty($idfrecuencia) or !is_numeric($idfrecuencia)){
                             $response = array('status' => false , 'msg' => 'Error en los parametros');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                            }
                            $request = $this->model->getFrecuencia($idfrecuencia);
                            
                            if(empty($request))
                                {
                                    $response = array('status' => false , 'msg' => 'el registro no existe');

                                    jsonResponse($response,400);
                                    die();
                                }else{

                                    $request = $this->model->deleteFrecuencia($idfrecuencia);
                                    if($request){
                                         $response = array('status' => true , 'msg' => 'registro eliminado');
                                    }else{
                                         $response = array('status' => false , 'msg' => 'la frecuencia no existe o ya fue eliminado');
                                    }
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
                    die;
                }catch (Exception $e) {

                        http_response_code(500);
                         echo json_encode([
                         'status' => false,
                         'msg' => $e->getMessage()
                          ]);
                          }

                        die();
                     }    




    

        public function frecuencias($idfrecuencia){

             try {

                $method = $_SERVER['REQUEST_METHOD'];
                $response = [];

                 if ($method === "GET"){

                        $arrData = $this->model->getFrecuencias();
                        if(empty($arrData)){
                        $response = [
                                    'status' => false,
                                    'msg' => 'no hay datos que mostrar',
                                    'data' => ""
                            ];

                                 die();  
                 }else{
                    
                                        $response = [
                                                       'status' => true,
                                                       'msg' => 'datos encontrados correctamente', 'data' => $arrData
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
        }
       
    