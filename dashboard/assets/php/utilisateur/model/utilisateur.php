<?php
class utilisateur
{ 
    private string $nom;
    private string $prenom;
    private string $email;
    private int $tel;
    private string $type;
    private string $date;
    private string $birth="";
    private string $mdp;

    function __construct(string $nom,string $prenom,string $email,string $mdp,int $tel, string $date,string $type,string $birth)
    {
        $this->nom = $nom;  
        $this->prenom = $prenom;
        $this->email = $email;
        $this->mdp = $mdp;
        $this->tel = $tel;
        $this->date = $date;
        $this->birth = $birth;
        $this->type = $type;
        
    }

    
    public function gettype()
    {
        return $this->type;
    }
    public function settype(string $type)
    {
        $this->type = $type;
    }



    public function setNom(string $nom)
    {
        $this->nom = $nom;
    }
    public function getNom()
    {
        return $this->nom;
    }

    public function setbirth(string $birth)
    {
        $this->birth = $birth;
    }
    public function getbirth()
    {
        return $this->birth;
    }


    public function getPrenom()
    {
        return $this->prenom;
    }

    public function setPrenom(string $Prenom)
    {
        $this->prenom = $prenom;
    }




    public function gettel()
    {
        return $this->tel;
    }
    public function settel(int $tel)
    {
        $this->tel = $tel;
    }





    public function getemail()
    {
        return $this->email;
    }
    public function setemail(string $email)
    {
        $this->email = $email;
    }






    public function getdate()
    {
        return $this->date;
    }
    public function setdate(string $date)
    {
        $this->date = $date;
    }







    public function getmdp()
    {
        return $this->mdp;
    }
    public function setmdp(string $mdp)
    {
        $this->mdp = $mdp;
    }




    public function saisir(string $nom,string $prenom,string $email,string $mdp,int $tel, string $date,string $type,string $birth)
    {
        $this->nom = $nom;  
        $this->prenom = $prenom;
        $this->age = $email;
        $this->type = $type;
        $this->birth = $birth;
        $this->date = $date;
        $this->mdp = $mdp;
        $this->tel = $tel;
    }

    
}