<?php
class NumberSequenceModel extends Model
{
    public function next(string $scope, int $companyId = 0): int
    {
        $conn = Database::getInstance()->getConnection();
        try {
            $conn->begin_transaction();

            $stmt = $conn->prepare('SELECT id, current_number FROM number_sequences WHERE scope = ? AND company_id = ? FOR UPDATE');
            $stmt->bind_param('si', $scope, $companyId);
            $stmt->execute();
            $result = $stmt->get_result();
            $sequence = $result->fetch_assoc();
            $stmt->close();

            if ($sequence) {
                $next = $sequence['current_number'] + 1;
                $update = $conn->prepare('UPDATE number_sequences SET current_number = ?, updated_at = NOW() WHERE id = ?');
                $update->bind_param('ii', $next, $sequence['id']);
                $update->execute();
                $update->close();
            } else {
                $next = 1;
                $insert = $conn->prepare('INSERT INTO number_sequences (scope, company_id, current_number) VALUES (?, ?, 1)');
                $insert->bind_param('si', $scope, $companyId);
                $insert->execute();
                $insert->close();
            }

            $conn->commit();
            return $next;
        } catch (Throwable $e) {
            $conn->rollback();
            throw $e;
        }
    }
}
