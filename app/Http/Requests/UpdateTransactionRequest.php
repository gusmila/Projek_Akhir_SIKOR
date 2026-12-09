<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->is_active ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $type = $this->transactionType();

        return [
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:999999999999.99'],
            'description' => ['required', 'string', 'max:2000'],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(
                    fn (Builder $query) => $query->where('type', $type),
                ),
            ],
            'member_id' => ['nullable', 'integer', 'exists:members,id'],
            'activity_id' => ['nullable', 'integer', 'exists:activities,id'],
            'proof' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png,webp,pdf'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'transaction_date.date' => 'Tanggal transaksi tidak valid.',
            'transaction_date.before_or_equal' => 'Tanggal transaksi tidak boleh melebihi hari ini.',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.numeric' => 'Nominal harus berupa angka.',
            'amount.gt' => 'Nominal harus lebih besar dari 0.',
            'amount.decimal' => 'Nominal maksimal memiliki 2 angka desimal.',
            'amount.max' => 'Nominal melebihi batas maksimum.',
            'description.required' => 'Deskripsi transaksi wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak sesuai dengan jenis transaksi.',
            'member_id.exists' => 'Anggota yang dipilih tidak ditemukan.',
            'activity_id.exists' => 'Kegiatan yang dipilih tidak ditemukan.',
            'proof.file' => 'Bukti transaksi harus berupa file.',
            'proof.max' => 'Ukuran bukti transaksi maksimal 2 MB.',
            'proof.mimes' => 'Format bukti harus jpg, jpeg, png, webp, atau pdf.',
            'proof.uploaded' => 'Bukti transaksi gagal diunggah. Pastikan ukuran file tidak melebihi batas server.',
        ];
    }

    /**
     * Jenis transaksi berasal dari route, bukan input pengguna, agar kategori
     * tidak dapat dipasangkan dengan jenis transaksi yang salah.
     */
    private function transactionType(): string
    {
        $type = $this->route('transaction_type');

        if (! is_string($type) || ! in_array($type, ['income', 'expense'], true)) {
            $routeName = (string) $this->route()?->getName();

            $type = match (true) {
                str_starts_with($routeName, 'income.') => 'income',
                str_starts_with($routeName, 'expense.') => 'expense',
                default => null,
            };
        }

        abort_unless(in_array($type, ['income', 'expense'], true), 404);

        return $type;
    }
}
