<?php

namespace Tests;

use App\Models\User;
use App\Support\Security\TwoFactor;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Login sebagai staf panel admin yang sudah lulus 2FA (Indeks KAMI 6.15).
     */
    protected function actingAsStaff(User $user): static
    {
        return $this->actingAs($user)->withSession([TwoFactor::SESSION_PASSED => now()->timestamp]);
    }
}
