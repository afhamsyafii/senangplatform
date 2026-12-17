<?php

use App\Identity\Administration;
use App\Identity\Role;
use App\Identity\Sessions;
use App\Services\RecommendationGovernance;
use App\Services\Registry;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Console\Output\OutputInterface;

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

Artisan::command('registry:manage {action} {actor} {solution}', function () {
    if (! app()->environment('local', 'testing') || ! $this->input->isInteractive() || ! stream_isatty(STDIN) || ! ctype_digit($this->argument('actor')) || ! ctype_digit($this->argument('solution'))) {
        return 1;
    }
    $action = $this->argument('action');
    $data = [];
    if ($action === 'propose') {
        foreach (['provider', 'access', 'website', 'login', 'registration', 'support', 'launch', 'evidence', 'reason'] as $field) {
            $data[$field] = $this->ask($field);
        }
    } elseif ($action !== 'inspect') {
        $data = ['version' => $this->ask('Version ID'), 'digest' => $this->ask('Exact reviewed digest')];
    }
    $result = Registry::manage((int) $this->argument('actor'), $this->secret('Password'), $this->secret('Current authenticator code'), $action, (int) $this->argument('solution'), $data);
    if ($result === null) {
        $this->error('Registry operation denied.');

        return 1;
    }
    $this->output->writeln(json_encode($result, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR | JSON_HEX_TAG), OutputInterface::OUTPUT_RAW);

    return 0;
});

Artisan::command('recommendations:manage {action} {actor}', function () {
    if (! app()->environment('local', 'testing') || ! $this->input->isInteractive() || ! stream_isatty(STDIN) || ! preg_match('/^[1-9][0-9]{0,17}$/D', $this->argument('actor'))) {
        return 1;
    }
    $action = $this->argument('action');
    try {
        $data = $action === 'inspect' ? [] : json_decode((string) $this->ask('Operation JSON (no secrets)'), true, 8, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return 1;
    }
    if (! is_array($data)) {
        return 1;
    }
    $result = RecommendationGovernance::manage((int) $this->argument('actor'), (string) $this->secret('Actor password', false), (string) $this->secret('Fresh authenticator code', false), $action, $data);
    if ($result === null) {
        $this->error('Recommendation operation denied.');

        return 1;
    }
    $this->output->writeln(json_encode($result, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_HEX_TAG), OutputInterface::OUTPUT_RAW);

    return 0;
})->purpose('Manage development recommendation rules and synthetic mappings');
