<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    public function test_role_values_are_stable(): void
    {
        $this->assertSame(
            ['admin', 'redactor', 'author'],
            array_map(fn (UserRole $role) => $role->value, UserRole::cases())
        );
        $this->assertSame(['admin', 'redactor', 'author'], UserRole::values());
    }

    public function test_every_role_has_a_unique_human_readable_label(): void
    {
        $labels = array_map(fn (UserRole $role) => $role->label(), UserRole::cases());

        foreach ($labels as $label) {
            $this->assertNotSame('', $label);
        }

        $this->assertSame($labels, array_unique($labels));
    }

    public function test_unknown_role_values_are_not_cases(): void
    {
        // старое значение по умолчанию из миграции 2024_05_28_152722 больше не роль
        $this->assertNull(UserRole::tryFrom('user'));
        $this->assertNull(UserRole::tryFrom('superadmin'));
        $this->assertNull(UserRole::tryFrom(''));

        $this->assertSame(UserRole::Admin, UserRole::from('admin'));
        $this->assertSame(UserRole::Redactor, UserRole::from('redactor'));
        $this->assertSame(UserRole::Author, UserRole::from('author'));
    }
}
