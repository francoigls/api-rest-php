<?php


    class Producto extends Controllers{

        public function __construct()
        {       
                            try {

                $arrHeaders = getallheaders();
                $response = ftnAuthorization($arrHeaders);

            }catch (\Throwable $e) {
                $arrResponse = array('status' => false , 'msg' => $e->getMessage());
                jsonResponse($arrResponse,400);
                die();
                }

               parent::__construct();
                
    
        }


        

        public function registro(){

            try {

                $method = $_SERVER['REQUEST_METHOD'];
                $response = [];

                 if ($method === "POST"){

                 $_POST = json_decode(file_get_contents('php://input'),true);
                
                if(empty($_POST['codigo']))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'codigo es requerido'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }
                if(empty($_POST['nombre']))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'nombre es requerido'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }
                if(empty($_POST['descripcion']))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'descripcion es requerido'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }
                if(empty($_POST['precio']) or !is_numeric($_POST['precio']))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'error en el precio'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }
                 
                    
                        $codigo = strClean($_POST['codigo']);
                        $nombre = strClean($_POST['nombre']);
                        $descripcion = strClean($_POST['descripcion']);
                        $precio = $_POST['precio'];

                        $request = $this->model->setProducto($codigo,
                                                             $nombre,
                                                             $descripcion,
                                                             $precio 
                                                            );

                        if($request > 0)
                            {
                                $arrProducto = array ('idProducto' =>$request,
                                                      'codigo' =>$codigo,
                                                      'nombre' =>$nombre,
                                                      'descripcion' =>$descripcion,
                                                      'precio' =>$precio
                                );
                                $response = [
                            'status' => true,
                            'msg' => 'datos guardados correctamente', 'data' => $arrProducto
                            ];
                            }else{
                                $response = [
                            'status' => false,
                            'msg' => 'el codigo ya existe'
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
                          ]);}

                        die();


        }

        public function actualizar($idProducto){


            try {
                $method = $_SERVER['REQUEST_METHOD'];
                $response = [];
                
                 if ($method == "PUT"){

                     $arrData = json_decode(file_get_contents('php://input'),true);

                    if(empty($idProducto) or !is_numeric($idProducto)){
                        $response = array('status' => false , 'msg' => 'Error en los parametros');
                         $code = 400;
                         jsonResponse($response,$code);
                         die();
                    }
                    if(empty($arrData['codigo']))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'codigo es requerido'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }
                if(empty($arrData['nombre']))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'nombre es requerido'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }
                if(empty($arrData['descripcion']))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'descripcion es requerido'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }
                if(empty($arrData['precio']) or !is_numeric($arrData['precio']))
                    {
                      $response = [
                                    'status' => false,
                                    'msg' => 'error en el precio'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();  
                    }
                 
                    
                        $codigo = strClean($arrData['codigo']);
                        $nombre = strClean($arrData['nombre']);
                        $descripcion = strClean($arrData['descripcion']);
                        $precio = $arrData['precio'];
                 
                        $buscar_producto = $this->model->getProducto($idProducto);
                        
                        if(empty($buscar_producto)){
                             $response = [
                                    'status' => false,
                                    'msg' => 'el producto no existe'
                            ];
                            $code = 200;
                            JsonResponse($response,$code);
                                 die();
                        }

                        $request = $this->model->putProducto($idProducto,
                                                             $codigo,
                                                             $nombre,
                                                             $descripcion,
                                                             $precio);

                        if($request){

                            $arrProducto = array ('idProducto' =>$idProducto,
                                                      'codigo' =>$codigo,
                                                      'nombre' =>$nombre,
                                                      'descripcion' =>$descripcion,
                                                      'precio' =>$precio
                                );
                            $response = [
                                'status' => true,
                                'msg' => 'Producto actualizado correctamente'
                                ];
                            $code = 200;

                        }else{  

                            $response = [
                                'status' => false,
                                'msg' => 'El código ya existe'
                                ];
                            $code = 409;

                        }

                            JsonResponse($response,$code);
                            die();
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
                          }

                        die();
                     }



        public function productos($params){

            try{
                 $method = $_SERVER['REQUEST_METHOD'];
                 $response = [];
                
                 if ($method == "GET")
                    {

                    $arrData = $this->model->getProductos();
                   if(empty($arrData)){
                    $response = [
                                    'status' => true,
                                    'msg' => 'no hay productos para mostrar',
                                    'data' => ''
                            ];
                            $code = 400;
                   }else{
                     $response = [
                                'status' => true,
                                'msg' => 'Producto encontrado', 'data' => $arrData
                                ];
                            $code = 200;
                   }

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
                          }

                        die();
                     }
        



        

        public function producto($idProducto){

            
            try{
            $method = $_SERVER['REQUEST_METHOD'];
            $response = [];
                
                 if ($method == "GET")
                    {
                    if(empty($idProducto) or !is_numeric($idProducto)){
                        $response = array('status' => false , 'msg' => 'Error en los parametros');
                        $code = 400;
                        jsonResponse($response,$code);
                        die();
}               
                $arrData = $this->model->getProducto($idProducto);
                if(empty($arrData)){
                            $response = [
                                    'status' => false,
                                    'msg' => 'registro no encontrado'
                            ];
                            $code = 400;
                }else{
                            $response = [
                                'status' => true,
                                'msg' => 'datos encontrados',
                                'data' => $arrData
                                ];
                            $code = 200;

                }
                

                $code = 200;

                //$arrData = json_decode(file_get_contents('php://input'),true);
                 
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
                          }

                        die();
                     }
    


                public function eliminar($idProducto){


                     try{
                        $method = $_SERVER['REQUEST_METHOD'];
                        $response = [];
                
                        if ($method == "DELETE"){

                             if(empty($idProducto) or !is_numeric($idProducto)){
                             $response = array('status' => false , 'msg' => 'Error en los parametros');
                             $code = 400;
                             jsonResponse($response,$code);
                             die();
                            }
                            $request = $this->model->getProducto($idProducto);
                            
                            if(empty($request))
                                {
                                    $response = array('status' => false , 'msg' => 'el producto no existe');

                                    jsonResponse($response,400);
                                    die();
                                }else{

                                    $request = $this->model->deleteProducto($idProducto);
                                    if($request){
                                         $response = array('status' => true , 'msg' => 'registro eliminado');
                                    }else{
                                         $response = array('status' => false , 'msg' => 'el producto no existe o ya fue eliminado');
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




            }
       
    