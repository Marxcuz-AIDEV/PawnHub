<?php

namespace App\Enums;

enum Role: string
{
    case APPRAISER = 'APPRAISER';
    case TELLER = 'TELLER';
    case BRANCH_MANAGER = 'BRANCH_MANAGER';
    case COMPLIANCE_OFFICER = 'COMPLIANCE_OFFICER';
    case SYSTEM_ADMIN = 'SYSTEM_ADMIN';
    case DPO = 'DPO';

    public function label(): string
    {
        return match ($this) {
            self::APPRAISER => 'Appraiser',
            self::TELLER => 'Teller',
            self::BRANCH_MANAGER => 'Branch Manager',
            self::COMPLIANCE_OFFICER => 'Compliance Officer',
            self::SYSTEM_ADMIN => 'System Admin',
            self::DPO => 'Data Protection Officer',
        };
    }

    public function demoEmail(): string
    {
        return match ($this) {
            self::APPRAISER => 'appraiser@demo.com',
            self::TELLER => 'teller@demo.com',
            self::BRANCH_MANAGER => 'branchmanager@demo.com',
            self::COMPLIANCE_OFFICER => 'compliance@demo.com',
            self::SYSTEM_ADMIN => 'admin@demo.com',
            self::DPO => 'dpo@demo.com',
        };
    }
}
