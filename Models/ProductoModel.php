<?php

    class ProductoModel extends Mysql
{
    private $intIdProducto;
    private $strCodigo;
    private $strNombre;
    private $strDescripcion;
    private $strPrecio;
    private $intStatus;

    public function __construct(){
        parent::__construct();
    }

    
    public function setProducto(string $codigo, string $nombre, string $descripcion, string $precio)
    {
        $this->strCodigo = $codigo;
        $this->strNombre = $nombre;
        $this->strDescripcion = $descripcion;
        $this->strPrecio = $precio;

        $sql = "SELECT * FROM producto WHERE codigo = :cod AND status = 1";
        $arrData = [":cod" => $this->strCodigo];
        $producto = $this->select($sql,$arrData);

        if(empty($producto))
        {
            $query_insert = "INSERT INTO producto(codigo,nombre,descripcion,precio,status) 
                             VALUES (:cod,:nom,:desc,:precio,1)";

            $arrData = [
                ":cod" => $this->strCodigo,
                ":nom" => $this->strNombre,
                ":desc" => $this->strDescripcion,
                ":precio" => $this->strPrecio
            ];

            return $this->insert($query_insert,$arrData);
        }

        return false;
    }

    
    public function getProducto(int $idproducto)
    {
        $sql ="SELECT * FROM producto WHERE idProducto = :id AND status !=0";
        $arrData = [":id" => $idproducto];
        return $this->select($sql,$arrData);
    }

    public function getProductos(){

        $sql = "SELECT * FROM producto WHERE status !=0 ORDER BY idProducto DESC ";
        $request = $this->select_all($sql);
        return $request;

    }
    
    public function putProducto(
        int $idproducto,
        string $codigo,
        string $nombre,
        string $descripcion,
        string $precio
    )
    {
        
        $sql = "SELECT * FROM producto 
                WHERE codigo = :cod 
                AND idProducto != :id 
                AND status = 1";

        $arrData = [
            ":cod" => $codigo,
            ":id" => $idproducto
        ];

        $request = $this->select($sql,$arrData);

        if(!empty($request)){
            return false; 
        }

        
        $sqlUpdate = "UPDATE producto 
                      SET codigo = :cod,
                          nombre = :nom,
                          descripcion = :desc,
                          precio = :precio
                      WHERE idProducto = :id";

        $arrUpdate = [
            ":cod" => $codigo,
            ":nom" => $nombre,
            ":desc" => $descripcion,
            ":precio" => $precio,
            ":id" => $idproducto
        ];
        
        $request_update = $this->update($sqlUpdate,$arrUpdate);
        return $request_update;
    }

    public function deleteProducto(int $idproducto){

                $this->intIdProducto = $idproducto;

                $sql = "UPDATE producto SET status = :estado WHERE idproducto = :id ";
                $arrData = array("estado" => 0, "id" => $this->intIdProducto);

                $request_update = $this->update($sql, $arrData);
                return $request_update;
    }

    }

