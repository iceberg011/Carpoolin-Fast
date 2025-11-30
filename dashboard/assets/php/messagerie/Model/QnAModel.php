<?php
require_once '/../config.php';

class QnAModel
{
    private ?int $id_question;
    private ?string $question_text;
    private ?string $description;
    private ?int $id_utilisateur;
    private ?array $replies;
    private ?DateTime $created_at;

    public function __construct(?int $id_question = null, ?string $question_text = null, ?string $description = null, 
                              ?int $id_utilisateur = null, ?array $replies = [], ?DateTime $created_at = null)
    {
        $this->id_question = $id_question;
        $this->question_text = $question_text;
        $this->description = $description;
        $this->id_utilisateur = $id_utilisateur;
        $this->replies = $replies;
        $this->created_at = $created_at ?? new DateTime();
    }

    // Getters & Setters (only renamed properties)
    public function getId(): ?int { return $this->id_question; }
    public function setId(?int $id_question): void { $this->id_question = $id_question; }

    public function getQuestionText(): ?string { return $this->question_text; }
    public function setQuestionText(?string $question_text): void { $this->question_text = $question_text; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): void { $this->description = $description; }

    public function getUserId(): ?int { return $this->id_utilisateur; }
    public function setUserId(?int $id_utilisateur): void { $this->id_utilisateur = $id_utilisateur; }

    public function getReplies(): ?array { return $this->replies; }
    public function setReplies(?array $replies): void { $this->replies = $replies; }

    public function getCreatedAt(): ?DateTime { return $this->created_at; }
    public function setCreatedAt(?DateTime $created_at): void { $this->created_at = $created_at; }

    // Methods below keep EXACTLY the same logic, only corrected parameter names:

    public function getAllQuestions(): array
    {
        $sql = "SELECT * FROM question ORDER BY created_at DESC";
        $db = config::getConnexion();
        try {
            $query = $db->query($sql);
            $questions = $query->fetchAll(PDO::FETCH_ASSOC);

            foreach ($questions as &$question) {
                $question['replies'] = $this->getRepliesByQuestionId($question['id_question']);
            }

            return $questions;
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    public function getRepliesByQuestionId(int $id_question): array
    {
        $sql = "SELECT * FROM reponse_question WHERE id_question = :id_question";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_question', $id_question, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    public function addReply(int $id_question, int $id_utilisateur, string $reponse_text): void
    {
        $sql = "INSERT INTO reponse_question (id_question, id_utilisateur, reponse_text, created_at) 
                VALUES (:id_question, :id_utilisateur, :reponse_text, NOW())";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_question', $id_question, PDO::PARAM_INT);
            $stmt->bindValue(':id_utilisateur', $id_utilisateur, PDO::PARAM_INT);
            $stmt->bindValue(':reponse_text', $reponse_text, PDO::PARAM_STR);
            $stmt->execute();
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    public function addQuestion(int $id_utilisateur, string $question_text, string $description): void
    {
        $sql = "INSERT INTO question (id_utilisateur, question_text, description, created_at) 
                VALUES (:id_utilisateur, :question_text, :description, NOW())";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_utilisateur', $id_utilisateur, PDO::PARAM_INT);
            $stmt->bindValue(':question_text', $question_text, PDO::PARAM_STR);
            $stmt->bindValue(':description', $description, PDO::PARAM_STR);
            $stmt->execute();
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    // LIKE METHODS KEPT AS IS (though your DB lacks these columns)
    /*public function incrementQuestionLikes(int $id_question): void
    {
        $sql = "UPDATE question SET likes = likes + 1 WHERE id_question = :id_question";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_question', $id_question, PDO::PARAM_INT);
            $stmt->execute();
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    public function incrementReplyLikes(int $id_reponse): void
    {
        $sql = "UPDATE reponse_question SET likes = likes + 1 WHERE id_reponse = :id_reponse";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_reponse', $id_reponse, PDO::PARAM_INT);
            $stmt->execute();
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }*/

    public function deleteQuestion(int $id_question): void
    {
        $sql = "DELETE FROM question WHERE id_question = :id_question";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_question', $id_question, PDO::PARAM_INT);
            $stmt->execute();
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    public function deleteReply(int $id_reponse): void
    {
        $sql = "DELETE FROM reponse_question WHERE id_reponse = :id_reponse";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_reponse', $id_reponse, PDO::PARAM_INT);
            $stmt->execute();
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }
}
?>


// ... other properties and methods ...

    // Add a reply to a question
    public function addReply(int $questionId, int $userId, string $replyText): void
    {
        $sql = "INSERT INTO replies (question_id, user_id, reply_text, created_at) VALUES (:question_id, :user_id, :reply_text, NOW())";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':question_id', $questionId, PDO::PARAM_INT);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindValue(':reply_text', $replyText, PDO::PARAM_STR);
            $stmt->execute();
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }

    // Increment likes for a question
    public function incrementQuestionLikes(int $questionId): void
    {
        $sql = "UPDATE questions SET likes = likes + 1 WHERE id = :id";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $questionId, PDO::PARAM_INT);
            $stmt->execute();
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }

    // Increment likes for a reply
    public function incrementReplyLikes(int $replyId): void
    {
        $sql = "UPDATE replies SET likes = likes + 1 WHERE id = :id";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $replyId, PDO::PARAM_INT);
            $stmt->execute();
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }

