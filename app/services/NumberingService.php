<?php
class NumberingService
{
    private NumberSequenceModel $sequences;

    public function __construct()
    {
        $this->sequences = new NumberSequenceModel();
    }

    public function nextSaleCode(int $companyId): string
    {
        return $this->generate('SAL', $companyId);
    }

    public function nextReturnCode(int $companyId): string
    {
        return $this->generate('RET', $companyId);
    }

    public function nextSessionCode(int $companyId): string
    {
        return $this->generate('SES', $companyId);
    }

    public function nextTransferCode(int $companyId): string
    {
        return $this->generate('TRF', $companyId);
    }

    private function generate(string $prefix, int $companyId): string
    {
        $year = date('Y');
        $scope = $prefix . '-' . $year;
        $next = $this->sequences->next($scope, $companyId);
        return sprintf('%s-%s-%05d', $prefix, $year, $next);
    }
}
