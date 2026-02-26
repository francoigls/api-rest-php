<?php

class ClienteModel extends Mysql
{

    private $intIdPersona;
    private $strDni;
    private $strNombre;
    private $strApellido;
    private $strTelefono;
    private $strEmail;
    private $strDireccion;
    private $strCuil;
    private $intStatus;

    public function __construct()
    {
        parent::__construct();
    }



    public function setCliente( string $strDni,
                                string $strNombre,
                                string $strApellido,
                                string $strTelefono,
                                string $strEmail,
                                string $strDireccion,
                                string $strCuil)
        {
        $this->strDni = $strDni;
        $this->strNombre = $strNombre;
        $this->strApellido = $strApellido;
        $this->strTelefono = $strTelefono;
        $this->strEmail = $strEmail;
        $this->strDireccion = $strDireccion;
        $this->strCuil = $strCuil;

        $sql = "SELECT  dni, email FROM persona WHERE (email = :email OR dni = :dni) and status = :status; ";
        $arrParams = array(
                            ":email" => $this->strEmail,
                            ":dni" => $this->strDni,
                            ":status" => 1
        );

        $request = $this->select($sql,$arrParams);

        if(!empty($request)){

            return false;
        }else{

            $query_insert= "INSERT INTO persona(dni, nombre, apellido, telefono, email, direccion, cuil, status) 
                            VALUES (:dni, :nombre, :apellido, :telefono, :email, :direccion, :cuil, :status) ";
            
            $arrData = array(":dni" => $this->strDni,
                             ":nombre" => $this->strNombre,
                             ":apellido" => $this->strApellido,
                             ":telefono" => $this->strTelefono,
                             ":email" => $this->strEmail,
                             ":direccion" => $this->strDireccion,
                             ":cuil" => $this->strCuil,
                             ":status" => 1
            );

            $request_insert = $this->insert($query_insert,$arrData);
            return $request_insert;
        }
        
    // testeo de la llegada de datos dep(get_object_vars($this));
    }


    public function putCliente( int $intIdPersona,
                                string $strDni,
                                string $strNombre,
                                string $strApellido,
                                string $strTelefono,
                                string $strEmail,
                                string $strDireccion,
                                string $strCuil)
        {
        $this->intIdPersona = $intIdPersona;
        $this->strDni = $strDni;
        $this->strNombre = $strNombre;
        $this->strApellido = $strApellido;
        $this->strTelefono = $strTelefono;
        $this->strEmail = $strEmail;
        $this->strDireccion = $strDireccion;
        $this->strCuil = $strCuil;

        $sql = "SELECT idPersona FROM persona
            WHERE
            (
                (email = :email AND idPersona != :id)
                OR
                (dni = :dni AND idPersona != :id)
            )
            AND status = 1";
        
        $arrData = array(":email" => $this->strEmail,
                         ":id" => $this->intIdPersona,
                         ":dni"=> $this->strDni
        );
        $request_cliente = $this->select($sql,$arrData);

        if(!empty($request_cliente)){
        return false;
    }

    $sql = "UPDATE persona SET
                dni = :dni,
                nombre = :nomb,
                apellido = :ape,
                telefono = :tel,
                email = :email,
                direccion = :direcc,
                cuil = :cuil
            WHERE idPersona = :id";

    $arrData = [
        ":dni"    => $strDni,
        ":nomb"   => $strNombre,
        ":ape"    => $strApellido,
        ":tel"    => $strTelefono,
        ":email"  => $strEmail,
        ":direcc" => $strDireccion,
        ":cuil"   => $strCuil,
        ":id"     => $intIdPersona
    ];

    return $this->update($sql,$arrData);
}

    public function getCliente(int $idcliente){
    $sql = "SELECT * FROM persona WHERE idPersona = :id  AND status = 1";
    $arrData = [":id" => $idcliente];
    return $this->select($sql, $arrData);
}



    public function getClientes(){
        
     $sql = "SELECT * FROM persona WHERE status = 1 ORDER BY idPersona DESC";
    
     $request = $this->select_all($sql);

    return $request;
    }


    public function deleteCliente(int $intIdPersona){


        $this->intIdPersona = $intIdPersona;
/*
        $sql = "DELETE FROM persona WHERE idPersona = :id";
        $arrData = array(":id" => $this->intIdPersona );
        $request = $this->delete($sql,$arrData);
        return $request;
  */
        $sql = "UPDATE persona SET status = :estado WHERE idPersona = :id";
        $arrData = array(":estado" =>0, ":id" => $this->intIdPersona );
        $request = $this->update($sql,$arrData);
        return $request;
        
        }




}