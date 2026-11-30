<?php

namespace App\Enums;

enum UuTienPhieu: string
{
    case P1 = 'P1';
    case P2 = 'P2';
    case P3 = 'P3';
    case P4 = 'P4';

    public function label(): string
    {
        return match ($this) {
            self::P1 => 'P1 – Nghiêm trọng',
            self::P2 => 'P2 – Cao',
            self::P3 => 'P3 – Trung bình',
            self::P4 => 'P4 – Thấp',
        };
    }

    public function shortLabel(): string
    {
        return $this->value;
    }

    public function color(): string
    {
        return match ($this) {
            self::P1 => 'bg-rose-100 text-rose-800 ring-rose-200',
            self::P2 => 'bg-orange-100 text-orange-800 ring-orange-200',
            self::P3 => 'bg-amber-100 text-amber-800 ring-amber-200',
            self::P4 => 'bg-slate-100 text-slate-700 ring-slate-200',
        };
    }

    /**
     * Ma trận Ảnh hưởng × Khẩn cấp → mức ưu tiên.
     */
    public static function fromImpactUrgency(MucAnhHuong $impact, MucKhanCap $urgency): self
    {
        return match (true) {
            $impact === MucAnhHuong::Cao && $urgency === MucKhanCap::Cao => self::P1,
            $impact === MucAnhHuong::Cao && $urgency === MucKhanCap::TrungBinh => self::P2,
            $impact === MucAnhHuong::TrungBinh && $urgency === MucKhanCap::Cao => self::P2,
            $impact === MucAnhHuong::Cao && $urgency === MucKhanCap::Thap => self::P3,
            $impact === MucAnhHuong::TrungBinh && $urgency === MucKhanCap::TrungBinh => self::P3,
            $impact === MucAnhHuong::Thap && $urgency === MucKhanCap::Cao => self::P3,
            default => self::P4,
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $priority) {
            $options[$priority->value] = $priority->label();
        }

        return $options;
    }
}
