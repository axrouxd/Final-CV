<?php

namespace Database\Seeders;

use App\Models\Ciudadano;
use App\Models\Empresa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuariosPruebaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar datos existentes si es necesario
        // DB::table('ciudadanos')->truncate();
        // DB::table('empresas')->truncate();
        // DB::table('users')->whereIn('email', [
        //     'ciudadano1@gmail.com',
        //     'ciudadano2@gmail.com',
        //     'reclutador1@gmail.com',
        //     'reclutador2@gmail.com',
        // ])->delete();

        DB::transaction(function () {
            // ============================================
            // CIUDADANOS (Candidatos)
            // ============================================
            
            // Ciudadano 1
            $ciudadano1 = User::firstOrCreate(
                ['email' => 'ciudadano1@gmail.com'],
                [
                    'name' => 'Juan Pérez García',
                    'id_card' => '12345678',
                    'password' => Hash::make('password123'),
                    'role' => 'ciudadano',
                    'email_verified_at' => now(),
                ]
            );

            Ciudadano::firstOrCreate(
                ['user_id' => $ciudadano1->id],
                [
                    'dni' => '12345678',
                    'nombres' => 'Juan',
                    'apellidos' => 'Pérez García',
                    'telefono' => '+51 987654321',
                    'direccion' => 'Av. Principal 123, Lima',
                    'fecha_nacimiento' => '1990-05-15',
                ]
            );

            // Ciudadano 2
            $ciudadano2 = User::firstOrCreate(
                ['email' => 'ciudadano2@gmail.com'],
                [
                    'name' => 'María López Rodríguez',
                    'id_card' => '87654321',
                    'password' => Hash::make('password123'),
                    'role' => 'ciudadano',
                    'email_verified_at' => now(),
                ]
            );

            Ciudadano::firstOrCreate(
                ['user_id' => $ciudadano2->id],
                [
                    'dni' => '87654321',
                    'nombres' => 'María',
                    'apellidos' => 'López Rodríguez',
                    'telefono' => '+51 987654322',
                    'direccion' => 'Jr. Los Olivos 456, Lima',
                    'fecha_nacimiento' => '1995-08-20',
                ]
            );

            // Ciudadano 3
            $ciudadano3 = User::firstOrCreate(
                ['email' => 'ciudadano3@gmail.com'],
                [
                    'name' => 'Carlos Mendoza Silva',
                    'id_card' => '11223344',
                    'password' => Hash::make('password123'),
                    'role' => 'ciudadano',
                    'email_verified_at' => now(),
                ]
            );

            Ciudadano::firstOrCreate(
                ['user_id' => $ciudadano3->id],
                [
                    'dni' => '11223344',
                    'nombres' => 'Carlos',
                    'apellidos' => 'Mendoza Silva',
                    'telefono' => '+51 987654323',
                    'direccion' => 'Av. Arequipa 789, Lima',
                    'fecha_nacimiento' => '1988-12-10',
                ]
            );

            // ============================================
            // EMPRESAS Y RECLUTADORES
            // ============================================

            // Empresa 1 - TechCorp
            $empresa1 = Empresa::firstOrCreate(
                ['ruc' => '20123456789'],
                [
                    'razon_social' => 'TechCorp Perú S.A.C.',
                    'nombre_comercial' => 'TechCorp',
                    'email_corporativo' => 'contacto@techcorp.pe',
                    'telefono_fijo' => '01-2345678',
                    'telefono_movil' => '+51 987654000',
                    'sector' => 'TI',
                    'tamano_empresa' => 'Mediana',
                    'direccion' => 'Av. Javier Prado 1500, San Isidro, Lima',
                    'email_verified_at' => now(),
                    'plan' => 'premium',
                    'ofertas_disponibles' => 50,
                    'activa' => true,
                ]
            );

            // Reclutador 1 - TechCorp
            $reclutador1 = User::firstOrCreate(
                ['email' => 'reclutador1@gmail.com'],
                [
                    'name' => 'Ana García - TechCorp',
                    'id_card' => null,
                    'password' => Hash::make('password123'),
                    'role' => 'reclutador',
                    'empresa_id' => $empresa1->id,
                    'email_verified_at' => now(),
                ]
            );

            // Empresa 2 - Innovate Solutions
            $empresa2 = Empresa::firstOrCreate(
                ['ruc' => '20987654321'],
                [
                    'razon_social' => 'Innovate Solutions E.I.R.L.',
                    'nombre_comercial' => 'Innovate Solutions',
                    'email_corporativo' => 'info@innovatesolutions.pe',
                    'telefono_fijo' => '01-8765432',
                    'telefono_movil' => '+51 987654001',
                    'sector' => 'TI',
                    'tamano_empresa' => 'Pequeña',
                    'direccion' => 'Calle Las Begonias 400, San Isidro, Lima',
                    'email_verified_at' => now(),
                    'plan' => 'basico',
                    'ofertas_disponibles' => 10,
                    'activa' => true,
                ]
            );

            // Reclutador 2 - Innovate Solutions
            $reclutador2 = User::firstOrCreate(
                ['email' => 'reclutador2@gmail.com'],
                [
                    'name' => 'Roberto Martínez - Innovate',
                    'id_card' => null,
                    'password' => Hash::make('password123'),
                    'role' => 'reclutador',
                    'empresa_id' => $empresa2->id,
                    'email_verified_at' => now(),
                ]
            );

            // ============================================
            // ADMIN (Opcional)
            // ============================================
            
            $admin = User::firstOrCreate(
                ['email' => 'admin@gmail.com'],
                [
                    'name' => 'Administrador del Sistema',
                    'id_card' => null,
                    'password' => Hash::make('admin123'),
                    'role' => 'admin',
                    'email_verified_at' => now(),
                ]
            );

            $this->command->info('✅ Usuarios de prueba creados exitosamente!');
            $this->command->newLine();
            $this->command->info('📋 CREDENCIALES DE ACCESO:');
            $this->command->newLine();
            
            $this->command->info('👤 CIUDADANOS (Candidatos):');
            $this->command->line('   Email: ciudadano1@gmail.com | Password: password123');
            $this->command->line('   Email: ciudadano2@gmail.com | Password: password123');
            $this->command->line('   Email: ciudadano3@gmail.com | Password: password123');
            $this->command->newLine();
            
            $this->command->info('🏢 RECLUTADORES (Empresas):');
            $this->command->line('   Email: reclutador1@gmail.com | Password: password123');
            $this->command->line('   Email: reclutador2@gmail.com | Password: password123');
            $this->command->newLine();
            
            $this->command->info('👨‍💼 ADMIN:');
            $this->command->line('   Email: admin@gmail.com | Password: admin123');
            $this->command->newLine();
        });
    }
}
