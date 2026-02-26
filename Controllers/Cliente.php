<?php


    class Cliente extends Controllers{

        public function __construct()
        {       
               parent::__construct();
                
    
        }


        public function cliente($idcliente)
{
    try {

        $method = $_SERVER['REQUEST_METHOD'];
        $response = [];

        if ($method === "GET") {

                                 //validacion de tokens funciones en helpers()
                                $arrHeaders = getallheaders();
                                $reesponse = ftnAuthorization($arrHeaders);
                                //hasta aca

           if (empty($idcliente) or !is_numeric($idcliente)){
                $response = [
                            'status' => false,
                            'msg' => 'Error en los parametros'
                            ];
                            $code = 400;
                            JsonResponse($response,$code);
                            die();
            }

            $arrCliente = $this->model->getCliente($idcliente);

            if(empty($arrCliente)){
                    $response = [
                            'status' => false,
                            'msg' => 'Registro no encontrado'
                            ];
            }else{

                 $response = [
                            'status' => true,
                            'msg' => 'Datos encontrados', 'data' => $arrCliente
                            ];
            }

            $code = 200;
            JsonResponse($response,$code);
                           die();
            
         

        }else{
            
                    $response = [
                    'status' => false,
                    'msg' => 'Método no permitido: ' . $method
                    ];

                $code = 400;

        }

    } catch (Exception $e) {

        http_response_code(500);
        echo json_encode([
            'status' => false,
            'msg' => $e->getMessage()
        ]);}


}


        public function clientes(){
                   
        
                         try {

                        $method = $_SERVER['REQUEST_METHOD'];
                        $response = [];


                            if ($method === "GET") {
                                
                                //validacion de tokens funciones en helpers()
                                $arrHeaders = getallheaders();
                                $reesponse = ftnAuthorization($arrHeaders);
                                //hasta aca
                                
                                $arrData = $this->model->getClientes();
                                
                                if(empty($arrData)){
                                    $response = [
                                    'status' => true,
                                    'msg' => 'no hay datos para mostrar', 'data' => ''
                            ];
                                }else{
                                    $response = [
                                    'status' => true,
                                    'msg' => 'datos encontrados', 'data' => $arrData
                            ];
                                }

                                $code = 200;
                            }else{
                                  $response = [
                                    'status' => false,
                                    'msg' => 'Método no permitido: ' . $method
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







        public function registro()
        {
                        try {
                            $method = $_SERVER['REQUEST_METHOD'];
                            $response = [];

                            if ($method === "POST") {

                             //validacion de tokens funciones en helpers()
                                $arrHeaders = getallheaders();
                                $reesponse = ftnAuthorization($arrHeaders);
                                //hasta aca

                            $_POST = json_decode(file_get_contents('php://input'),true);

                                    if(empty($_POST['dni']))
                                    {
                                        
                                        $response = [
                                         'status' => false,
                                         'msg' => 'dni es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }

                                    if(!TestString($_POST['nombre']))
                                    {
                                        $response = [
                                         'status' => false,
                                         'msg' => 'el nombre es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }    

                                    if(!TestString($_POST['apellido']))
                                    {
                                        $response = [
                                         'status' => false,
                                         'msg' => 'el apellido es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }

                                    if(!TestEntero($_POST['telefono']))
                                    {
                                        $response = [
                                         'status' => false,
                                         'msg' => 'el telefono es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }

                                    if(!testEmail($_POST['email']))
                                    {
                                        $response = [
                                         'status' => false,
                                         'msg' => 'el email es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }

                                    if(empty($_POST['direccion']))
                                    {
                                        
                                        $response = [
                                         'status' => false,
                                         'msg' => 'direccion es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }




                                    $strDni = $_POST['dni'];
                                    $strNombre = ucwords(strtolower($_POST['nombre']));
                                    $strApellido = ucwords(strtolower($_POST['apellido']));
                                    $strTelefono = $_POST['telefono'];
                                    $strEmail = strtolower($_POST['email']);
                                    $strDireccion = $_POST['direccion'];

                                    $strCuil = !empty($_POST['cuil']) ? strClean($_POST['cuil']) : "";


                                    $request = $this->model->setCliente($strDni,
                                                                        $strNombre,
                                                                        $strApellido,
                                                                        $strTelefono,
                                                                        $strEmail,
                                                                        $strDireccion,
                                                                        $strCuil
                                                                    );
                                                                    
                            if($request > 0){
                            
                            $arrCliente = array('idPersona' =>$request,
                                                'dni' =>$strDni,
                                                'nombre' =>$strNombre,
                                                'apellido' =>$strApellido,
                                                'telefono' =>$strTelefono,
                                                'email' =>$strEmail,
                                                'direccion' =>$strDireccion,
                                                'cuil' =>$strCuil                
                            
                            );

                            $response = [
                            'status' => true,
                            'msg' => 'datos guardados correctamente', 'data' => $arrCliente
                            ];

                            
                            }else{
                            $response = [
                            'status' => false,
                            'msg' => 'DNI o email ya registrados'
                            ];

                            }



                            $code = 200;

                            }  else {

                                $response = [
                                'status' => false,
                                'msg' => 'Método no permitido: ' . $method
                                ];

                            $code = 400;
                            }

                            JsonResponse($response,$code);
                            die();

                        } catch (Exception $e) {

        http_response_code(500);
        echo json_encode([
            'status' => false,
            'msg' => $e->getMessage()
        ]);} die();
                        
                    }

       

        










    
         public function actualizar($idcliente){
            try{

            $method = $_SERVER['REQUEST_METHOD'];
            $response = [];
            
            
            
            
            
            
            if ($method === "PUT") {

                                //validacion de tokens funciones en helpers()
                                $arrHeaders = getallheaders();
                                $reesponse = ftnAuthorization($arrHeaders);
                                //hasta aca
                
            $arrData = json_decode(file_get_contents('php://input'),true);
            $code = 200;
            if (empty($idcliente) or !is_numeric($idcliente)){
                $response = [
                            'status' => false,
                            'msg' => 'Error en los parametros'
                            ];
                            $code = 400;
                            JsonResponse($response,$code);
                            die();
            }



            if(empty($arrData['dni']))
                                    {
                                        
                                        $response = [
                                         'status' => false,
                                         'msg' => 'dni es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }

                                    if(empty($arrData['nombre']) or !TestString($arrData['nombre']))
                                    {
                                        $response = [
                                         'status' => false,
                                         'msg' => 'el nombre es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }    

                                    if(empty($arrData['apellido']) or !TestString($arrData['apellido']))
                                    {
                                        $response = [
                                         'status' => false,
                                         'msg' => 'el apellido es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }

                                    if(empty($arrData['telefono']) or !TestEntero($arrData['telefono']))
                                    {
                                        $response = [
                                         'status' => false,
                                         'msg' => 'el telefono es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }

                                    if(empty($arrData['email']) or !testEmail($arrData['email']))
                                    {
                                        $response = [
                                         'status' => false,
                                         'msg' => 'el email es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }

                                    if(empty($arrData['direccion']))
                                    {
                                        
                                        $response = [
                                         'status' => false,
                                         'msg' => 'direccion es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }




                                    $strDni = $arrData['dni'];
                                    $strNombre = ucwords(strtolower($arrData['nombre']));
                                    $strApellido = ucwords(strtolower($arrData['apellido']));
                                    $strTelefono = $arrData['telefono'];
                                    $strEmail = strtolower($arrData['email']);
                                    $strDireccion = $arrData['direccion'];

                                    $strCuil = !empty($arrData['cuil']) ? strClean($arrData['cuil']) : "";

                                    $buscar_cliente = $this->model->getCliente($idcliente);
                                    if(empty($buscar_cliente))
                                        {
                                            $response = [
                                            'status' => false,
                                             'msg' => 'el cliente no existe'
                                          ];

                                         $code = 400;

                                         JsonResponse($response,$code);
                                         die();
                                        }
                                    
                                    $request = $this->model->putCliente($idcliente,
                                                                        $strDni,
                                                                        $strNombre,
                                                                        $strApellido,
                                                                        $strTelefono,
                                                                        $strEmail,
                                                                        $strDireccion,
                                                                        $strCuil
                                                                    );
                             if($request){

                             $arrCliente = array('idPersona' =>$idcliente,
                                                'dni' =>$strDni,
                                                'nombre' =>$strNombre,
                                                'apellido' =>$strApellido,
                                                'telefono' =>$strTelefono,
                                                'email' =>$strEmail,
                                                'direccion' =>$strDireccion,
                                                'cuil' =>$strCuil                
                            
                            );
                            $response = [
                            'status' => true,
                            'msg' => 'datos guardados correctamente', 'data' => $arrCliente
                            ];

                            }else{
                             $response = [
                            'status' => false,
                            'msg' => 'dni o mail ya registrado'
                            ];       
                             }                                     

            }else{
                 $response = [
                                'status' => false,
                                'msg' => 'Método no permitido: ' . $method
                                ];

                            $code = 400;
            }
            JsonResponse($response,$code);
                            die();

            } catch (Exception $e){
                {

        http_response_code(500);
        echo json_encode([
            'status' => false,
            'msg' => $e->getMessage()
        ]);}
            }
            die();




       }





       public function eliminar($idcliente){

             try{

            $method = $_SERVER['REQUEST_METHOD'];
            $response = [];
            
                if ($method === "DELETE") 
                {
                

                //validacion de tokens funciones en helpers()
                                $arrHeaders = getallheaders();
                                $reesponse = ftnAuthorization($arrHeaders);
                                //hasta aca


                if (empty($idcliente) or !is_numeric($idcliente)){
                $response = [
                            'status' => false,
                            'msg' => 'Error en los parametros'
                            ];
                            $code = 400;
                            JsonResponse($response,$code);
                            die();
                }

                $buscar_cliente = $this->model->getCliente($idcliente);
                                    if(empty($buscar_cliente))
                                        {
                                            $response = [
                                            'status' => false,
                                             'msg' => 'el cliente no existe'
                                          ];

                                         $code = 400;

                                         JsonResponse($response,$code);
                                         die();
                                        }

                $request = $this->model->deleteCliente($idcliente);

                if($request){
                        $response = [
                                            'status' => true,
                                             'msg' => 'el cliente fue eliminado'
                                          ];
                }else{

                $response = [
                                            'status' => false,
                                             'msg' => 'el cliente no pudo ser eliminado'
                                          ];
                }

                $code = 200;

                $response = [
                                'status' => true,
                                'msg' => 'cliente eliminado'
                                    ]; 
                $code = 200;

                    }else{
                        $response = [
                                'status' => false,
                                'msg' => 'Método no permitido: ' . $method
                                    ];

                            $code = 400;
                        }
       
        JsonResponse($response,$code);
                            die();              
       }catch (Exception $e){
               {

        http_response_code(500);
        echo json_encode([
            'status' => false,
            'msg' => $e->getMessage()
        ]);}
        }die();
    }

    }
    