<?php
class PosModel extends Model
{
    public function countSales(): int
    {
        $result = $this->db->query('SELECT COUNT(*) as count FROM pos_sales');
        return (int)$result->fetch_assoc()['count'];
    }

    public function salesTotalByCompany(int $companyId, DateTime $date): float
    {
        $start = $date->format('Y-m-d 00:00:00');
        $end = $date->format('Y-m-d 23:59:59');
        $stmt = $this->db->prepare('SELECT SUM(total_amount) as total FROM pos_sales WHERE company_id = ? AND created_at BETWEEN ? AND ?');
        $stmt->bind_param('iss', $companyId, $start, $end);
        $stmt->execute();
        $total = (float)($stmt->get_result()->fetch_assoc()['total'] ?? 0);
        $stmt->close();
        return $total;
    }

    public function recentSalesByCompany(int $companyId, int $limit): array
    {
        $stmt = $this->db->prepare('SELECT code, total_amount, created_at FROM pos_sales WHERE company_id = ? ORDER BY created_at DESC LIMIT ?');
        $stmt->bind_param('ii', $companyId, $limit);
        $stmt->execute();
        $sales = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $sales;
    }

    public function sessionsByCompany(int $companyId): array
    {
        $stmt = $this->db->prepare('SELECT ps.*, s.name as store_name, u.name as user_name FROM pos_sessions ps JOIN stores s ON s.id = ps.store_id JOIN users u ON u.id = ps.user_id WHERE ps.company_id = ? ORDER BY ps.opened_at DESC');
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $sessions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $sessions;
    }

    public function openSessionsByCompany(int $companyId): array
    {
        $stmt = $this->db->prepare('SELECT ps.*, s.name as store_name FROM pos_sessions ps JOIN stores s ON s.id = ps.store_id WHERE ps.company_id = ? AND ps.status = "open" ORDER BY ps.opened_at DESC');
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $sessions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $sessions;
    }

    public function openSessionsByUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT ps.*, s.name as store_name FROM pos_sessions ps JOIN stores s ON s.id = ps.store_id WHERE ps.user_id = ? AND ps.status = "open" ORDER BY ps.opened_at DESC');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $sessions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $sessions;
    }

    public function openSession(array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO pos_sessions (company_id, store_id, user_id, code, opening_cash, status) VALUES (?, ?, ?, ?, ?, "open")');
        $stmt->bind_param('iiisd', $data['company_id'], $data['store_id'], $data['user_id'], $data['code'], $data['opening_cash']);
        $stmt->execute();
        $stmt->close();
    }

    public function closeSession(int $id, array $data): void
    {
        $stmt = $this->db->prepare('UPDATE pos_sessions SET closing_cash = ?, expected_cash = ?, status = "closed", closed_at = NOW() WHERE id = ?');
        $stmt->bind_param('ddi', $data['closing_cash'], $data['expected_cash'], $id);
        $stmt->execute();
        $stmt->close();
    }

    public function getSession(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM pos_sessions WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $session = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $session ?: null;
    }

    public function sessionPayments(int $sessionId): array
    {
        $stmt = $this->db->prepare('SELECT SUM(payment_cash) as cash, SUM(payment_card) as card, SUM(payment_mobile) as mobile FROM pos_sales WHERE session_id = ?');
        $stmt->bind_param('i', $sessionId);
        $stmt->execute();
        $totals = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $totals ?: ['cash' => 0, 'card' => 0, 'mobile' => 0];
    }

    public function sessionReturns(int $sessionId): float
    {
        $stmt = $this->db->prepare('SELECT SUM(total_refund) as refund FROM pos_returns WHERE session_id = ?');
        $stmt->bind_param('i', $sessionId);
        $stmt->execute();
        $refund = (float)($stmt->get_result()->fetch_assoc()['refund'] ?? 0);
        $stmt->close();
        return $refund;
    }

    public function salesByCompany(int $companyId): array
    {
        $stmt = $this->db->prepare('SELECT ps.*, s.name as store_name FROM pos_sales ps JOIN stores s ON s.id = ps.store_id WHERE ps.company_id = ? ORDER BY ps.created_at DESC');
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $sales = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $sales;
    }

    public function returnsByCompany(int $companyId): array
    {
        $stmt = $this->db->prepare('SELECT pr.*, ps.code as sale_code FROM pos_returns pr JOIN pos_sales ps ON ps.id = pr.sale_id WHERE pr.company_id = ? ORDER BY pr.created_at DESC');
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $returns = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $returns;
    }

    public function insertSale(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO pos_sales (company_id, store_id, session_id, user_id, code, total_amount, payment_cash, payment_card, payment_mobile, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, "completed")');
        $stmt->bind_param(
            'iiiisdddd',
            $data['company_id'],
            $data['store_id'],
            $data['session_id'],
            $data['user_id'],
            $data['code'],
            $data['total_amount'],
            $data['payment_cash'],
            $data['payment_card'],
            $data['payment_mobile']
        );
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function insertSaleItem(int $saleId, array $item): void
    {
        $stmt = $this->db->prepare('INSERT INTO pos_sale_items (sale_id, item_id, quantity, unit_price, line_total) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('iiddd', $saleId, $item['item_id'], $item['quantity'], $item['unit_price'], $item['line_total']);
        $stmt->execute();
        $stmt->close();
    }

    public function findSale(int $saleId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM pos_sales WHERE id = ?');
        $stmt->bind_param('i', $saleId);
        $stmt->execute();
        $sale = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $sale ?: null;
    }

    public function saleItems(int $saleId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM pos_sale_items WHERE sale_id = ?');
        $stmt->bind_param('i', $saleId);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $items;
    }

    public function insertReturn(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO pos_returns (sale_id, company_id, store_id, session_id, code, user_id, total_refund) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('iiiiisd', $data['sale_id'], $data['company_id'], $data['store_id'], $data['session_id'], $data['code'], $data['user_id'], $data['total_refund']);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function insertReturnItem(int $returnId, array $item): void
    {
        $stmt = $this->db->prepare('INSERT INTO pos_return_items (return_id, item_id, quantity, unit_price, line_total) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('iiddd', $returnId, $item['item_id'], $item['quantity'], $item['unit_price'], $item['line_total']);
        $stmt->execute();
        $stmt->close();
    }
}
