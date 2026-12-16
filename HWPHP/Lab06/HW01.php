<?php

declare(strict_types=1);

class HinhChuNhat
{
    public function __construct(
        public readonly float $chieuDai,
        public readonly float $chieuRong,
    ) {
        if ($this->chieuDai <= 0 || $this->chieuRong <= 0) {
            throw new InvalidArgumentException('Chiều dài và chiều rộng phải lớn hơn 0.');
        }
    }

    public function dienTich(): float
    {
        return $this->chieuDai * $this->chieuRong;
    }

    public function chuVi(): float
    {
        return 2 * ($this->chieuDai + $this->chieuRong);
    }

    public function laHinhVuong(): bool
    {
        return $this->chieuDai === $this->chieuRong;
    }
}

$hcn = new HinhChuNhat(8, 5);
printf("8 x 5: diện tích = %g, chu vi = %g, hình vuông = %s\n", $hcn->dienTich(), $hcn->chuVi(), $hcn->laHinhVuong() ? 'true' : 'false');

$hv = new HinhChuNhat(4, 4);
printf("4 x 4: hình vuông = %s\n", $hv->laHinhVuong() ? 'true' : 'false');

try {
    new HinhChuNhat(-2, 5);
} catch (InvalidArgumentException $e) {
    echo "Ngoại lệ cạnh âm: " . $e->getMessage() . "\n";
}
