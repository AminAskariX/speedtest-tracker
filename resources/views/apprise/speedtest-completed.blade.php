{{ __('presentation.completed_app', ['app' => config('app.name'), 'service' => $service]) }}

### {{ __('general.results') }}
- **{{ __('general.server') }}:** {{ $serverName }} ({{ __('general.id') }}: {{ $serverId }})
- **{{ __('results.isp') }}:** {{ $isp }}
- **{{ __('general.ping') }}:** {{ $ping }}
- **{{ __('general.download') }}:** {{ $download }}
- **{{ __('general.upload') }}:** {{ $upload }}
@filled($packetLoss)
- **{{ __('results.packet_loss') }}:** {{ $packetLoss }}%
@endfilled

### {{ __('general.links') }}
- [{{ __('presentation.view_ookla') }}]({{ $speedtest_url }})
- [{{ __('presentation.view_dashboard') }}]({{ $url }})
