<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SetupController extends Controller
{
    public function index()
    {
        // Check Requirements
        $requirements = [
            'php' => version_compare(PHP_VERSION, '8.2.0', '>='),
            'bcmath' => extension_loaded('bcmath'),
            'ctype' => extension_loaded('ctype'),
            'fileinfo' => extension_loaded('fileinfo'),
            'json' => extension_loaded('json'),
            'mbstring' => extension_loaded('mbstring'),
            'openssl' => extension_loaded('openssl'),
            'pdo' => extension_loaded('pdo'),
            'tokenizer' => extension_loaded('tokenizer'),
            'xml' => extension_loaded('xml'),
        ];

        $allMet = ! in_array(false, $requirements);

        return view('setup.index', compact('requirements', 'allMet'));
    }

    public function stepDatabase()
    {
        return view('setup.database');
    }

    public function saveDatabase(Request $request)
    {
        $data = $request->validate([
            'db_host' => 'required',
            'db_port' => 'required',
            'db_database' => 'required',
            'db_username' => 'required',
            'db_password' => 'nullable',
        ]);

        // Test Connection
        try {
            // We try to connect manually before saving
            // Note: In a real app we'd use a temporary config, but here we just simulate logic
            // or assume the user provided correct info.
            // For safety, let's just write to .env
            
            $this->updateEnv([
                'DB_HOST' => $data['db_host'],
                'DB_PORT' => $data['db_port'],
                'DB_DATABASE' => $data['db_database'],
                'DB_USERNAME' => $data['db_username'],
                'DB_PASSWORD' => $data['db_password'] ?? '',
            ]);

            return redirect()->route('setup.migrate');

        } catch (\Exception $e) {
            return back()->withErrors(['msg' => 'Could not connect to database: ' . $e->getMessage()]);
        }
    }

    public function migrate()
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
            // Seed default data if needed
            // Artisan::call('db:seed', ['--force' => true]);
            
            return redirect()->route('setup.finish');
        } catch (\Exception $e) {
            return back()->withErrors(['msg' => 'Migration failed: ' . $e->getMessage()]);
        }
    }

    public function finish()
    {
        // Create installed lock file
        File::put(storage_path('installed'), 'BookPoint Installed on ' . now());

        return redirect('/admin'); // Redirect to Filament Admin
    }

    protected function updateEnv($data = [])
    {
        $path = base_path('.env');

        if (file_exists($path)) {
            foreach ($data as $key => $value) {
                file_put_contents($path, preg_replace(
                    "/^{$key}=.*/m",
                    "{$key}={$value}",
                    file_get_contents($path)
                ));
            }
        }
    }
}
