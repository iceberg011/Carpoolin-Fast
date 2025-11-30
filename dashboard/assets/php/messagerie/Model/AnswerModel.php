<?php
require_once(__DIR__ . '/../config.php');

class AnswerModel
{
    private ?int $id_reponse;
    private ?string $reponse_text;
    private ?int $id_utilisateur;
    private ?int $id_question;
    private ?DateTime $created_at;

    public function __construct(?int $id_reponse = null, ?string $reponse_text = null, ?int $id_utilisateur = null, ?int $id_question = null, ?DateTime $created_at = null)
    {
        $this->id_reponse = $id_reponse;
        $this->reponse_text = $reponse_text;
        $this->id_utilisateur = $id_utilisateur;
        $this->id_question = $id_question;
        $this->created_at = $created_at ?? new DateTime();
    }

    // Getters and Setters
    public function getIdReponse(): ?int { return $this->id_reponse; }
    public function setIdReponse(?int $id_reponse): void { $this->id_reponse = $id_reponse; }

    public function getReplyText(): ?string { return $this->reponse_text; }
    public function setReplyText(?string $reponse_text): void { $this->reponse_text = $reponse_text; }

    public function getUserId(): ?int { return $this->id_utilisateur; }
    public function setUserId(?int $id_utilisateur): void { $this->id_utilisateur = $id_utilisateur; }

    public function getQuestionId(): ?int { return $this->id_question; }
    public function setQuestionId(?int $id_question): void { $this->id_question = $id_question; }

    public function getCreatedAt(): ?DateTime { return $this->created_at; }
    public function setCreatedAt(?DateTime $created_at): void { $this->created_at = $created_at; }
}
?>