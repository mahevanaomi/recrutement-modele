<?php
    require_once 'database.php';

    class candidatureDB{

        private $bd;
        public function __construct(){
            $this->bd= new database();
        }
        public function create($date, $statut, $etat, $offre, $candidat){
            $sql="INSERT INTO candidature set date_envoie=?, statut=?, etat=?, offre_id_offre=?, candidat_id_candidat=? ";
            $params= array($date, $statut, $etat, $offre, $candidat);
            $this->bd->request($sql, $params);
        }
        public function readall(){
            $sql="SELECT * FROM candidature ORDER BY id_candidature DESC";
            $req= $this->bd->request($sql);
            $datas=$this->bd->recover($req, false);
            return $datas;
        }

        public function readcandidature($idcandidature){
            $sql="SELECT * FROM candidature WHERE id_candidature=?";
            $params= array($idcandidature);
            $req= $this->bd->request($sql,$params);
            $datas=$this->bd->recover($req, true);
            return $datas;
        }


        public function update($date, $statut, $etat, $offre, $candidat, $idcandidature){
            $sql="UPDATE candidature SET date_envoie=?, statut=?, etat=?, offre_id_offre=?, candidat_id_candidat=? WHERE id_candidature=?";
            $params= array($date, $statut, $etat, $offre, $candidat, $idcandidature);
            $this->bd->request($sql, $params);
        }

        public function delete($idcandidature){
            $sql="DELETE FROM candidature WHERE id_candidature=?";
            $params= array($idcandidature);
            $this->bd->request($sql, $params);
        }
    }

    $test= new candidatureDB();
     $test->create("sdfg", "actif", "en cours", 1, 1);
 ?>