<?php

namespace App\Http\Controllers;

use App\Exports\DemoSampleExport;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Descarga del Excel de ejemplo (datos ficticios) para probar la cuenta
 * demo. Solo existe si la demo está configurada (config/demo.php).
 */
class DemoSampleController extends Controller
{
    public function __invoke(): BinaryFileResponse
    {
        abort_unless(User::demoEnabled(), 404);

        return Excel::download(new DemoSampleExport, DemoSampleExport::NOMBRE_ARCHIVO);
    }
}
