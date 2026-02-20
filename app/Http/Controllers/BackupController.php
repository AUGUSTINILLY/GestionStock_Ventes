<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class BackupController extends Controller
{
    public function download($file)
    {
        $path = "backups/$file";

        if (!Storage::disk('backup_d')->exists($path)) {
            abort(404);
        }

        return Storage::disk('backup_d')->download($path);
    }
    public function run()
    {
        Artisan::call('backup:run');

        return back()->with('success', 'Sauvegarde effectuée avec succès');
    }

}
