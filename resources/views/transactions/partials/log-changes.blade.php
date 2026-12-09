@php
    $old = $log->old_data ?? [];
    $new = $log->new_data ?? [];
    $labels = [
        'transaction_date' => 'Tanggal',
        'amount' => 'Nominal',
        'description' => 'Deskripsi',
        'category_name' => 'Kategori',
        'member_name' => 'Anggota',
        'activity_name' => 'Kegiatan',
        'status' => 'Status',
    ];
    $changes = collect($labels)->filter(
        fn (string $label, string $key): bool => array_key_exists($key, $old)
            && array_key_exists($key, $new)
            && (string) $old[$key] !== (string) $new[$key]
    );
    $formatValue = function (string $key, mixed $value): string {
        if ($value === null || $value === '') {
            return '—';
        }

        return match ($key) {
            'amount' => 'Rp '.number_format((float) $value, 2, ',', '.'),
            'transaction_date' => \Illuminate\Support\Carbon::parse($value)->format('d-m-Y'),
            'status' => $value === 'active' ? 'Aktif' : 'Dibatalkan',
            default => (string) $value,
        };
    };
@endphp

@if ($log->action === 'created')
    Dicatat dengan nomor <strong>{{ $new['transaction_number'] ?? '—' }}</strong>
    sebesar <strong>{{ $formatValue('amount', $new['amount'] ?? null) }}</strong>.
@elseif ($log->action === 'cancelled')
    Status berubah dari <strong>Aktif</strong> menjadi <strong>Dibatalkan</strong>.
@elseif ($changes->isEmpty())
    <span class="muted">Tidak ada perubahan data utama.</span>
@else
    <ul style="margin:0;padding-left:18px">
        @foreach ($changes as $key => $label)
            <li>
                {{ $label }}:
                <span class="muted">{{ $formatValue($key, $old[$key]) }}</span>
                → <strong>{{ $formatValue($key, $new[$key]) }}</strong>
            </li>
        @endforeach
    </ul>
@endif
