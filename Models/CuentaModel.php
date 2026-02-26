<?php

class CuentaModel extends Mysql
{
    private $intIdCuenta;
    private $intIdPersona;
    private $intIdProducto;
    private $intIdFrecuencia;
    private $intMonto;
    private $intCuotas;
    private $intMontoCuotas;
    private $intCargo;
    private $intSaldo;

    public function __construct()
    {
        parent::__construct();
    }


    public function setCuenta(
        int $idpersona,
        int $idproducto,
        int $idfrecuencia,
        float $monto,
        int $cuotas,
        float $montocuotas,
        float $cargo,
        float $saldo
    ) {

        $sql = "INSERT INTO cuenta(
                    personaid,
                    productoid,
                    frecuenciaid,
                    monto,
                    cuotas,
                    montoCuota,
                    cargo,
                    saldo
                )
                VALUES(
                    :idpersona,
                    :idproducto,
                    :idfrecuencia,
                    :monto,
                    :cuotas,
                    :montocuota,
                    :cargo,
                    :saldo
                )";

        $arrData = [
            ":idpersona"    => $idpersona,
            ":idproducto"   => $idproducto,
            ":idfrecuencia" => $idfrecuencia,
            ":monto"        => $monto,
            ":cuotas"       => $cuotas,
            ":montocuota"   => $montocuotas,
            ":cargo"        => $cargo,
            ":saldo"        => $saldo
        ];

        return $this->insert($sql, $arrData);
    }


    public function getCuenta(int $idcuenta)
    {
        $this->intIdCuenta = $idcuenta;

        $sql = "SELECT 
                    c.idcuenta,
                    c.frecuenciaid,
                    f.frecuencia,
                    c.monto,
                    c.cuotas,
                    c.montoCuota,
                    c.cargo,
                    c.saldo,
                    DATE_FORMAT(c.datecreated, '%d-%m-%Y') as fechaRegistro,
                    c.personaid,
                    pe.nombre,
                    pe.apellido,
                    pe.telefono,
                    pe.email,
                    pe.direccion,
                    pe.cuil,
                    c.productoid,
                    p.codigo as cod_producto,
                    p.nombre as producto
                FROM cuenta c
                INNER JOIN frecuencia f
                    ON c.frecuenciaid = f.idfrecuencia
                INNER JOIN persona pe
                    ON c.personaid = pe.idpersona
                INNER JOIN producto p
                    ON c.productoid = p.idproducto
                WHERE c.idcuenta = :idcuenta";

        $arrData = [":idcuenta" => $this->intIdCuenta];

        return $this->select($sql, $arrData);
    }


    public function setMovimiento(
        int $idcuenta,
        int $idtipomovimiento,
        float $monto,
        string $descripcion
    ) {

        $sql = "INSERT INTO movimiento(
                    cuentaid,
                    tipomovimientoid,
                    monto,
                    descripcion,
                    status
                )
                VALUES(
                    :cuentaid,
                    :tipomovimientoid,
                    :monto,
                    :descripcion,
                    1
                )";

        $arrData = [
            ":cuentaid"         => $idcuenta,
            ":tipomovimientoid" => $idtipomovimiento,
            ":monto"            => $monto,
            ":descripcion"      => $descripcion
        ];

        return $this->insert($sql, $arrData);
    }


    public function getMovimientos(int $idcuenta)
{
    $id = (int)$idcuenta;

    if ($id <= 0) {
        return [];
    }

    $sql = "SELECT 
                m.idmovimiento,
                m.monto,
                m.descripcion,
                DATE_FORMAT(m.datecreated, '%d-%m-%Y') as fecha,
                tm.idtipomovimiento,
                tm.movimiento,
                tm.tipoMovimiento
            FROM movimiento m
            INNER JOIN tipo_movimiento tm
                ON m.tipomovimientoid = tm.idtipomovimiento
            WHERE m.cuentaid = ".$id."
            AND m.status != 0
            ORDER BY m.datecreated DESC";

    return $this->select_all($sql);
}




public function getCuentas()
{
    $sql = "SELECT 
                c.idCuenta,
                DATE_FORMAT(c.datecreated, '%d-%m-%Y') AS fechaRegistro,
                CONCAT(p.nombre, ' ', p.apellido) AS cliente,
                pr.nombre AS producto,
                f.frecuencia,
                c.monto,
                c.cuotas,
                c.montoCuota,
                c.cargo,
                c.saldo
            FROM cuenta c
            INNER JOIN persona p 
                ON c.personaid = p.idPersona
            INNER JOIN producto pr 
                ON c.productoid = pr.idProducto
            INNER JOIN frecuencia f 
                ON c.frecuenciaid = f.idFrecuencia
            WHERE c.status != 0 
            ORDER BY c.idCuenta DESC";

    $request = $this->select_all($sql);
    return $request;
}
}
