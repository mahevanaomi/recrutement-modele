<?php
    require_once 'database.php';

    class offreDB{

        private $bd;
        public function __construct(){
            $this->bd= new database();
        }
        public function create($description, $date, $delai, $cible, $entrepise){
            $sql="INSERT INTO offre set description=?, date_publication=?, delai=?, cible=?, entreprise_identreprise=?";
            $params= array($description, $date, $delai, $cible, $entrepise);
            $this->bd->request($sql, $params);
        }
        public function readall(){
            $sql="SELECT * FROM offre ORDER BY id_offre DESC";
            $req= $this->bd->request($sql);
            $datas=$this->bd->recover($req, false);
            return $datas;
        }

        public function readoffre($idoffre){
            $sql="SELECT * FROM offre WHERE id_offre=?";
            $params= array($idoffre);
            $req= $this->bd->request($sql,$params);
            $datas=$this->bd->recover($req, true);
            return $datas;
        }


        public function update($description, $date, $delai, $cible, $entrepise, $idoffre){
            $sql="UPDATE offre SET description=?, date_publication=?, delai=?, cible=?, entreprise_identreprise=? WHERE id_offre=?";
            $params= array($description, $date, $delai, $cible, $entrepise, $idoffre);
            $this->bd->request($sql, $params);
        }

        public function delete($idoffre){
            $sql="DELETE FROM offre WHERE id_offre=?";
            $params= array($idoffre);
            $this->bd->request($sql, $params);
        }
    }

    $test= new offreDB();
     $test->create("secretaire de bureau", "23/02/2025", "30jours", "informaticien", 1);
 ?>