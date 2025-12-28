<?php
    require_once 'database.php';

    class entrepriseDB{

        private $bd;
        public function __construct(){
            $this->bd= new database();
        }
        public function create($secteur, $nom, $telephone, $email, $localisation, $logo, $siteweb, $type, $dirigeant, $description, $administrateur){
            $sql="INSERT INTO entreprise set secteur=?, nom=?, telephone=?, email=?, localisation=?, logo=?, siteweb=?, type=?, nomdirigeant=?, description=?, administrateur_id_administrateur=?";
            $params= array($secteur, $nom, $telephone, $email, $localisation, $logo, $siteweb, $type, $dirigeant, $description, $administrateur);
            $this->bd->request($sql, $params);
        }
        public function readall(){
            $sql="SELECT * FROM entreprise ORDER BY id_entreprise DESC";
            $req= $this->bd->request($sql);
            $datas=$this->bd->recover($req, false);
            return $datas;
        }

        public function readentreprise($identreprise){
            $sql="SELECT * FROM entreprise WHERE id_entreprise=?";
            $params= array($identreprise);
            $req= $this->bd->request($sql,$params);
            $datas=$this->bd->recover($req, true);
            return $datas;
        }


        public function update($secteur, $nom, $telephone, $email, $localisation, $logo, $siteweb, $type, $dirigeant, $description, $administrateur, $entreprise){
            $sql="UPDATE entreprise SET  secteur=?, nom=?, telephone=?, email=?, localisation=?, logo=?, siteweb=?, type=?, nomdirigeant=?, description=?, administrateur_id_administrateur=? WHERE id_entreprise=?";
            $params= array($secteur, $nom, $telephone, $email, $localisation, $logo, $siteweb, $type, $dirigeant, $description, $administrateur, $entreprise);
            $this->bd->request($sql, $params);
        }

        public function delete($identreprise){
            $sql="DELETE FROM entreprise WHERE id_entreprise=?";
            $params= array($identreprise);
            $this->bd->request($sql, $params);
        }
    }

//     $test= new entrepriseDB();
//      $test->create("informatique", "nmc", "698344810", "nmc@gmail.com", "bafoussam", " ", " ", "dfg", "grace","offre les services informatiques", 1);
//  ?>