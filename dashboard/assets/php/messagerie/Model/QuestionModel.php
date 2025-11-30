<?php
require_once(__DIR__ . '/../config.php');

class QuestionModel
{
    private ?int $id_question;
    private ?string $question_text;
    private ?string $description;
    private ?int $id_utilisateur;
    private ?DateTime $created_at;

    private $attachments = [];

    public function __construct(?int $id_question = null, ?string $question_text = null, ?string $description = null, ?int $id_utilisateur = null, ?DateTime $created_at = null)
    {
        $this->id_question = $id_question;
        $this->question_text = $question_text;
        $this->description = $description;
        $this->id_utilisateur = $id_utilisateur;
        $this->created_at = $created_at ?? new DateTime();
    }

    // Getters and Setters
    public function getId(): ?int { return $this->id_question; }
    public function setId(?int $id_question): void { $this->id_question = $id_question; }

    public function getQuestionText(): ?string { return $this->question_text; }
    public function setQuestionText(?string $question_text): void { $this->question_text = $question_text; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): void { $this->description = $description; }

    public function getUserId(): ?int { return $this->id_utilisateur; }
    public function setUserId(?int $id_utilisateur): void { $this->id_utilisateur = $id_utilisateur; }

    public function getCreatedAt(): ?DateTime { return $this->created_at; }
    public function setCreatedAt(?DateTime $created_at): void { $this->created_at = $created_at; }

    public function addAttachment($fileName, $filePath, $fileType, $fileSize) {
        $this->attachments[] = [
            'file_name' => $fileName,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'file_size' => $fileSize
        ];
    }
    
    public function getAttachments() {
        return $this->attachments;
    }
}
?>