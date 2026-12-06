<x-mail::message>
# {{ __('presentation.threshold_heading') }} - #{{ $id }}

{{ __('presentation.threshold_intro', ['service' => $service, 'isp' => $isp]) }}

<x-mail::table>
| **{{ __('presentation.metric') }}** | **{{ __('presentation.type') }}** | **{{ __('presentation.threshold_value') }}** | **{{ __('presentation.result_value') }}** | **{{ __('general.status') }}** |
|:-----------|:---------|:--------------------|:-----------------|:---------:|
@foreach ($benchmarks as $benchmark)
| {{ $benchmark['metric'] }} | {{ $benchmark['type'] }} | {{ $benchmark['threshold_value'] }} | {{ $benchmark['result_value'] }} | {{ $benchmark['passed'] ? '✅' : '❌' }} |
@endforeach
</x-mail::table>

<x-mail::button :url="$url">
{{ __('general.view') }}
</x-mail::button>
</x-mail::message>
