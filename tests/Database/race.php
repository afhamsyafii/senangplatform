<?php

// Independent kernel/connection. Reject any target outside verify.sh.
use App\Identity\Administration;
use App\Identity\Factors;
use App\Identity\Role;
use App\Identity\Sessions;
use App\Models\User;
use App\Services\RecommendationGovernance;
use App\Services\Recommendations;
use App\Services\Registry;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Cookie\CookieValuePrefix;
use Illuminate\Database\Events\TransactionCommitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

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
config(['platform.synthetic_launch' => true, 'platform.product_links' => ['demo' => ['https://launch.example.test/open']]]);
[$action,$data] = json_decode(stream_get_contents(STDIN), true, flags: JSON_THROW_ON_ERROR);
$registered = false;
Event::listen(Registered::class, function () use (&$registered) {
    $registered = true;
});
$cookies = [];
if (isset($data['session'])) {
    // Pre-stage an independent encrypted session. The HTTP kernel still resolves its own guard.
    $app->instance('request', Request::create('http://localhost/'));
    $session = app('session.store');
    $session->start();
    $session->put($data['session']);
    $data['body']['_token'] = $session->token();
    $session->save();
    $name = $session->getName();
    $crypt = app('encrypter');
    $cookies[$name] = $crypt->encrypt(CookieValuePrefix::create($name, $crypt->getKey()).$session->getId(), false);
    $session->flush();
}
$wait = function (string $file) use ($root) {
    for ($i = 0; $i < 2500; $i++) {
        if (is_file("$root/$file")) {
            return;
        }
        usleep(10000);
    }
    exit(7);
};
if (isset($data['pause'])) {
    // First reservation has committed, but the account write lock has not yet been taken.
    Event::listen(TransactionCommitted::class, function () use ($root, $wait) {
        static $once = false;
        if (! $once) {
            $once = true;
            touch("$root/paused");
            $wait('resume');
        }
    });
}
touch("$root/ready".$argv[1]);
for ($i = 0; $i < 3000 && ! is_file("$root/go"); $i++) {
    usleep(10000);
}
if (! is_file("$root/go")) {
    exit(3);
}
if (isset($data['resume'])) {
    $wait('paused');
}
// SQLite IMMEDIATE serialises writers behind a running read transaction.
if (isset($data['duringRead']) && $db->getDriverName() === 'sqlite') {
    touch("$root/resume");
}
if ($action === 'http') {
    $req = Request::create($data['url'], $data['method'] ?? 'POST', $data['body'] ?? [], $cookies, [], ['REMOTE_ADDR' => '127.0.0.'.(1 + (int) $argv[1])]);
    $response = $kernel->handle($req);
    $kernel->terminate($req, $response);
    $status = $response->getStatusCode();
    if ($status >= 500) {
        exit(5);
    }
    $result = $status === 302 ? parse_url($response->headers->get('Location'), PHP_URL_PATH) : (string) $status;
    if (isset($data['expect'])) {
        [$code,$present,$absent] = $data['expect'];
        $html = $response->getContent();
        echo $status === $code && str_contains($html, $present) && ! str_contains($html, $absent) ? 'checked' : 'failed-'.$status;
        exit;
    }
    if ($status === 303 && $response->headers->get('Location') === 'https://launch.example.test/open') {
        $result = 'issued';
    }
    echo match ($result) {
        'issued' => 'issued','/hub/apps' => 'changed','/hub/recent' => 'cleared',
        '/hub/recommendations' => 'controlled','/hub' => 'hub','/hub/settings/preferences' => 'saved',
        '/dashboard' => 'signed','/profile' => 'changed','/security' => 'revoked','/login' => 'guest','/',null => 'invalid','403' => 'forbidden','409' => 'conflict',default => 'unexpected-'.$status
    };
    if (isset($data['resume'])) {
        touch("$root/resume");
    }
    exit;
} elseif ($action === 'rank') {
    // Pause evaluation once the read snapshot has acquired its rule.
    DB::listen(function ($query) use ($root, $wait) {
        if (str_contains($query->sql, 'recommendation_state')) {
            touch("$root/paused");
            $wait('resume');
        }
    });
    $result = Recommendations::forMember(User::findOrFail($data['member']));
    echo $result['matched'] && $result['items']->contains('id', $data['solution']) ? 'snapshot' : 'inconsistent';
    exit;
} elseif ($action === 'govern') {
    $ok = RecommendationGovernance::manage($data['id'], 'password', $data['code'], $data['operation'], $data['input']) !== null;
    if (isset($data['resume'])) {
        touch("$root/resume");
    }
} elseif ($action === 'registry') {
    $ok = Registry::manage($data['id'], 'password', $data['code'], $data['action'], $data['app'], $data['proposal']) !== null;
    if (isset($data['resume'])) {
        touch("$root/resume");
    }
} elseif ($action === 'fixture-change') {
    DB::transaction(function () use ($data) {
        DB::table('solutions')->where('id', $data['app'])->lockForUpdate()->firstOrFail();
        if (isset($data['version'])) {
            DB::table('destination_versions')->where('id', $data['version'])->update(['provider' => 'Changed']);
        } else {
            DB::table('solutions')->where('id', $data['app'])->update(['status' => 'inactive']);
        }
    });
    touch("$root/resume");
    $ok = true;
} elseif ($action === 'operator') {
    $ok = (new Administration)->apply($data['id'], $data['target'], $data['op'], $data['password'], $data['code'], Role::Editor);
    if (isset($data['resume'])) {
        touch("$root/resume");
    }
} elseif (in_array($action, ['register', 'reset-password'], true)) {
    $request = Request::create('http://localhost/'.$action, 'POST', $data);
    $response = $kernel->handle($request);
    $kernel->terminate($request, $response);
    if ($response->getStatusCode() !== 302) {
        exit(4);
    }
    if ($action === 'register') {
        if (! str_ends_with($response->headers->get('Location'), '/login') || auth()->check()) {
            exit(6);
        }
        $ok = $registered;
    } else {
        $ok = str_ends_with($response->headers->get('Location'), '/login');
    }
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
