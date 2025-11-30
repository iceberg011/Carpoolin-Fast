<?php

include 'config.php';

class utilisateurP{
    //query = prepare but prepare with functon execute

    public function listeutilisateur() {
        $db =config::getConnexion();
        try{
            $liste =$db->query('SELECT * FROM utilisateur');
            return $liste;

        }catch(Exception $e){
            dier('Error : ' .$e->getMessage());

        }
    }
    public function supprimer($id) {
        $db =config::getConnexion();
        try{
            $liste =$db->query("DELETE from utilisateur where id_utilisateur='$id'");
            return $liste;

        }catch(Exception $e){
            die('Error : ' .$e->getMessage());

        }
    }
    public function addperson($utilisateur) {
        $db =config::getConnexion();
        try{
            $date = date('Y-m-d H:i:s');
            
            $liste = $db->prepare('INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, telephone, date_inscription, type_utilisateur) 
                                    VALUES (:n, :p, :e, :m, :t, :d, :y)'); 
            $liste->execute([
                'n' => $utilisateur->getNom(),
                'p' => $utilisateur->getPrenom(),
                'e' => $utilisateur->getemail(),
                'm' => $utilisateur->getmdp(),
                't' => $utilisateur->gettel(),
                'd' => $date,
                'y' => $utilisateur->gettype()

            ]);

        }catch(Exception $e){
            die('Error : ' .$e->getMessage());

        }
    }




    public function getuser($id) {
        $db =config::getConnexion();
        try{
           
            $req = $db->prepare("SELECT * FROM utilisateur where id_utilisateur = :id");
            $req->execute(['id' => $id]);

            return $req->fetch();

        }catch(Exception $e){
            die('Error : ' .$e->getMessage());

        }
    }

    public function modifier($id, $user)
    {
        $db = config::getConnexion();
        try {
            $liste = $db->prepare("UPDATE utilisateur SET nom = :n, prenom = :p, email = :e, telephone = :t ,mot_de_passe = :m, type_utilisateur = :y WHERE id_utilisateur = '$id'");
    
             $liste->execute([
                'n' => $user->getNom(),
                'p' => $user->getPrenom(),
                'e' => $user->getemail(),
                'm' => $user->getmdp(),
                't' => $user->gettel(),
                'y' => $user->gettype(),
            ]);

            //return $liste->fetch();

            
        } catch (Exception $e) {
            die('Error : ' . $e->getMessage());
        }
    }
    
    public function modifier_info_front($id, $data)
    {
        $db = config::getConnexion();
        try {
            $liste = $db->prepare("UPDATE utilisateur SET nom = :n, prenom = :p, email = :e, telephone = :t, type_utilisateur = :y, date_birth=:d WHERE id_utilisateur = '$id'");
    
            $liste->execute([

                'n' => $data->getNom(),
                'p' => $data->getPrenom(),
                'e' => $data->getemail(),
                'd' => $data->getbirth(),
                't' => $data->gettel(),
                'y' => $data->gettype()
            ]);
        } catch (Exception $e) {
            die('Error : ' . $e->getMessage());
        }
    }


   public function modifier_pass($id, $newPassword) {
        $db = config::getConnexion();
        try {
            $liste = $db->prepare("UPDATE utilisateur SET mot_de_passe = :m WHERE id_utilisateur = :id");
            $liste->execute([
                'm' => $newPassword,
                'id' => $id
            ]);
        } catch (Exception $e) {
            error_log('Error in modifier_pass: ' . $e->getMessage());
            die('Error: ' . $e->getMessage());
        }
    }






    public function sort() {
        $db = config::getConnexion();
        $liste = $db->prepare("Select from utilisateur order by id_utilisateur ASC");
        return $liste;
    }



    public function searchUsers($searchTerm) {
        $db = config::getConnexion();
        try {
            $searchTerm = '%' . trim($searchTerm) . '%';
            
            $sql = 'SELECT * FROM utilisateur 
                    WHERE LOWER(nom) LIKE LOWER(:term) 
                    OR LOWER(prenom) LIKE LOWER(:term) 
                    OR LOWER(telephone) LIKE LOWER(:term)
                    OR LOWER(email) LIKE LOWER(:term) 
                    OR LOWER(type_utilisateur) LIKE LOWER(:term) 
                    or LOWER(CONCAT(nom," ", prenom)) LIKE LOWER(:term)
                    
                    ';
            
            $stmt = $db->prepare($sql);
            
            $stmt->bindValue(':term', $searchTerm, PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Error in searchUsers: ' . $e->getMessage());
            return [];
        }
    }
    



    public function verifyPassword($id, $password) {
    $db = config::getConnexion();
    try {
        $req = $db->prepare("SELECT mot_de_passe FROM utilisateur WHERE id_utilisateur = :id");
        $req->execute(['id' => $id]);
        $result = $req->fetch(PDO::FETCH_ASSOC);
        
        if ($result && isset($result['mot_de_passe']) && preg_match('/^\$2y\$/', $result['mot_de_passe'])) {
            error_log("Verifying password for user ID: $id, hash length: " . strlen($result['mot_de_passe']));
            return password_verify($password, $result['mot_de_passe']);
        }
        error_log("No valid hash found for user ID: $id");
        return false;
    } catch (Exception $e) {
        error_log('Error in verifyPassword: ' . $e->getMessage());
        return false;
    }
}



    public function countUtilisateurs() {
        $sql = "SELECT COUNT(*) as total FROM utilisateur";
        $db = config::getConnexion();
        try {
            $query = $db->query($sql);
            $result = $query->fetch();
            return $result['total'];
        } catch (Exception $e) {
            die('Erreur: '.$e->getMessage());
        }
    }
    
    public function listeutilisateurAvecLimite($limit, $offset) {
        $sql = "SELECT * FROM utilisateur ORDER BY id_utilisateur DESC LIMIT :limit OFFSET :offset";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $query->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $query->execute();
            return $query->fetchAll();
        } catch (Exception $e) {
            die('Erreur: '.$e->getMessage());
        }
    }
    

    
}
