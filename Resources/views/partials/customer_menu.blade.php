{{-- With a label set in the mailbox settings, the item keeps it. Otherwise module.js shows the webhook's <title>. --}}
@if (!empty($label))
<li role="presentation" class="col3-hidden"><a data-toggle="collapse" href=".collapse-swh" tabindex="-1" role="menuitem">{{ $label }}</a></li>
@else
<li role="presentation" class="col3-hidden"><a data-toggle="collapse" href=".collapse-swh" tabindex="-1" role="menuitem" class="swh-menu-title">{{ __('Sidebar Webhook') }}</a></li>
@endif
