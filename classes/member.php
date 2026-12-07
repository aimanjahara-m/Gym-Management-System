<?php
require_once 'User.php';

class Member extends User {

    public function getMemberships($pdo) {
        $stmt = $pdo->prepare("
            SELECT m.id, m.start_date, m.end_date, m.status,
                   p.name AS plan_name, p.price, p.duration, p.description
            FROM memberships m
            LEFT JOIN plans p ON m.plan_id = p.id
            WHERE m.user_id = :user_id
            ORDER BY m.start_date DESC
        ");
        $stmt->execute([':user_id' => $this->getId()]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($data as &$d) {
            $d['type'] = 'membership';
        }
        return $data;
    }

    public function getBookedClasses($pdo) {
        $stmt = $pdo->prepare("
            SELECT cb.id, cb.status, cb.booked_at,
                   c.name AS class_name, c.description, c.schedule
            FROM class_bookings cb
            JOIN classes c ON cb.class_id = c.id
            WHERE cb.user_id = :user_id
            ORDER BY cb.booked_at DESC
        ");
        $stmt->execute([':user_id' => $this->getId()]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($data as &$d) {
            $d['type'] = 'class';
        }
        return $data;
    }
}
?>