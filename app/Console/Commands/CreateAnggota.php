<?php

namespace App\Console\Commands;

use App\Models\Anggota;
use Illuminate\Console\Command;

class CreateAnggota extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'anggota:create {email} {--name=} {--nim=} {--jurusan=} {--no-hp=} {--jabatan=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new anggota';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $name = $this->option('name') ?: 'Anggota';

        $anggota = Anggota::create([
            'nama' => $name,
            'email' => $email,
            'nim' => $this->option('nim'),
            'jurusan' => $this->option('jurusan'),
            'no_hp' => $this->option('no-hp'),
            'jabatan' => $this->option('jabatan'),
            'status' => 'aktif',
        ]);

        $this->info("Anggota berhasil dibuat!");
        $this->info("Email: {$anggota->email}");
        $this->info("Nama: {$anggota->nama}");
    }
}

