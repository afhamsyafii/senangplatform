<x-hub.layout :title="$onboarding?'Workspace setup':'Preferences'">
    <h1>{{ $onboarding?'Set up your workspace':'Personal preferences' }}</h1>
    <p class="subtitle">Every field is optional. Your choices do not change application access or directory order.</p>
    @if($errors->any())<div role="alert" class="notice">Choose only the available options and try again.</div>@endif
    <form class="surface pref" method="post" action="{{ route($onboarding?'hub.complete':'hub.update') }}">
        @csrf
        @unless($onboarding) @method('patch') @endunless
        @foreach(['purpose'=>'Primary purpose','industry'=>'Industry','organisation_size'=>'Organisation size'] as $field=>$label)
            <label>{{ __($label) }}
                <select name="{{ $field }}">
                    <option value="">No preference</option>
                    @foreach($options[$field] as $key=>$text)
                        <option value="{{ $key }}" @selected(old($field,$preferences[$field]??null)===$key)>{{ __($text) }}</option>
                    @endforeach
                </select>
            </label>
        @endforeach
        <fieldset>
            <legend>Areas of interest</legend>
            @foreach($options['interests'] as $key=>$text)
                <label><input type="checkbox" name="interests[]" value="{{ $key }}" @checked(in_array($key,(array)old('interests',$preferences['interests']),true))>{{ __($text) }}</label>
            @endforeach
        </fieldset>
        <div class="actions">
            <button class="btn">{{ $onboarding?'Complete setup':'Save preferences' }}</button>
            <button hidden type="button" data-clear>Clear selections</button>
        </div>
        <small>Save with no selections to remove your optional information.</small>
        @if(isset($preferences['updated_at']))
            <small>Last updated {{ \Carbon\Carbon::parse($preferences['updated_at'],'UTC')->timezone('Asia/Kuala_Lumpur')->format('j M Y, H:i') }} MYT</small>
        @endif
    </form>
    <p class="suggestion-link">{{ __('Recommendations can use your interests and industry.') }} <a href="{{ route('hub.recommendations') }}">{{ __('Manage recommendations') }} →</a></p>
    @if($onboarding)
        <form class="compact" action="{{ route('hub.skip') }}" method="post">@csrf<button>Skip for now</button></form>
    @endif
</x-hub.layout>
