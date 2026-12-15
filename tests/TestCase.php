<?php

namespace Tests;

use App\Identity\Sessions;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LogicException;

abstract class TestCase extends BaseTestCase
{
    public function actingAs(Authenticatable $user, $guard = null)
    {
        if ($user instanceof User) {
            request()->setLaravelSession(app('session.store'));
            Sessions::bind(request(), $user, false);
        }

        return parent::actingAs($user, $guard);
    }

    public function createApplication()
    {
        $app = parent::createApplication();

        // Reject cached or inherited connections before RefreshDatabase can run.
        if (! $app->environment('testing') || config('database.default') !== 'sqlite'
            || config('database.connections.sqlite.database') !== ':memory:'
            || filled(config('database.connections.sqlite.url'))) {
            throw new LogicException('Tests require isolated, in-memory SQLite.');
        }

        return $app;
    }
}
