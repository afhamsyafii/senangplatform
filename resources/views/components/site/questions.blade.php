@props(['limit'=>10])
<div class="list">
    @foreach(array_slice(__('questions'),0,$limit,true) as $question=>$answer)
        <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
    @endforeach
</div>
