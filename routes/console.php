<?php

use App\Identity\Administration;
use App\Identity\Role;
use App\Identity\Sessions;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('identity:manage {action} {actor} {target} {--role=}', function () {
    if (! app()->environment('local', 'testing') || ! $this->input->isInteractive() || ! stream_isatty(STDIN)) {
        $this->error('Private interactive development console required.');

        return 1;
    }
    $actor = $this->argument('actor');
    $target = $this->argument('target');
    $action = $this->argument('action');
    if (! ctype_digit($actor) || ! ctype_digit($target) || ! in_array($action, ['bootstrap', 'assign', 'suspend', 'reactivate'], true)) {
        return 1;
    }
    $role = Role::tryFrom((string) $this->option('role'));
    if ($action === 'assign' && ! $role) {
        return 1;
    }
    $change = match ($action) {
        'assign' => 'assign '.$role->value,
        'bootstrap' => 'bootstrap the first super-admin',
        default => $action,
    };
    if (! $this->confirm("Authorised to $change on account $target as $actor?")) {
        return 1;
    }
    $ok = app(Administration::class)->apply((int) $actor, (int) $target, $action, (string) $this->secret('Actor password', false), (string) $this->secret('Fresh authenticator code', false), $role);
    $this->line($ok ? 'Completed.' : 'Denied.');

    return $ok ? 0 : 1;
})->purpose('Apply a privately authorised identity change');

Artisan::command('identity:expired {user} {--apply}', function () {
    $id = $this->argument('user');
    if (! app()->environment('testing', 'local') || ! ctype_digit($id) || (int) $id < 1) {
        return 1;
    }
    $expired = Sessions::expiredFor((int) $id);
    if (! $this->option('apply')) {
        $this->line('Expired grants eligible for removal: '.$expired->count());

        return 0;
    }
    $this->line('Removed expired grants: '.$expired->delete());

    return 0;
})->purpose('Preview expired grants for one synthetic identity. No scheduled cleanup.');
