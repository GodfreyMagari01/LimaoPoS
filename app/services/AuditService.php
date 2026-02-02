<?php
class AuditService
{
    private AuditLogModel $logs;

    public function __construct()
    {
        $this->logs = new AuditLogModel();
    }

    public function record(array $data): void
    {
        $this->logs->log($data);
    }
}
