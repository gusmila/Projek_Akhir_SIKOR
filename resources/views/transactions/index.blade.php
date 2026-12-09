@extends('layouts.app')

@section('title', 'Transaksi '.strtolower($typeLabel))

@section('content')
    <div class="page-head">
        <div>
            <h1>Transaksi {{ strtolower($typeLabel) }}</h1>
            <p class="muted">Catat dan kelola seluruh {{ strtolower($typeLabel) }} kas organisasi.</p>
        </div>
        <a class="btn" href="{{ route($routePrefix.'.create') }}">Tambah {{ strtolower($typeLabel) }}</a>
    </div>

    <div class="stat-grid">
        <div class="stat">
            <span>Total pemasukan aktif</span>
            <strong style="color:#047857">Rp {{ number_format((float) $totals['income'], 2, ',', '.') }}</strong>
        </div>
        <div class="stat">
            <span>Total pengeluaran aktif</span>
            <strong style="color:#b91c1c">Rp {{ number_format((float) $totals['expense'], 2, ',', '.') }}</strong>
        </div>
        <div class="stat">
            <span>Saldo saat ini</span>
            <strong style="color:{{ $totals['saldo'] < 0 ? '#b91c1c' : '#0f172a' }}">Rp {{ number_format((float) $totals['saldo'], 2, ',', '.') }}</strong>
            <small>Dihitung dari transaksi aktif; transaksi dibatalkan tidak ikut dihitung.</small>
        </div>
    </div>

    <section class="card">
        <form class="filters" method="GET" action="{{ route($routePrefix.'.index') }}">
            <div class="field" style="margin:0;flex:2;min-width:220px">
                <label for="search">Cari</label>
                <input id="search" name="search" value="{{ $search }}" placeholder="Nomor, deskripsi, kategori, anggota">
            </div>
            <div class="field" style="margin:0;max-width:220px">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field" style="margin:0;max-width:170px">
                <label for="date_from">Dari tanggal</label>
                <input id="date_from" type="date" name="date_from" value="{{ $dateFrom }}">
            </div>
            <div class="field" style="margin:0;max-width:170px">
                <label for="date_to">Sampai tanggal</label>
                <input id="date_to" type="date" name="date_to" value="{{ $dateTo }}">
            </div>
            <div class="field" style="margin:0;max-width:170px">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Semua status</option>
                    <option value="active" @selected($status === 'active')>Aktif</option>
                    <option value="cancelled" @selected($status === 'cancelled')>Dibatalkan</option>
                </select>
            </div>
            <button class="btn" type="submit">Terapkan</button>
            <a class="btn secondary" href="{{ route($routePrefix.'.index') }}">Reset</a>
        </form>

        <div class="table-wrap" style="margin-top:20px">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nomor</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->transaction_date?->format('d-m-Y') }}</td>
                            <td><strong>{{ $transaction->transaction_number }}</strong></td>
                            <td>{{ $transaction->category?->name ?: '—' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($transaction->description, 60) }}</td>
                            <td>{{ $transaction->amount_label }}</td>
                            <td>
                                <span class="badge {{ $transaction->status === 'active' ? 'success' : 'warning' }}">{{ $transaction->status_label }}</span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn secondary small" href="{{ route($routePrefix.'.show', $transaction) }}">Detail</a>
                                    @if ($transaction->status === 'active')
                                        <a class="btn small" href="{{ route($routePrefix.'.edit', $transaction) }}">Ubah</a>
                                        <button
                                            class="btn danger small"
                                            type="button"
                                            data-cancel-transaction
                                            data-action="{{ route($routePrefix.'.cancel', $transaction) }}"
                                            data-number="{{ $transaction->transaction_number }}"
                                        >Batalkan</button>
                                    @else
                                        <form method="POST" action="{{ route($routePrefix.'.destroy', $transaction) }}" onsubmit="return confirm('Hapus permanen transaksi ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn danger small" type="submit">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="muted">Belum ada transaksi yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $transactions->links() }}</div>
    </section>

    @include('transactions.partials.cancel-modal')
@endsection
