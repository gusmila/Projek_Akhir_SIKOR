@extends('layouts.app')

@section('title', 'Detail transaksi')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $transaction->transaction_number }}</h1>
            <p class="muted">Detail {{ strtolower($typeLabel) }} dan riwayat perubahannya.</p>
        </div>
        <div class="actions">
            <a class="btn secondary" href="{{ route($routePrefix.'.index') }}">Kembali</a>
            @if ($transaction->status === 'active')
                <a class="btn" href="{{ route($routePrefix.'.edit', $transaction) }}">Ubah</a>
                <button
                    class="btn danger"
                    type="button"
                    data-cancel-transaction
                    data-action="{{ route($routePrefix.'.cancel', $transaction) }}"
                    data-number="{{ $transaction->transaction_number }}"
                >Batalkan</button>
            @else
                <form method="POST" action="{{ route($routePrefix.'.destroy', $transaction) }}" onsubmit="return confirm('Hapus permanen transaksi ini? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button class="btn danger" type="submit">Hapus permanen</button>
                </form>
            @endif
        </div>
    </div>

    <section class="card">
        <dl class="details">
            <div>
                <dt>Jenis</dt>
                <dd><span class="badge {{ $transaction->type === 'income' ? 'success' : 'warning' }}">{{ $transaction->type_label }}</span></dd>
            </div>
            <div>
                <dt>Status</dt>
                <dd><span class="badge {{ $transaction->status === 'active' ? 'success' : 'warning' }}">{{ $transaction->status_label }}</span></dd>
            </div>
            <div>
                <dt>Tanggal transaksi</dt>
                <dd>{{ $transaction->transaction_date?->format('d-m-Y') ?: '—' }}</dd>
            </div>
            <div>
                <dt>Nominal</dt>
                <dd style="color:{{ $transaction->type === 'income' ? '#047857' : '#b91c1c' }}">{{ $transaction->amount_label }}</dd>
            </div>
            <div>
                <dt>Kategori</dt>
                <dd>{{ $transaction->category?->name ?: '—' }}</dd>
            </div>
            <div>
                <dt>Anggota terkait</dt>
                <dd>{{ $transaction->member?->full_name ?: '—' }}</dd>
            </div>
            <div>
                <dt>Kegiatan terkait</dt>
                <dd>{{ $transaction->activity?->name ?: '—' }}</dd>
            </div>
            <div>
                <dt>Dicatat oleh</dt>
                <dd>{{ $transaction->user?->name ?: '—' }}</dd>
            </div>
            <div>
                <dt>Dibuat pada</dt>
                <dd>{{ $transaction->created_at?->format('d-m-Y H:i') ?: '—' }}</dd>
            </div>
            <div>
                <dt>Terakhir diperbarui</dt>
                <dd>{{ $transaction->updated_at?->format('d-m-Y H:i') ?: '—' }}</dd>
            </div>
            @if ($transaction->cancelled_at)
                <div>
                    <dt>Dibatalkan pada</dt>
                    <dd>{{ $transaction->cancelled_at->format('d-m-Y H:i') }}</dd>
                </div>
            @endif
        </dl>

        <div style="margin-top:20px">
            <dt class="muted" style="font-size:13px">Deskripsi</dt>
            <p style="margin:6px 0 0">{{ $transaction->description }}</p>
        </div>
    </section>

    @if ($transaction->proof_path)
        <section class="card" style="margin-top:18px">
            <h2>Bukti transaksi</h2>
            @php($proofExtension = strtolower(pathinfo($transaction->proof_path, PATHINFO_EXTENSION)))
            @if (in_array($proofExtension, ['jpg', 'jpeg', 'png', 'webp'], true))
                <a href="{{ asset('storage/'.$transaction->proof_path) }}" target="_blank" rel="noopener">
                    <img
                        src="{{ asset('storage/'.$transaction->proof_path) }}"
                        alt="Bukti transaksi {{ $transaction->transaction_number }}"
                        style="max-width:100%;max-height:520px;border:1px solid #e2e8f0;border-radius:10px"
                    >
                </a>
            @else
                <a class="btn secondary" href="{{ asset('storage/'.$transaction->proof_path) }}" target="_blank" rel="noopener">Buka dokumen bukti</a>
            @endif
        </section>
    @endif

    <section class="card" style="margin-top:18px">
        <h2>Riwayat perubahan</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aksi</th>
                        <th>Oleh</th>
                        <th>Perubahan</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaction->logs as $log)
                        <tr>
                            <td>{{ $log->created_at?->format('d-m-Y H:i') ?: '—' }}</td>
                            <td>
                                <span class="badge {{ $log->action === 'created' ? 'success' : ($log->action === 'updated' ? 'blue' : 'warning') }}">
                                    {{ ['created' => 'Dicatat', 'updated' => 'Diubah', 'cancelled' => 'Dibatalkan'][$log->action] ?? ucfirst($log->action) }}
                                </span>
                            </td>
                            <td>{{ $log->user?->name ?: '—' }}</td>
                            <td>@include('transactions.partials.log-changes', ['log' => $log])</td>
                            <td>{{ $log->note ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted">Belum ada riwayat perubahan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @include('transactions.partials.cancel-modal')
@endsection
