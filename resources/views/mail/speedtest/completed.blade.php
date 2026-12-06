<x-mail::message>
# {{ __('presentation.completed_heading') }} - #{{ $id }}

{{ __('presentation.completed_intro', ['service' => $service]) }}

<x-mail::table>
| {{ __('presentation.metric') }}  | {{ __('presentation.value') }}                  |
|:------------|---------------------------:|
| {{ __('results.server_name') }} | {{ $serverName }}          |
| {{ __('results.server_id') }}   | {{ $serverId }}            |
| {{ __('results.isp') }}         | {{ $isp }}                 |
| {{ __('general.ping') }}        | {{ $ping }}                |
| {{ __('general.download') }}    | {{ $download }}            |
| {{ __('general.upload') }}      | {{ $upload }}              |
@filled($packetLoss)
| {{ __('results.packet_loss') }} | {{ $packetLoss }} **%**    |
@endfilled


</x-mail::table>

<x-mail::button :url="$url">
{{ __('presentation.view_results') }}
</x-mail::button>

<x-mail::button :url="$speedtest_url">
{{ __('presentation.view_ookla') }}
</x-mail::button>

{{ __('presentation.thanks') }}<br>
{{ config('app.name') }}
</x-mail::message>
