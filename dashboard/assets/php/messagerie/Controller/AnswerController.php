<?php
require_once(__DIR__ . '/../config.php');
require_once(__DIR__ . '/../Model/AnswerModel.php');
require_once(__DIR__ . '/../../../../../badword_filter.php');

class AnswerController
{
    public function listRepliesByQuestionId(int $questionId): array
    {
        $sql = "SELECT * FROM reponse_question WHERE id_question = :id_question ORDER BY created_at ASC";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_question', $questionId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Error fetching replies: ' . $e->getMessage());
            return [];
        }
    }

    public function addReply(AnswerModel $reply): bool
    {
        $filteredText = BadWordFilter::filterBadWords($reply->getReplyText());

        $sql = "INSERT INTO reponse_question (id_utilisateur, id_question, reponse_text, created_at) 
                VALUES (:id_utilisateur, :id_question, :reponse_text, NOW())";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            return $stmt->execute([
                'id_utilisateur' => $reply->getUserId(),
                'id_question' => $reply->getQuestionId(),
                'reponse_text' => $filteredText
            ]);
        } catch (PDOException $e) {
            error_log('Error adding reply: ' . $e->getMessage());
            return false;
        }
    }

    public function editReply(int $replyId, string $newReplyText): bool
    {
        $filteredText = BadWordFilter::filterBadWords($newReplyText);

        $sql = "UPDATE reponse_question SET reponse_text = :reponse_text, created_at = NOW() WHERE id_reponse = :id_reponse";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_reponse', $replyId, PDO::PARAM_INT);
            $stmt->bindValue(':reponse_text', $filteredText, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Error editing reply: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteReply(int $replyId): bool
    {
        $sql = "DELETE FROM reponse_question WHERE id_reponse = :id_reponse";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_reponse', $replyId, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Error deleting reply: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteRepliesByQuestionId(int $questionId): bool
    {
        $sql = "DELETE FROM reponse_question WHERE id_question = :id_question";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_question', $questionId, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Error deleting replies: ' . $e->getMessage());
            return false;
        }
    }

    public function getReplyById(int $replyId): ?array
    {
        $sql = "SELECT * FROM reponse_question WHERE id_reponse = :id_reponse";
        $db = config::getConnexion();
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_reponse', $replyId, PDO::PARAM_INT);
            $stmt->execute();
            $reply = $stmt->fetch(PDO::FETCH_ASSOC);
            return $reply ?: null;
        } catch (PDOException $e) {
            error_log('Error fetching reply: ' . $e->getMessage());
            return null;
        }
    }

    public function getQuestionDetails(int $questionId): ?array
    {
        $db = config::getConnexion();
        try {
            $questionQuery = $db->prepare("SELECT * FROM question WHERE id_question = :id_question");
            $questionQuery->execute(['id_question' => $questionId]);
            $question = $questionQuery->fetch(PDO::FETCH_ASSOC);

            if (!$question) return null;

            $repliesQuery = $db->prepare("SELECT * FROM reponse_question WHERE id_question = :id_question ORDER BY created_at ASC");
            $repliesQuery->execute(['id_question' => $questionId]);
            $replies = $repliesQuery->fetchAll(PDO::FETCH_ASSOC);

            return ['question' => $question, 'replies' => $replies];
        } catch (PDOException $e) {
            error_log('Error fetching question details: ' . $e->getMessage());
            return null;
        }
    }

    public function showEditReplyForm(int $replyId): ?array
    {
        return $this->getReplyById($replyId);
    }

    public function processReplyUpdate(int $replyId, string $newText): bool
    {
        return $this->editReply($replyId, $newText);
    }
}
?>