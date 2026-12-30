@props(['description'])
@if($description)
    <p class="text-alabaster">{{ $description }}</p>
@else
    <p class="text-alabaster">توضیحی ثبت نشده</p>
@endif
