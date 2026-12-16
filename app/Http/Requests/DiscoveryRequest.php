<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

final class DiscoveryRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->query('q'))) {
            $this->merge(['q' => str($this->query('q'))->squish()->toString()]);
        }
    }

    public function rules(): array
    {
        $base = ['q' => ['nullable', 'string', 'max:100'], 'page' => ['nullable', 'integer', 'min:1', 'max:100000']];

        if ($this->routeIs('hub.apps')) {
            $base += ['provider' => ['nullable', 'string', 'max:126', 'regex:/^(unknown|value:.+)$/u'], 'access' => ['nullable', 'string', 'in:unknown,website,account'], 'missing' => ['nullable', 'in:1']];
        }

        return $base + ($this->routeIs('platforms.index', 'hub.apps', 'hub.favourites', 'hub.library') ? [
            'category' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'string', 'in:default,az,za'],
        ] : [
            'platform' => ['nullable', 'string', 'max:255'],
            'topic' => ['nullable', 'integer', 'min:1'],
        ]);
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->view($this->routeIs('hub.*') ? 'hub.invalid' : 'frontend.invalid', ['errorsList' => $validator->errors()->all(), 'reset' => $this->route()->getName()], 422));
    }

    public function filters(): array
    {
        return collect($this->validated())->reject(fn ($v, $k) => blank($v) || ($k === 'page' && (int) $v === 1) || ($k === 'sort' && $v === 'default'))->all();
    }
}
