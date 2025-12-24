<?php
class DrivingExperience
{
    private $db;
    private $id;
    private $experienceDate;
    private $startTime;
    private $endTime;
    private $kilometers;
    private $weatherId;
    private $roadTypeId;
    private $trafficLevelId;
    private $notes;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setExperienceDate($date)
    {
        $this->experienceDate = $date;
    }

    public function setStartTime($time)
    {
        $this->startTime = $time;
    }

    public function setEndTime($time)
    {
        $this->endTime = $time;
    }

    public function setKilometers($km)
    {
        $this->kilometers = $km;
    }

    public function setWeatherId($id)
    {
        $this->weatherId = $id;
    }

    public function setRoadTypeId($id)
    {
        $this->roadTypeId = $id;
    }

    public function setTrafficLevelId($id)
    {
        $this->trafficLevelId = $id;
    }

    public function setNotes($notes)
    {
        $this->notes = $notes;
    }

    public function save()
    {
        try {
            if ($this->id) {
                $sql = "UPDATE driving_experiences SET 
                        experience_date = :date, 
                        start_time = :start_time, 
                        end_time = :end_time, 
                        kilometers = :kilometers, 
                        weather_id = :weather_id, 
                        road_type_id = :road_type_id, 
                        traffic_level_id = :traffic_level_id, 
                        notes = :notes 
                        WHERE id = :id";

                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            } else {
                $sql = "INSERT INTO driving_experiences 
                        (experience_date, start_time, end_time, kilometers, weather_id, road_type_id, traffic_level_id, notes) 
                        VALUES (:date, :start_time, :end_time, :kilometers, :weather_id, :road_type_id, :traffic_level_id, :notes)";

                $stmt = $this->db->prepare($sql);
            }

            $stmt->bindParam(':date', $this->experienceDate, PDO::PARAM_STR);
            $stmt->bindParam(':start_time', $this->startTime, PDO::PARAM_STR);
            $stmt->bindParam(':end_time', $this->endTime, PDO::PARAM_STR);
            $stmt->bindParam(':kilometers', $this->kilometers, PDO::PARAM_STR);
            $stmt->bindParam(':weather_id', $this->weatherId, PDO::PARAM_INT);
            $stmt->bindParam(':road_type_id', $this->roadTypeId, PDO::PARAM_INT);
            $stmt->bindParam(':traffic_level_id', $this->trafficLevelId, PDO::PARAM_INT);
            $stmt->bindParam(':notes', $this->notes, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Save error: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id)
    {
        try {
            $sql = "DELETE FROM driving_experiences WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Delete error: " . $e->getMessage());
            return false;
        }
    }

    public function getAll()
    {
        try {
            $sql = "SELECT de.*, 
                    wc.name as weather_name, 
                    rt.name as road_type_name, 
                    tl.name as traffic_level_name 
                    FROM driving_experiences de
                    INNER JOIN weather_conditions wc ON de.weather_id = wc.id
                    INNER JOIN road_types rt ON de.road_type_id = rt.id
                    INNER JOIN traffic_levels tl ON de.traffic_level_id = tl.id
                    ORDER BY de.experience_date DESC, de.start_time DESC";

            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("GetAll error: " . $e->getMessage());
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $sql = "SELECT * FROM driving_experiences WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("GetById error: " . $e->getMessage());
            return null;
        }
    }

    public function getTotalKilometers()
    {
        try {
            $sql = "SELECT SUM(kilometers) as total FROM driving_experiences";
            $stmt = $this->db->query($sql);
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            error_log("GetTotalKilometers error: " . $e->getMessage());
            return 0;
        }
    }

    public function getFiltered($startDate = null, $endDate = null, $weatherId = null)
    {
        try {
            $sql = "SELECT de.*, 
                    wc.name as weather_name, 
                    rt.name as road_type_name, 
                    tl.name as traffic_level_name 
                    FROM driving_experiences de
                    INNER JOIN weather_conditions wc ON de.weather_id = wc.id
                    INNER JOIN road_types rt ON de.road_type_id = rt.id
                    INNER JOIN traffic_levels tl ON de.traffic_level_id = tl.id
                    WHERE 1=1";

            if ($startDate) {
                $sql .= " AND de.experience_date >= :start_date";
            }
            if ($endDate) {
                $sql .= " AND de.experience_date <= :end_date";
            }
            if ($weatherId) {
                $sql .= " AND de.weather_id = :weather_id";
            }

            $sql .= " ORDER BY de.experience_date DESC, de.start_time DESC";

            $stmt = $this->db->prepare($sql);

            if ($startDate) {
                $stmt->bindParam(':start_date', $startDate, PDO::PARAM_STR);
            }
            if ($endDate) {
                $stmt->bindParam(':end_date', $endDate, PDO::PARAM_STR);
            }
            if ($weatherId) {
                $stmt->bindParam(':weather_id', $weatherId, PDO::PARAM_INT);
            }

            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("GetFiltered error: " . $e->getMessage());
            return [];
        }
    }

    public function getStatsByMonth()
    {
        try {
            $sql = "SELECT 
                    DATE_FORMAT(experience_date, '%Y-%m') as month,
                    SUM(kilometers) as total_km,
                    COUNT(*) as trip_count
                    FROM driving_experiences
                    GROUP BY DATE_FORMAT(experience_date, '%Y-%m')
                    ORDER BY month ASC";

            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("GetStatsByMonth error: " . $e->getMessage());
            return [];
        }
    }

    public function getStatsByWeather()
    {
        try {
            $sql = "SELECT 
                    wc.name as weather_name,
                    SUM(de.kilometers) as total_km,
                    COUNT(*) as trip_count
                    FROM driving_experiences de
                    INNER JOIN weather_conditions wc ON de.weather_id = wc.id
                    GROUP BY wc.name
                    ORDER BY total_km DESC";

            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("GetStatsByWeather error: " . $e->getMessage());
            return [];
        }
    }
}
