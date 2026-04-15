<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\User;

class AdminExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return User::where('role', 'admin')->get()->map(function ($user) {

            return [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $user->is_default_password
                    ? ($user->plain_password ?? 'Password tidak tersedia')
                    : 'Akun ini sudah mengubah password'
            ];
        });
    }

    public function headings(): array
    {
        return ['Name', 'Email', 'Password'];
    }
}