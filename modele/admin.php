<?php
    require_once 'database.php';

    class administrateurDB{

        private $bd;
        public function __construct(){
            $this->bd= new database();
        }
        public function create($nom, $prenom, $annee, $sexe, $photo, $telephone, $email){
            $sql="INSERT INTO administrateur set nom=?, prenom=?, anee_naissance=?, sexe=?, photo=?, telephone=?, email=?";
            $params= array($nom, $prenom, $annee, $sexe, $photo, $telephone, $email);
            $this->bd->request($sql, $params);
        }
        public function readall(){
            $sql="SELECT * FROM administrateur ORDER BY id_administrateur DESC";
            $req= $this->bd->request($sql);
            $datas=$this->bd->recover($req, false);
            return $datas;
        }

        public function readadministrateur($idadministrateur){
            $sql="SELECT * FROM administrateur WHERE id_administrateur=?";
            $params= array($idadministrateur);
            $req= $this->bd->request($sql,$params);
            $datas=$this->bd->recover($req, true);
            return $datas;
        }


        public function update($nom, $prenom, $annee, $sexe, $photo, $telephone, $email, $idadministrateur){
            $sql="UPDATE administrateur SET nom=?, prenom=?, anee_naissance=?, sexe=?, photo=?, telephone=?, email=? WHERE id_administrateur=?";
            $params= array($nom, $prenom, $annee, $sexe, $photo, $telephone, $email, $idadministrateur);
            $this->bd->request($sql, $params);
        }

        public function delete($idadministrateur){
            $sql="DELETE FROM administrateur WHERE id_administrateur=?";
            $params= array($idadministrateur);
            $this->bd->request($sql, $params);
        }
    }

//     $test= new administrateurDB();
//      $test->create("Kira","Steve", "2001", "Masculin", " ", "658895572", "steve.boussa@outlook.com");
//  ?>