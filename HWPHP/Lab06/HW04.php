<?php

declare(strict_types=1);

class SanPham
{
    public function __construct(
        public readonly string $ten,
        public readonly int $gia,
    ) {
        if ($this->gia < 0) {
            throw new InvalidArgumentException('Giá sản phẩm không được âm.');
        }
    }

    public function withGia(int $giaMoi): static
    {
        return new static($this->ten, $giaMoi);
    }

    public function giamGia(float $tyLe): static
    {
        $giaSauGiam = (int) round($this->gia * (1 - $tyLe));
        return $this->withGia($giaSauGiam);
    }
}

$a = new SanPham('Sách PHP', 200_000);
$b = $a->giamGia(0.10);

printf("Gốc: %s | Mới (giảm 10%%): %s | \$a === \$b: %s\n", number_format($a->gia, 0, ',', '.'), number_format($b->gia, 0, ',', '.'), $a === $b ? 'true' : 'false');

try {
    $a->gia = 1;
} catch (Error $e) {
    echo "Gán trực tiếp \$sp->gia = 1 ném Error: " . $e->getMessage() . "\n";
}
