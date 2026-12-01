@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'DustExplosion')
<img src="{{ asset('logo.png') }}" alt="{{ config('app.name') }} Logo" style="height: 50px; width: auto;">
@else
{{$slot}}
@endif
</a>
</td>
</tr>
