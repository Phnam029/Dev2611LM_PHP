<?php

declare(strict_types=1);

enum TrangThaiLop: string
{
    case SapMo = 'Sắp mở';
    case DangHoc = 'Đang học';
    case KetThuc = 'Kết thúc';

    /** Xác định trạng thái từ ngày bắt đầu, ngày kết thúc và thời điểm hiện tại. */
    public static function tuNgay(DateTimeImmutable $batDau, DateTimeImmutable $ketThuc, DateTimeImmutable $now): self
    {
        return match (true) {
            $now < $batDau => self::SapMo,
            $now > $ketThuc => self::KetThuc,
            default => self::DangHoc,
        };
    }

    /** Lớp còn nhận đăng ký khi chưa kết thúc. */
    public function conNhanDangKy(): bool
    {
        return $this !== self::KetThuc;
    }
}