@props(['purchases'])


<div class="table-responsive">
<table class="table table-dark table-hover">
    <thead>
        <tr>
            <th>تاریخ</th>
            <th>مشتری</th>
            <th>تعداد</th>
            <th>قیمت</th>
            <th>مجموع</th>
        </tr>
    </thead>

    <tbody>
        @forelse($purchases as $purchase)
            <tr>
                <td>{{ $item->purchase->created_at->format('Y/m/d') }}</td>
                <td>{{ $item->purchase->customer->name }}</td>
                <td>{{ $item->purchase->quantity }}</td>
                <td>{{ number_format($item->price) }}</td>
                <td>{{ number_format($item->price * $item->quantity) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center text-secondary">خریدی ثبت نشده</td>
            </tr>
        @endforelse
    </tbody>
</table>


</div>
