{{ __('presentation.threshold_app', ['app' => config('app.name'), 'service' => $service, 'isp' => $isp]) }}
### {{ __('presentation.failed_metrics') }}
@foreach ($metrics as $item)
- **{{ $item['name'] }}**
  - **{{ __('presentation.threshold') }}:** {{ $item['threshold'] }} | **{{ __('presentation.actual') }}:** {{ $item['value'] }}
@endforeach
### {{ __('presentation.server_information') }}
- **{{ __('general.server') }}:** {{ $serverName }} ({{ __('general.id') }}: {{ $serverId }})
- **{{ __('results.isp') }}:** {{ $isp }}
### {{ __('general.links') }}
- [{{ __('presentation.view_ookla') }}]({{ $speedtest_url }})
- [{{ __('presentation.view_dashboard') }}]({{ $url }})
