<?php

use App\Services\Marketplace;
use App\Services\Registry;
use Illuminate\Support\Facades\DB;

if (! isset($parallel, $legacy, $owner, $first, $id) || ! app()->environment('testing')) {
    exit(2);
}

$projection = function (array $filters) use ($owner, $id) {
    $query = Marketplace::catalogue($owner);
    $providers = Marketplace::filter($query, $filters);
    $items = $query->whereKey($id)->get();
    Marketplace::prepare($items);

    return [$providers, $items->first()];
};
$known = ['provider' => 'value:Fixture publisher', 'access' => 'account'];
$unknown = ['provider' => 'unknown', 'access' => 'unknown'];
[$options,$trusted] = $projection($known);
checkDatabase(isset($options['value:Fixture publisher']) && $trusted->access === 'account' && ! $trusted->can_launch, '05A trusted metadata independent of launch gate');
$v = Registry::versions()->where('v.id', $first['version'])->first();
checkDatabase(! Registry::reviewed($v, $id + 1, 'demo'), '05A wrong solution rejected');
$originalKey = config('app.key');
foreach (['provider' => 'Other', 'access' => 'website', 'proposal' => '{', 'seal' => 'invalid', 'slug' => 'renamed', 'key' => 'temporary', 'digest' => 'invalid', 'status' => 'pending'] as $field => $value) {
    DB::beginTransaction();
    try {
        if ($field === 'key') {
            config(['app.key' => $value]);
        } elseif ($field === 'slug') {
            DB::table('solutions')->where('id', $id)->update(['slug' => $value]);
        } elseif ($field === 'digest') {
            DB::table('registry_actions')->where(['action' => 'approve', 'version_id' => $v->id])->update(['digest' => $value]);
        } else {
            DB::table('destination_versions')->where('id', $v->id)->update([$field => $value]);
        }
        [$options,$invalid] = $projection($known);
        [, $fallback] = $projection($unknown);
        checkDatabase(! $options && ! $invalid && $fallback && $fallback->access === null && $fallback->provider === null && ! $fallback->can_launch, "05A untrusted $field excluded before counts");
    } finally {
        config(['app.key' => $originalKey]);
        DB::rollBack();
    }
}
