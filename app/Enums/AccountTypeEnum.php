<?php

namespace App\Enums;

enum AccountTypeEnum: int
{
    case Student = 1;
    case Nutritionist = 2;
    case Patient = 3;
    case Admin = 4;

    public function getLabel(): string
    {
        return match ($this) {
            self::Student => 'Aluno(a)',
            self::Nutritionist => 'Nutricionista',
            self::Patient => 'Paciente',
            self::Admin => 'Administrador',
        };
    }

    /**
     * Tipos de conta que podem ser criados por cadastro público.
     *
     * @return list<self>
     */
    public static function registrable(): array
    {
        return [self::Patient, self::Nutritionist];
    }

    /** @return list<int> */
    public static function registrableValues(): array
    {
        return array_map(fn (self $case) => $case->value, self::registrable());
    }

    public static function registrableOptions(): array
    {
        return array_map(fn (self $case) => [
            'value' => $case->value,
            'label' => $case->getLabel(),
        ], self::registrable());
    }

    public static function options(): array
    {
        return array_map(fn ($case) => [
            'value' => $case->value,
            'label' => $case->getLabel(),
        ], self::cases());
    }
}
