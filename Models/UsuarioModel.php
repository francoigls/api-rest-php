<?php

class UsuarioModel extends Mysql
{
    private $strNombre;
    private $strApellido;
    private $strEmail;
    private $strPassword;

    public function __construct()
    {
        parent::__construct();
    }

    public function setUser(string $nombre, string $apellido, string $email, string $password)
    {
        $this->strNombre   = $nombre;
        $this->strApellido = $apellido;
        $this->strEmail    = $email;
        $this->strPassword = $password;


        $sql = "SELECT id_usuario FROM usuario WHERE email = :email";
        $arrData = [
            ":email" => $this->strEmail
        ];


        $request = $this->select($sql, $arrData);

        if (empty($request)) {

            $queryInsert = "INSERT INTO usuario(nombre, apellido, email, password) 
                            VALUES (:nombre, :apellido, :email, :password)";

            $arrData = [
                ":nombre"   => $this->strNombre,
                ":apellido" => $this->strApellido,
                ":email"    => $this->strEmail,
                ":password" => $this->strPassword
            ];

            $requestInsert = $this->insert($queryInsert, $arrData);
            return $requestInsert;

        } else {
            return "el usuario ya existe";
        }
    }




            public function updateUser(int $id, string $nombre, string $apellido, string $email)
{
    $this->strNombre   = $nombre;
    $this->strApellido = $apellido;
    $this->strEmail    = $email;


    $sql = "SELECT id_usuario FROM usuario 
            WHERE email = :email AND id_usuario != :id";

    $arrData = [
        ":email" => $this->strEmail,
        ":id"    => $id
    ];

    $request = $this->select($sql, $arrData);

    if (empty($request)) {

        $queryUpdate = "UPDATE usuario 
                        SET nombre = :nombre,
                            apellido = :apellido,
                            email = :email
                        WHERE id_usuario = :id";

        $arrData = [
            ":nombre"   => $this->strNombre,
            ":apellido" => $this->strApellido,
            ":email"    => $this->strEmail,
            ":id"       => $id
        ];

        $requestUpdate = $this->update($queryUpdate, $arrData);
        return $requestUpdate;

    } else {
        return false;
    }
}


public function updatePassword(int $id, string $passwordActual, string $passwordNueva)
{

    $sql = "SELECT id_usuario FROM usuario 
            WHERE id_usuario = :id AND password = :password";

    $arrData = [
        ":id" => $id,
        ":password" => $passwordActual
    ];

    $request = $this->select($sql, $arrData);

    if (!empty($request)) {

        $queryUpdate = "UPDATE usuario 
                        SET password = :password 
                        WHERE id_usuario = :id";

        $arrData = [
            ":password" => $passwordNueva,
            ":id" => $id
        ];

        return $this->update($queryUpdate, $arrData);

    } else {

        return false;
    }
}

public function getUser(int $id)
{
    $sql = "SELECT id_usuario, nombre, apellido, email 
            FROM usuario 
            WHERE id_usuario = :id";

    $arrData = [
        ":id" => $id
    ];

    return $this->select($sql, $arrData);
}


public function getUsers()
{
    $sql = "SELECT id_usuario, nombre, apellido, email 
            FROM usuario";

    return $this->select_all($sql);
}


public function deleteUser(int $id)
{
    $sql = "UPDATE usuario 
            SET estado = 0 
            WHERE id_usuario = :id";

    $arrData = [
        ":id" => $id
    ];

    return $this->update($sql, $arrData);
}

public function loginUser(string $email, string $password)
{
    $sql = "SELECT id_usuario, nombre, apellido, email 
            FROM usuario
            WHERE email = :email 
            AND password = :password
            AND status = 1";

    $arrData = [
        ":email" => $email,
        ":password" => $password
    ];

    return $this->select($sql, $arrData);
}

}