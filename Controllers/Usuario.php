<?php


    class Usuario extends Controllers{

        public function __construct()
        {       
               parent::__construct();
                
    
        }


        public function registro(){
            try {
                            $method = $_SERVER['REQUEST_METHOD'];
                            $response = [];

                            if ($method === "POST") {

                            $_POST = json_decode(file_get_contents('php://input'),true);

                                    if(empty($_POST['nombre']))
                                    {
                                        
                                        $response = [
                                         'status' => false,
                                         'msg' => 'nombre es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }

                                    if(!TestString($_POST['apellido']))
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


                                    if(!testEmail($_POST['email']))
                                    {
                                        $response = [
                                         'status' => false,
                                         'msg' => 'el email es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }

                                    if(empty($_POST['password']))
                                    {
                                        
                                        $response = [
                                         'status' => false,
                                         'msg' => 'el password es requerido'
                                         ];
                                        JsonResponse($response,200);
                                        die();
                                    }




                                    $strNombre = ucwords(strtolower($_POST['nombre']));
                                    $strApellido = ucwords(strtolower($_POST['apellido']));
                                    $strpsw = hash("SHA256", $_POST['password']);
                                    $strEmail = strClean($_POST['email']);



                                    $request = $this->model->setUser(
                                                                        $strNombre,
                                                                        $strApellido,
                                                                        $strEmail,
                                                                        $strpsw
                                                                    );

            if ($request > 0) {

                $response = [
                    'status' => true,
                    'msg' => 'Usuario registrado correctamente',
                    'id_usuario' => $request
                ];

            } else {

                $response = [
                    'status' => false,
                    'msg' => 'No fue posible registrar el usuario'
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
                        ]);
                        } die();
        }
    
        
        public function actualizar(){
    try {

        $method = $_SERVER['REQUEST_METHOD'];
        $response = [];

        if ($method === "PUT") {

            $_PUT = json_decode(file_get_contents('php://input'), true);

            if (empty($_PUT['id_usuario'])) {
                JsonResponse([
                    'status' => false,
                    'msg' => 'id_usuario es requerido'
                ], 200);
                die();
            }

            if (empty($_PUT['nombre'])) {
                JsonResponse([
                    'status' => false,
                    'msg' => 'nombre es requerido'
                ], 200);
                die();
            }

            if (empty($_PUT['apellido']) || !TestString($_PUT['apellido'])) {
                JsonResponse([
                    'status' => false,
                    'msg' => 'apellido es requerido'
                ], 200);
                die();
            }

            if (empty($_PUT['email']) || !testEmail($_PUT['email'])) {
                JsonResponse([
                    'status' => false,
                    'msg' => 'email no válido'
                ], 200);
                die();
            }

            $intId     = intval($_PUT['id_usuario']);
            $strNombre = ucwords(strtolower($_PUT['nombre']));
            $strApellido = ucwords(strtolower($_PUT['apellido']));
            $strEmail  = strClean($_PUT['email']);

            $request = $this->model->updateUser(
                $intId,
                $strNombre,
                $strApellido,
                $strEmail
            );

            if ($request) {

                $response = [
                    'status' => true,
                    'msg' => 'Usuario actualizado correctamente'
                ];

            } else {

                $response = [
                    'status' => false,
                    'msg' => 'No fue posible actualizar el usuario'
                ];
            }

            JsonResponse($response, 200);
            die();

        } else {

            JsonResponse([
                'status' => false,
                'msg' => 'Método no permitido'
            ], 400);
            die();
        }

    } catch (Exception $e) {

        JsonResponse([
            'status' => false,
            'msg' => $e->getMessage()
        ], 500);
        die();
    }
}


public function actualizarPassword(){
    try {

        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === "PUT") {

            $_PUT = json_decode(file_get_contents('php://input'), true);

            if (empty($_PUT['id_usuario'])) {
                JsonResponse([
                    'status' => false,
                    'msg' => 'id_usuario es requerido'
                ],200);
                die();
            }

            if (empty($_PUT['password_actual'])) {
                JsonResponse([
                    'status' => false,
                    'msg' => 'password_actual es requerido'
                ],200);
                die();
            }

            if (empty($_PUT['password_nueva'])) {
                JsonResponse([
                    'status' => false,
                    'msg' => 'password_nueva es requerido'
                ],200);
                die();
            }

            $intId = intval($_PUT['id_usuario']);
            $strPasswordActual = hash("SHA256", $_PUT['password_actual']);
            $strPasswordNueva  = hash("SHA256", $_PUT['password_nueva']);

            $request = $this->model->updatePassword(
                $intId,
                $strPasswordActual,
                $strPasswordNueva
            );

            if ($request) {

                $response = [
                    'status' => true,
                    'msg' => 'Contraseña actualizada correctamente'
                ];

            } else {

                $response = [
                    'status' => false,
                    'msg' => 'La contraseña actual es incorrecta'
                ];
            }

            JsonResponse($response,200);
            die();

        } else {

            JsonResponse([
                'status' => false,
                'msg' => 'Método no permitido'
            ],400);
            die();
        }

    } catch (Exception $e) {

        JsonResponse([
            'status' => false,
            'msg' => $e->getMessage()
        ],500);
        die();
    }
}


public function usuario(){
    try {

        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === "GET") {

            if (empty($_GET['id'])) {
                JsonResponse([
                    'status' => false,
                    'msg' => 'id es requerido'
                ],200);
                die();
            }

            $intId = intval($_GET['id']);

            if ($intId <= 0) {
                JsonResponse([
                    'status' => false,
                    'msg' => 'id no válido'
                ],200);
                die();
            }

            $request = $this->model->getUser($intId);

            if (!empty($request)) {

                $response = [
                    'status' => true,
                    'data' => $request
                ];

            } else {

                $response = [
                    'status' => false,
                    'msg' => 'Usuario no encontrado'
                ];
            }

            JsonResponse($response,200);
            die();

        } else {

            JsonResponse([
                'status' => false,
                'msg' => 'Método no permitido'
            ],400);
            die();
        }

    } catch (Exception $e) {

        JsonResponse([
            'status' => false,
            'msg' => $e->getMessage()
        ],500);
        die();
    }
}

public function usuarios(){
    try {

        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === "GET") {

            $request = $this->model->getUsers();

            if (!empty($request)) {

                $response = [
                    'status' => true,
                    'data' => $request
                ];

            } else {

                $response = [
                    'status' => false,
                    'msg' => 'No hay usuarios registrados'
                ];
            }

            JsonResponse($response,200);
            die();

        } else {

            JsonResponse([
                'status' => false,
                'msg' => 'Método no permitido'
            ],400);
            die();
        }

    } catch (Exception $e) {

        JsonResponse([
            'status' => false,
            'msg' => $e->getMessage()
        ],500);
        die();
    }
}

public function eliminar(){
    try {

        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === "DELETE") {

            $_DELETE = json_decode(file_get_contents('php://input'), true);

            if (empty($_DELETE['id_usuario'])) {
                JsonResponse([
                    'status' => false,
                    'msg' => 'id_usuario es requerido'
                ],200);
                die();
            }

            $intId = intval($_DELETE['id_usuario']);

            $request = $this->model->deleteUser($intId);

            if ($request) {

                $response = [
                    'status' => true,
                    'msg' => 'Usuario desactivado correctamente'
                ];

            } else {

                $response = [
                    'status' => false,
                    'msg' => 'No fue posible desactivar el usuario'
                ];
            }

            JsonResponse($response,200);
            die();

        } else {

            JsonResponse([
                'status' => false,
                'msg' => 'Método no permitido'
            ],400);
            die();
        }

    } catch (Exception $e) {

        JsonResponse([
            'status' => false,
            'msg' => $e->getMessage()
        ],500);
        die();
    }
}


public function login(){
    try {

        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === "POST") {

            $_POST = json_decode(file_get_contents('php://input'), true);

            if (empty($_POST['email']) || !testEmail($_POST['email'])) {
                JsonResponse([
                    'status' => false,
                    'msg' => 'Email no válido'
                ],200);
                die();
            }

            if (empty($_POST['password'])) {
                JsonResponse([
                    'status' => false,
                    'msg' => 'Password es requerido'
                ],200);
                die();
            }

            $strEmail = strClean($_POST['email']);
            $strPassword = hash("SHA256", $_POST['password']);

            $request = $this->model->loginUser($strEmail, $strPassword);

            if (!empty($request)) {

                $response = [
                    'status' => true,
                    'msg' => 'Login correcto',
                    'data' => $request
                ];

            } else {

                $response = [
                    'status' => false,
                    'msg' => 'Credenciales incorrectas'
                ];
            }

            JsonResponse($response,200);
            die();

        } else {

            JsonResponse([
                'status' => false,
                'msg' => 'Método no permitido'
            ],400);
            die();
        }

    } catch (Exception $e) {

        JsonResponse([
            'status' => false,
            'msg' => $e->getMessage()
        ],500);
        die();
    }
}

    }