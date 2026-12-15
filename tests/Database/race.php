<?php

// Independent kernel/connection. Reject any target outside verify.sh.
use App\Identity\Administration;
use App\Identity\Factors;
use App\Identity\Sessions;
use App\Models\User;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();
$db = DB::connection();
$root = getenv('RACE_DIR');
if (! $app->environment('testing') || ! $root || ! is_dir($root) || $db->getConfig('url') ||
 ! ($db->getDatabaseName() === $root.'/check.sqlite' || ($db->getDatabaseName() === 'phase01a_check' && $db->getConfig('host') === '127.0.0.1' && $db->getConfig('username') === 'fixture'))) {
    exit(2);
}
config(['platform.registration' => true, 'platform.registration_ready' => true, 'platform.terms_version' => 'fixture']);
[$action,$data] = json_decode(stream_get_contents(STDIN), true, flags: JSON_THROW_ON_ERROR);
touch("$root/ready".$argv[1]);
for ($i = 0; $i < 500 && ! is_file("$root/go"); $i++) {
    usleep(10000);
}
if (! is_file("$root/go")) {
    exit(3);
}
if (in_array($action, ['register', 'reset-password'], true)) {
    $request = Request::create('http://localhost/'.$action, 'POST', $data);
    $response = $kernel->handle($request);
    $kernel->terminate($request, $response);
    if ($response->getStatusCode() !== 302) {
        exit(4);
    }
    $ok = str_ends_with($response->headers->get('Location'), $action === 'register' ? '/verify-email' : '/login');
} elseif ($action === 'bootstrap') {
    $ok = (new Administration)->apply($data['id'], $data['id'], 'bootstrap', $data['password'], $data['code']);
} else {
    $ok = DB::transaction(function () use ($data, $action) {
        $u = User::query()->lockForUpdate()->findOrFail($data['id']);
        if ($action === 'revoke') {
            return Sessions::active($u)->where('reference', $data['ref'])->delete() === 1;
        }

        return Factors::consume($u, $data['code'], true);
    });
}
echo $ok ? 'accepted' : 'denied';
