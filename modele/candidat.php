<?php
    require_once 'database.php';

    class candidatDB{

        private $bd;
        public function __construct(){
            $this->bd= new database();
        }
        public function create($nom, $prenom, $annee, $sexe, $formation, $portfolio,$diplome, $telephone, $email, $localisation, $cni, $photo){
            $sql="INSERT INTO candidat set nom=?, prenom=?, annee_naissance=?, sexe=?, formation=?, portfolio=?, dernier_diplome=?, telephone=?, email=?, localisation=?, CNI=?, photo=?";
            $params= array($nom, $prenom, $annee, $sexe, $formation, $portfolio,$diplome, $telephone, $email, $localisation, $cni, $photo);
            $this->bd->request($sql, $params);
        }
        public function readall(){
            $sql="SELECT * FROM candidat ORDER BY id_candidat DESC";
            $req= $this->bd->request($sql);
            $datas=$this->bd->recover($req, false);
            return $datas;
        }

        public function readcandidat($idcandidat){
            $sql="SELECT * FROM candidat WHERE id_candidat=?";
            $params= array($idcandidat);
            $req= $this->bd->request($sql,$params);
            $datas=$this->bd->recover($req, true);
            return $datas;
        }


        public function update($nom, $prenom, $annee, $sexe, $formation, $portfolio,$diplome, $telephone, $email, $localisation, $cni, $photo, $idcandidat){
            $sql="UPDATE candidat SET nom=?, prenom=?, annee_naissance=?, sexe=?, formation=?, portfolio=?, dernier_diplome=?, telephone=?, email=?, localisation=?, CNI=?, photo=? WHERE id_candidat=?";
            $params= array($nom, $prenom, $annee, $sexe, $formation, $portfolio,$diplome, $telephone, $email, $localisation, $cni, $photo, $idcandidat);
            $this->bd->request($sql, $params);
        }

        public function delete($idcandidat){
            $sql="DELETE FROM candidat WHERE id_candidat=?";
            $params= array($idcandidat);
            $this->bd->request($sql, $params);
        }
    }

//     $test= new candidatDB();
//     $test->create("metewoue","maheva", "2007", "feminin", " ", "genie logiciel", " ", "baccalaureat", "69834810", "maheva@237", "bafoussam", " ", " ");
//   ?>