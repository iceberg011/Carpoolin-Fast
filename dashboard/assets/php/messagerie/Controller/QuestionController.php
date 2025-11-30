<?php
require_once(__DIR__ . '/../config.php');

require_once(__DIR__ . '/../Model/QuestionModel.php');
require_once(__DIR__ . '/../../../../../badword_filter.php');


class QuestionController
{
    private $lastError = '';

    public function listQuestions(): array
    {
        $sql = "SELECT * FROM question ORDER BY created_at DESC";
        $db = config::getConnexion();
        try {
            $list = $db->query($sql);
            return $list->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Error fetching questions: ' . $e->getMessage());
            return [];
        }
    }

    public function showQuestions()
    {
        $questions = $this->listQuestions();
        require_once __DIR__ . '/../../questions.php';
    }

    public function deleteQuestion(int $id): bool
    {
        $sql = "DELETE FROM question WHERE id_question = :id_question";
        $db = config::getConnexion();
        try {
            $req = $db->prepare($sql);
            $req->bindValue(':id_question', $id, PDO::PARAM_INT);
            return $req->execute();
        } catch (PDOException $e) {
            error_log('Error deleting question: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteQuestionWithReplies(int $id): bool
    {
        $db = config::getConnexion();
        try {
            $db->beginTransaction();
            
            $answerController = new AnswerController();
            if (!$answerController->deleteRepliesByQuestionId($id)) {
                throw new Exception("Failed to delete replies");
            }
            
            $stmt = $db->prepare("DELETE FROM question WHERE id_question = :id");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            if ($stmt->rowCount() === 0) {
                throw new Exception("No question found with ID: $id");
            }
            
            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            $this->lastError = $e->getMessage();
            error_log('Delete failed: ' . $e->getMessage());
            return false;
        }
    }

    public function addQuestion(QuestionModel $question): int|bool {
        $filteredQuestion = BadWordFilter::filterBadWords($question->getQuestionText());
        $filteredDescription = BadWordFilter::filterBadWords($question->getDescription());

        $sql = "INSERT INTO question (id_utilisateur, question_text, description, created_at) 
                VALUES (:id_utilisateur, :question_text, :description, NOW())";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'id_utilisateur' => $question->getUserId(),
                'question_text' => $filteredQuestion,
                'description' => $filteredDescription
            ]);
            
            $questionId = $db->lastInsertId();
            $this->saveAttachments($questionId, $question->getAttachments());
            
            return $questionId;
        } catch (PDOException $e) {
            error_log('Error adding question: ' . $e->getMessage());
            return false;
        }
    }

    public function updateQuestion(QuestionModel $question, int $id): bool
    {
        // Temporarily bypass BadWordFilter for debugging
        $filteredQuestion = $question->getQuestionText();
        $filteredDescription = $question->getDescription();
    
        $db = config::getConnexion();
        if (!$db) {
            error_log("Failed to get database connection.");
            return false;
        }
    
        $sql = "UPDATE question SET 
                    id_utilisateur = :id_utilisateur,
                    question_text = :question_text,
                    description = :description,
                    created_at = NOW()
                WHERE id_question = :id_question";
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'id_question' => $id,
                'id_utilisateur' => $question->getUserId(),
                'question_text' => $filteredQuestion,
                'description' => $filteredDescription
            ]);
            $rowsAffected = $query->rowCount();
            if ($rowsAffected === 0) {
                error_log("No rows updated for id_question: $id. Check if the ID exists in the question table.");
                return false;
            }
            error_log("Updated $rowsAffected row(s) for id_question: $id");
            return true;
        } catch (PDOException $e) {
            error_log('Error updating question: ' . $e->getMessage());
            return false;
        }
    }

    public function showQuestion(int $id): ?array
    {
        $sql = "SELECT * FROM question WHERE id_question = :id_question";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->bindValue(':id_question', $id, PDO::PARAM_INT);
            $query->execute();
            $question = $query->fetch(PDO::FETCH_ASSOC);
            return $question ?: null;
        } catch (PDOException $e) {
            error_log('Error fetching question: ' . $e->getMessage());
            return null;
        }
    }

    public function getAllQuestionsWithReplies(): array
    {
        $sql = "SELECT q.*, COUNT(r.id_reponse) AS replies_count
                FROM question q
                LEFT JOIN reponse_question r ON q.id_question = r.id_question
                GROUP BY q.id_question
                ORDER BY q.created_at DESC";
    
        $db = config::getConnexion();
        try {
            $query = $db->query($sql);
            $questions = $query->fetchAll(PDO::FETCH_ASSOC);
    
            $answerController = new AnswerController();
    
            foreach ($questions as &$question) {
                $question['replies'] = $answerController->listRepliesByQuestionId($question['id_question']);
                
                // Récupérer les attachments
                $attachments = $this->getQuestionAttachments($question['id_question']);
                $question['attachments'] = is_array($attachments) ? $attachments : [];
                
                // Journal pour vérifier les attachments
                error_log("Question ID: {$question['id_question']} - Attachments: " . json_encode($attachments));
            }
    
            return $questions;
        } catch (PDOException $e) {
            error_log('Error fetching questions: ' . $e->getMessage());
            return [];
        }
    }

    

    public function getLastError(): string
    {
        return $this->lastError;
    }
    private function saveAttachments($questionId, $attachments) {
        if (empty($attachments)) return true;
        
        $db = config::getConnexion();
        $stmt = $db->prepare("INSERT INTO question_attachments 
                             (id_question, file_name, file_path, file_type, file_size) 
                             VALUES (?, ?, ?, ?, ?)");
        
        foreach ($attachments as $attachment) {
            $stmt->execute([
                $questionId,
                $attachment['file_name'],
                $attachment['file_path'],
                $attachment['file_type'],
                $attachment['file_size']
            ]);
        }
        return true;
    }
    
    public function getQuestionAttachments($questionId) {
        $db = config::getConnexion();
        $stmt = $db->prepare("SELECT * FROM question_attachments WHERE id_question = ?");
        $stmt->execute([$questionId]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        error_log('Attachments for question ' . $questionId . ': ' . print_r($result, true));
        return $result;
    }
}

?>