<?php

declare(strict_types=1);

class TaiKhoan
{
    private float $soDu;

    /** @var list<string> */
    private array $lichSu = [];

    public function __construct(float $soDuBanDau = 0)
    {
        if ($soDuBanDau < 0) {
            throw new InvalidArgumentException('Số dư ban đầu không được âm.');
        }
        $this->soDu = $soDuBanDau;
    }

    public function nap(float $soTien): void
    {
        if ($soTien <= 0) {
            throw new InvalidArgumentException('Số tiền nạp phải lớn hơn 0.');
        }
        $this->soDu += $soTien;
        $this->lichSu[] = sprintf('Nạp: +%g (Số dư: %g)', $soTien, $this->soDu);
    }

    public function rut(float $soTien): void
    {
        if ($soTien <= 0) {
            throw new InvalidArgumentException('Số tiền rút phải lớn hơn 0.');
        }
        if ($soTien > $this->soDu) {
            throw new InvalidArgumentException('Số dư không đủ để rút');
        }
        $this->soDu -= $soTien;
        $this->lichSu[] = sprintf('Rút: -%g (Số dư: %g)', $soTien, $this->soDu);
    }

    public function soDu(): float
    {
        return $this->soDu;
    }

    /** @return list<string> */
    public function lichSu(): array
    {
        return $this->lichSu;
    }
}

$tk = new TaiKhoan(100);
$tk->nap(50);
$tk->rut(30);
printf("Số dư hiện tại: %g (số dòng lịch sử: %d)\n", $tk->soDu(), count($tk->lichSu()));

foreach (['rut_500' => fn() => $tk->rut(500), 'nap_0' => fn() => $tk->nap(0)] as $ten => $case) {
    try {
        $case();
    } catch (InvalidArgumentException $e) {
        echo "Lỗi [{$ten}]: " . $e->getMessage() . "\n";
    }
}
