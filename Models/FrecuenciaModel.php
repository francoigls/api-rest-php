<?php

class FrecuenciaModel extends Mysql
{
    private $intIdFrecuencia;
    private $strFrecuencia;
    private $strFecha;
    private $intStatus;

    public function __construct()
    {
        parent::__construct();
    }

    public function setFrecuencia(string $frecuencia)
    {
        $this->strFrecuencia = $frecuencia;

        $sql = "SELECT * FROM frecuencia WHERE frecuencia = :frecuencia AND status =1";
        $arrData = array(":frecuencia" => $this->strFrecuencia);
        $request = $this->select($sql,$arrData);

        if(empty($request)){
            $sql_insert = "INSERT INTO frecuencia(frecuencia, status) VALUES(:frecuencia, 1)";
            $arrData = array(":frecuencia" =>$this->strFrecuencia);
            $request_insert = $this->insert($sql_insert,$arrData);
             return $request_insert;
        }else{
            return false;
        }


    }

    public function getFrecuencia(int $intIdFrecuencia){

    $this->intIdFrecuencia = $intIdFrecuencia;

    $sql = "SELECT idFrecuencia, frecuencia 
            FROM frecuencia 
            WHERE idFrecuencia = :idFrecuencia 
            AND status = 1";

    $arrData = array(
        ":idFrecuencia" => $this->intIdFrecuencia
    );

    $request = $this->select($sql,$arrData);
    return $request;
}

public function getFrecuencias(){
    $sql = "SELECT idFrecuencia, frecuencia 
            FROM frecuencia 
            WHERE status = 1 ORDER BY idFrecuencia DESC";


    $request = $this->select_all($sql);
    return $request;
}

public function putFrecuencia(int $intIdFrecuencia, string $frecuencia){
        $this->intIdFrecuencia = $intIdFrecuencia;
        $this->strFrecuencia = $frecuencia;

        $sql = "SELECT * FROM frecuencia WHERE
                (frecuencia = :fr AND idFrecuencia != :idfr) AND status = 1";
        
    $arrData = array(
        ":idFrecuencia" => $this->intIdFrecuencia,
        ":idfr" => $this->strFrecuencia
        );

        $request = $this->select($sql,$arrData);

        if(empty($request)){

        $sql = "UPDATE frecuencia SET frecuencia = :fr WHERE idFrecuencia = :idfr";
        $arrData = array(
        ":idFrecuencia" => $this->intIdFrecuencia,
        ":idfr" => $this->strFrecuencia
        );
        $request_update = $this->update($sql,$arrData);
        return $request_update;

        }else{
            return false;
        }
}


    public function deleteFrecuencia(int $intIdFrecuencia){

    $this->intIdFrecuencia = $intIdFrecuencia;

    $sql = "UPDATE frecuencia 
            SET status = :estado 
            WHERE idFrecuencia = :id AND status != 0";

    $arrData = array(
        ":estado" => 0,
        ":id" => $this->intIdFrecuencia
    );

    $request = $this->update($sql,$arrData);
    return $request;
}

}
