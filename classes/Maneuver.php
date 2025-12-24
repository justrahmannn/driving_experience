<?php
class Maneuver
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll()
    {
        try {
            $sql = "SELECT * FROM maneuvers ORDER BY name ASC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Maneuver GetAll error: " . $e->getMessage());
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $sql = "SELECT * FROM maneuvers WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Maneuver GetById error: " . $e->getMessage());
            return null;
        }
    }

    public function getByExperienceId($experienceId)
    {
        try {
            $sql = "SELECT m.* 
                    FROM maneuvers m
                    INNER JOIN experience_maneuvers em ON m.id = em.maneuver_id
                    WHERE em.experience_id = :experience_id
                    ORDER BY m.name ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':experience_id', $experienceId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Maneuver GetByExperienceId error: " . $e->getMessage());
            return [];
        }
    }

    public function addToExperience($experienceId, $maneuverIds)
    {
        try {
            $this->db->beginTransaction();

            $deleteSql = "DELETE FROM experience_maneuvers WHERE experience_id = :experience_id";
            $deleteStmt = $this->db->prepare($deleteSql);
            $deleteStmt->bindParam(':experience_id', $experienceId, PDO::PARAM_INT);
            $deleteStmt->execute();

            if (!empty($maneuverIds)) {
                $insertSql = "INSERT INTO experience_maneuvers (experience_id, maneuver_id) VALUES (:experience_id, :maneuver_id)";
                $insertStmt = $this->db->prepare($insertSql);

                foreach ($maneuverIds as $maneuverId) {
                    $insertStmt->bindParam(':experience_id', $experienceId, PDO::PARAM_INT);
                    $insertStmt->bindParam(':maneuver_id', $maneuverId, PDO::PARAM_INT);
                    $insertStmt->execute();
                }
            }

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("Maneuver AddToExperience error: " . $e->getMessage());
            return false;
        }
    }
}
