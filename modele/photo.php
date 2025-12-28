<?php
    require_once 'database.php';

    class photoDB{

        private $bd;
        public function __construct(){
            $this->bd= new database();
        }
        public function create($date, $image, $entreprise){
            $sql="INSERT INTO photo set datepublication=?, image=?, entreprise_identreprise=?";
            $params= array($date, $image, $entreprise);
            $this->bd->request($sql, $params);
        }
        public function readall(){
            $sql="SELECT * FROM photo ORDER BY id_photo DESC";
            $req= $this->bd->request($sql);
            $datas=$this->bd->recover($req, false);
            return $datas;
        }

        public function readphoto($idphoto){
            $sql="SELECT * FROM photo WHERE id_photo=?";
            $params= array($idphoto);
            $req= $this->bd->request($sql,$params);
            $datas=$this->bd->recover($req, true);
            return $datas;
        }


        public function update($date, $image, $entreprise, $idphoto){
            $sql="UPDATE photo SET datepublication=?, image=?, entreprise_identreprise=? WHERE id_photo=?";
            $params= array($date, $image, $entreprise, $idphoto);
            $this->bd->request($sql, $params);
        }

        public function delete($idphoto){
            $sql="DELETE FROM photo WHERE id_photo=?";
            $params= array($idphoto);
            $this->bd->request($sql, $params);
        }
    }

    $test= new photoDB();
     $test->create(" 2022-12-01", " ", 1);
 ?>