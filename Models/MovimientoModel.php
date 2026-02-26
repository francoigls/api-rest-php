<?php


class MovimientoModel extends Mysql
{
    private $intIdTipoMovimiento;
    private $strMovimiento;
    private $intTipoMovimiento;
    private $strDescTipoMovimiento;
    private $intCuentaID;
    private $intIdMovimiento;
    private $intMonto;
    private $descripcion;


    public function __construct(){
        parent::__construct();
    }

    public function setTipoMovimiento(string $movimiento, int $tipomovimiento, string $descripcion){

        $this->strMovimiento = $movimiento;
        $this->intTipoMovimiento = $tipomovimiento;
        $this->strDescTipoMovimiento = $descripcion;

        $sql = "SELECT * FROM tipo_movimiento 
                WHERE movimiento = :mov 
                AND status = 1";

        $arrData = array(":mov" => $this->strMovimiento);
        $request = $this->select($sql,$arrData);

        if(empty($request)){

            $sql_insert = "INSERT INTO tipo_movimiento(movimiento,tipoMovimiento,descripcion,status)
               VALUES (:mov,:tipo_mov,:desc,1)";

            $arrData = array(
                ":mov" => $this->strMovimiento,
                ":tipo_mov" => $this->intTipoMovimiento,
                ":desc" => $this->strDescTipoMovimiento
            );

            $request_insert = $this->insert($sql_insert,$arrData);
            return $request_insert;

        }else{
            return false;
        }
    }

    public function getTiposMoviemiento(){


        $sql = "SELECT * FROM tipo_movimiento WHERE status !=0 ORDER BY idTipoMovimiento DESC";

        $request = $this->select_all($sql);
        return $request;
    }




    public function setMovimiento(
    int $intCuentaId, 
    int $intTipoMovimientoId, 
    int $intMovimiento, 
    float $dblMonto, 
    string $strDescripcion
){

    $this->intCuentaID = $intCuentaId;
    $this->intIdMovimiento = $intTipoMovimientoId;
    $this->intTipoMovimiento = $intMovimiento;
    $this->intMonto = $dblMonto;
    $this->descripcion = $strDescripcion;

    $sql = "INSERT INTO movimiento(cuentaid,tipomovimientoid,movimiento,monto,descripcion)
            VALUES(:idcuenta,:tipomovimiento,:movimiento,:monto,:descripcion)";

    $arrData = array(
        ":idcuenta" => $this->intCuentaID,
        ":tipomovimiento" => $this->intIdMovimiento,
        ":movimiento" => $this->intTipoMovimiento,
        ":monto" => $this->intMonto,
        ":descripcion" => $this->descripcion
    );

    return $this->insert($sql,$arrData);
}

public function getMovimiento(int $idmovimiento)
{
    $this->intIdMovimiento = $idmovimiento;

    $sql = "SELECT 
                m.idMovimiento, 
                m.cuentaId, 
                m.movimiento, 
                m.monto, 
                m.descripcion,
                DATE_FORMAT(m.datecreated, '%d-%m-%Y') as fecha,
                tm.idTipoMovimiento, 
                tm.movimiento as nombreMovimiento
            FROM movimiento m
            INNER JOIN tipo_movimiento tm
                ON m.tipoMovimientoId = tm.idTipoMovimiento
            WHERE m.idMovimiento = :idmovimiento
            AND (m.status IS NULL OR m.status != 0)";

    $arrData = array(
        ":idmovimiento" => $this->intIdMovimiento
    );

    return $this->select($sql,$arrData);
}

public function getMovimientos(){


    $sql = "SELECT 
                m.idMovimiento, 
                m.cuentaId, 
                m.monto, 
                DATE_FORMAT(m.datecreated, '%d-%m-%Y') as fecha,
                tm.movimiento as nombreMovimiento
            FROM movimiento m
            INNER JOIN tipo_movimiento tm
                ON m.tipoMovimientoId = tm.idTipoMovimiento
             WHERE m.status != 0
            AND m.status != 0 ORDER BY m.idmovimiento DESC";



    return $this->select_all($sql);
}
    }