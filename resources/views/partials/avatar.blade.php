@php $s = $size ?? 40; @endphp
@if($u->foto)
  <img src="{{ asset('storage/'.$u->foto) }}" alt="{{ $u->name }}" class="rounded-circle" style="width:{{ $s }}px;height:{{ $s }}px;object-fit:cover">
@else
  <span class="avatar" style="width:{{ $s }}px;height:{{ $s }}px;font-size:{{ $s * .42 }}px">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</span>
@endif
