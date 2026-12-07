<?php
namespace App\Core;

use App\Models\{Client, Employee, Invoice, InvoicePayment, PaymentRequest, Payroll, PettyCash, Project, ProjectAllocation, Reimbursement, Role, Transaction, User};

/** Data awal (dummy) supaya semua halaman dan chart langsung terisi. */
final class Seeder
{
    public static function run(): void
    {
        $db = Database::pdo();
        $db->exec(file_get_contents(BASE_PATH . '/database/schema.sql'));
        foreach ([[Role::ADMIN, 'Finance Administrator'], [Role::PAYER, 'Payment Processing'], [Role::DIRECTOR, 'Director / Approver']] as [$id, $n])
            $db->prepare('INSERT INTO roles (id, name) VALUES (?, ?)')->execute([$id, $n]);
        foreach ([['Aira', 'aira@choice.id', Role::ADMIN], ['Kak Hadi', 'hadi@choice.id', Role::PAYER], ['Pak Syarif', 'syarif@choice.id', Role::DIRECTOR]] as [$n, $e, $r])
            (new User(['name' => $n, 'email' => $e, 'password' => password_hash('password123', PASSWORD_DEFAULT), 'role_id' => $r]))->save();
        (new PettyCash(['opening_balance' => 1000000, 'updated_at' => date('Y-m-d')]))->save();

        foreach (['Desa Ta\' Barru' => [529700000, 264800000, 80000000]] as $n => [$c, $r, $s])
            (new Project(['project_name' => $n, 'contract_value' => $c, 'received_funds' => $r, 'choice_share' => $s, 'status' => 'Berjalan']))->save();
        (new Project(['project_name' => 'Pendampingan RS Tual', 'contract_value' => 120000000, 'received_funds' => 60000000, 'choice_share' => 30000000, 'status' => 'Berjalan']))->save();
        (new ProjectAllocation(['project_id' => 1, 'recipient' => 'Pihak lain', 'allocated_amount' => 16000000, 'paid_amount' => 8000000, 'status' => '8 jt dibayar']))->save();

        // [tanggal, jenis, kategori, keterangan, nominal, sumber, project_id]
        $tx = [
            ['2026-07-05', 'Masuk', 'Pemasukan', 'Termin proyek Juli', 22000000, 'Rekening', null], ['2026-07-12', 'Keluar', 'Operasional', 'Sewa kantor', 6000000, 'Rekening', null], ['2026-07-20', 'Keluar', 'Proyek', 'Survei lapangan', 3500000, 'Rekening', 1],
            ['2026-08-04', 'Masuk', 'Pemasukan', 'Pembayaran klien UBP', 28000000, 'Rekening', null], ['2026-08-10', 'Keluar', 'Operasional', 'Sewa kantor', 6000000, 'Rekening', null], ['2026-08-18', 'Keluar', 'Transport', 'Perjalanan dinas', 2200000, 'Rekening', 1],
            ['2026-09-03', 'Masuk', 'Pemasukan', 'Termin proyek September', 18000000, 'Rekening', null], ['2026-09-11', 'Keluar', 'Operasional', 'Sewa kantor', 6000000, 'Rekening', null], ['2026-09-25', 'Keluar', 'Proyek', 'Honor tenaga ahli', 7500000, 'Rekening', 1],
            ['2026-10-06', 'Masuk', 'Pemasukan', 'Pembayaran RS Wakatobi', 10000000, 'Rekening', null], ['2026-10-09', 'Masuk', 'Pemasukan', 'Termin proyek Oktober', 24000000, 'Rekening', null], ['2026-10-15', 'Keluar', 'Operasional', 'Sewa kantor', 6000000, 'Rekening', null], ['2026-10-22', 'Keluar', 'Lainnya', 'Pajak dan administrasi', 1800000, 'Rekening', null],
            ['2026-11-02', 'Masuk', 'Pemasukan', 'Termin proyek November', 40000000, 'Rekening', null], ['2026-11-05', 'Keluar', 'Operasional', 'Sewa kantor dan listrik', 17425000, 'Rekening', null],
            ['2026-11-25', 'Keluar', 'Operasional', 'Konsumsi rapat', 175000, 'Rekening', null], ['2026-11-26', 'Keluar', 'Proyek', 'Transport proyek', 150000, 'Rekening', 1],
            ['2026-11-27', 'Masuk', 'Pemasukan', 'Pembayaran klien', 5000000, 'Rekening', null], ['2026-11-28', 'Keluar', 'Operasional', 'Pembelian ATK', 250000, 'Kas kecil', null],
        ];
        foreach ($tx as [$d, $t, $c, $desc, $a, $s, $p])
            (new Transaction(['transaction_date' => $d, 'type' => $t, 'category' => $c, 'description' => $desc, 'amount' => $a, 'funding_source' => $s, 'project_id' => $p, 'user_id' => 1]))->save();

        foreach (['UBP', 'RS Wakatobi', 'RS Tual'] as $n) (new Client(['name' => $n, 'service_type' => 'Proyek']))->save();
        foreach ([[1, 'INV-2026-01', 5000000, 0], [2, 'INV-2026-02', 10000000, 10000000], [3, 'INV-2026-03', 11500000, 0]] as [$c, $no, $tot, $paid]) {
            $i = new Invoice(['client_id' => $c, 'invoice_number' => $no, 'issue_date' => '2026-11-01', 'due_date' => '2026-12-15', 'total_amount' => $tot, 'paid_amount' => $paid]);
            $i->updateStatus(); $i->save();
        }
        (new InvoicePayment(['invoice_id' => 2, 'transaction_id' => 10, 'payment_date' => '2026-10-06', 'amount' => 10000000]))->save();

        foreach ([['Karyawan A', 'Staf', 3000000], ['Karyawan B', 'Staf', 2500000], ['Karyawan C', 'Supervisor', 3000000]] as [$n, $pos, $gaji]) {
            $e = new Employee(['name' => $n, 'position' => $pos, 'employment_status' => 'Aktif']); $e->save();
            $p = new Payroll(['employee_id' => $e->id, 'period' => 'Nov 2026', 'basic_salary' => $gaji, 'allowance' => 0, 'deduction' => 0, 'payment_status' => 'Belum dibayar']);
            $p->calculateSalary(); $p->save();
        }
        foreach ([['Listrik kantor', 500000, 'Menunggu'], ['Wi-Fi kantor', 350000, 'Diproses'], ['Perlengkapan', 200000, 'Dibayar']] as [$pu, $a, $s])
            (new Reimbursement(['user_id' => 1, 'purpose' => $pu, 'amount' => $a, 'submission_date' => '2026-11-24', 'status' => $s]))->save();
        foreach ([['Pembayaran gaji', 8500000, 'Menunggu'], ['Reimbursement', 850000, 'Diproses'], ['Operasional', 350000, 'Disetujui']] as [$pu, $a, $s])
            (new PaymentRequest(['user_id' => 1, 'recipient' => 'Rekening tujuan', 'purpose' => $pu, 'amount' => $a, 'status' => $s]))->save();
    }
}
