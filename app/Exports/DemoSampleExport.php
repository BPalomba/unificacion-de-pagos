<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

/**
 * Excel de ejemplo para la cuenta demo, con el mismo formato que el
 * reporte del sistema del hospital y datos 100% ficticios (pacientes,
 * DNI, médicos y números inventados).
 *
 * Incluye un caso de cada tipo para que se vea todo lo que hace el
 * sistema: pares con confianza alta y media, pares con ESTADO distinto,
 * filas sin duplicado y grupos que quedan para revisión manual.
 */
class DemoSampleExport implements FromArray, ShouldAutoSize, WithHeadings
{
    public const NOMBRE_ARCHIVO = 'ejemplo-copagos.xlsx';

    private const COBERTURA = 'Obra Social';

    private const BONO = 'Bono a Persona';

    public function headings(): array
    {
        return [
            'PACIENTE', 'DNI', 'FECHA', 'HORA', 'DEPARTAMENTO', 'ESPECIALIDAD', 'MEDICO',
            'COBERTURA', 'NUMEROBENEFICIARIO', 'NUMERO', 'PRESTACION', 'CODIGO',
            'CANTIDAD', 'PRECIO', 'COPAGO', 'TOTAL', 'ESTADO', 'TIPO',
        ];
    }

    public function array(): array
    {
        $filas = [];

        // Pares cobertura + Bono a Persona grabados con segundos de
        // diferencia (mismo prefijo de NUMERO): confianza alta.
        $altos = [
            ['ALVAREZ MARTA', '20111001', '2/6/2026', '08:30', 'Consultorios Externos', 'Clínica Médica', 'DRA. FICTICIA ROMERO', 'OSEP', '0001-4411', 'Consulta', '420101', 18000, 4500, '880101', '20260602083012', 2],
            ['BENITEZ CARLOS', '20111002', '2/6/2026', '09:00', 'Consultorios Externos', 'Cardiología', 'DR. INVENTADO SOSA', 'OSDE', '0002-7720', 'Consulta especialista', '420201', 25000, 6000, '880102', '20260602090105', 1],
            ['CASTRO LUCIA', '20111003', '2/6/2026', '09:20', 'Diagnóstico por Imágenes', 'Radiología', 'DR. EJEMPLO PAZ', 'Swiss Medical', '0003-1188', 'Radiografía de tórax', '340101', 32000, 8000, '880103', '20260602092244', 3],
            ['DIAZ ROBERTO', '20111004', '2/6/2026', '10:00', 'Consultorios Externos', 'Traumatología', 'DRA. PRUEBA LUNA', 'PAMI', '0004-9035', 'Consulta especialista', '420201', 25000, 3000, '880104', '20260602100130', 0],
            ['ESCOBAR NATALIA', '20111005', '3/6/2026', '08:45', 'Laboratorio', 'Bioquímica', 'DR. INVENTADO SOSA', 'OSEP', '0005-6612', 'Hemograma completo', '660101', 12000, 2500, '880105', '20260603084707', 4],
            ['FERNANDEZ JORGE', '20111006', '3/6/2026', '11:15', 'Consultorios Externos', 'Dermatología', 'DRA. FICTICIA ROMERO', 'Galeno', '0006-2047', 'Consulta especialista', '420201', 25000, 6000, '880106', '20260603111532', 2],
            ['GIMENEZ PAULA', '20111007', '3/6/2026', '12:00', 'Diagnóstico por Imágenes', 'Ecografía', 'DR. EJEMPLO PAZ', 'OSDE', '0007-5530', 'Ecografía abdominal', '180104', 40000, 9000, '880107', '20260603120219', 1],
            ['HERRERA MATIAS', '20111008', '4/6/2026', '09:30', 'Consultorios Externos', 'Pediatría', 'DRA. PRUEBA LUNA', 'OSEP', '0008-3391', 'Consulta', '420101', 18000, 4500, '880108', '20260604093340', 3],
            ['IBARRA SOFIA', '20111009', '4/6/2026', '10:45', 'Consultorios Externos', 'Ginecología', 'DRA. FICTICIA ROMERO', 'Swiss Medical', '0009-8874', 'Consulta especialista', '420201', 25000, 6000, '880109', '20260604104512', 1],
            ['JUAREZ TOMAS', '20111010', '4/6/2026', '15:00', 'Laboratorio', 'Bioquímica', 'DR. INVENTADO SOSA', 'PAMI', '0010-1206', 'Glucemia', '660105', 6000, 1500, '880110', '20260604150033', 5],
        ];

        foreach ($altos as [$paciente, $dni, $fecha, $hora, $depto, $esp, $medico, $cob, $benef, $prest, $codigo, $precio, $copago, $base, $ts, $segundos]) {
            $turno = compact('paciente', 'dni', 'fecha', 'hora', 'depto', 'esp', 'medico', 'cob', 'benef', 'prest', 'codigo');
            array_push($filas, ...$this->par($turno, $precio, $copago,
                numeroCobertura: $this->numero($base, $ts, 0, 'C'),
                numeroBono: $this->numero($base, $ts, $segundos, 'P'),
            ));
        }

        // Pares donde el NUMERO no confirma el cruce (marca de tiempo muy
        // separada, o el bono sin NUMERO): se unifican con confianza media.
        array_push($filas, ...$this->par(
            $this->turno('KOHAN ELENA', '20111011', '5/6/2026', '08:15', 'Consultorios Externos', 'Oftalmología', 'DR. EJEMPLO PAZ', 'OSDE', '0011-4470', 'Consulta especialista', '420201'),
            25000, 6000,
            numeroCobertura: $this->numero('880111', '20260605081502', 0, 'C'),
            numeroBono: $this->numero('880111', '20260605081502', 95, 'P'),
        ));
        array_push($filas, ...$this->par(
            $this->turno('LEDESMA RAUL', '20111012', '5/6/2026', '09:40', 'Consultorios Externos', 'Clínica Médica', 'DRA. FICTICIA ROMERO', 'Galeno', '0012-6658', 'Consulta', '420101'),
            18000, 4500,
            numeroCobertura: $this->numero('880112', '20260605094010', 0, 'C'),
            numeroBono: '',
        ));

        // Pares con ESTADO distinto en cada fila: el unificado toma el de
        // mayor prioridad (ver payments.estado_priority).
        array_push($filas, ...$this->par(
            $this->turno('MOLINA CAROLINA', '20111013', '5/6/2026', '11:30', 'Diagnóstico por Imágenes', 'Radiología', 'DR. EJEMPLO PAZ', 'OSEP', '0013-2215', 'Radiografía de columna', '340105'),
            36000, 9000,
            numeroCobertura: $this->numero('880113', '20260605113021', 0, 'C'),
            numeroBono: $this->numero('880113', '20260605113021', 2, 'P'),
            estadoCobertura: 'ESTADO_FACTURADO',
            estadoBono: 'ESTADO_CONFIRMADO',
        ));
        array_push($filas, ...$this->par(
            $this->turno('NUÑEZ DIEGO', '20111014', '6/6/2026', '10:10', 'Consultorios Externos', 'Cardiología', 'DR. INVENTADO SOSA', 'Swiss Medical', '0014-7781', 'Electrocardiograma', '170101'),
            22000, 5000,
            numeroCobertura: $this->numero('880114', '20260606101044', 0, 'C'),
            numeroBono: $this->numero('880114', '20260606101044', 1, 'P'),
            estadoCobertura: 'ESTADO_NOCONFIRMADO',
            estadoBono: 'ESTADO_PREFACTURADO',
        ));

        // Filas sin duplicado: se conservan tal cual.
        $sueltas = [
            ['ORTIZ VALERIA', '20111015', '6/6/2026', '08:00', 'Consultorios Externos', 'Clínica Médica', 'DRA. PRUEBA LUNA', 'PAMI', '0015-3302', 'Consulta', '420101', 18000, 0, self::COBERTURA],
            ['PEREYRA ANDRES', '20111016', '6/6/2026', '09:15', 'Laboratorio', 'Bioquímica', 'DR. INVENTADO SOSA', 'OSEP', '0016-9940', 'Perfil lipídico', '660110', 15000, 0, self::COBERTURA],
            ['QUIROGA DANIELA', '20111017', '6/6/2026', '12:30', 'Consultorios Externos', 'Dermatología', 'DRA. FICTICIA ROMERO', 'Particular', '', 'Consulta especialista', '420201', 25000, 25000, self::BONO],
            ['RIOS FEDERICO', '20111018', '7/6/2026', '10:00', 'Diagnóstico por Imágenes', 'Ecografía', 'DR. EJEMPLO PAZ', 'Galeno', '0018-5517', 'Ecografía renal', '180110', 40000, 0, self::COBERTURA],
            ['SALINAS JULIETA', '20111019', '7/6/2026', '11:45', 'Consultorios Externos', 'Pediatría', 'DRA. PRUEBA LUNA', 'Particular', '', 'Consulta', '420101', 18000, 18000, self::BONO],
        ];

        foreach ($sueltas as $i => [$paciente, $dni, $fecha, $hora, $depto, $esp, $medico, $cob, $benef, $prest, $codigo, $precio, $copago, $tipo]) {
            $turno = compact('paciente', 'dni', 'fecha', 'hora', 'depto', 'esp', 'medico', 'cob', 'benef', 'prest', 'codigo');
            $timestamp = \DateTimeImmutable::createFromFormat('!j/n/Y H:i', "{$fecha} {$hora}")->format('YmdHis');
            $numero = $this->numero('88020'.$i, $timestamp, 7, $tipo === self::BONO ? 'P' : 'C');
            $total = $tipo === self::BONO ? $copago : $precio;
            $filas[] = $this->fila($turno, $numero, $precio, $copago, $total, $tipo);
        }

        // Grupos que no se pueden unificar solos y quedan para revisión.
        $turno = $this->turno('TORRES IGNACIO', '20111020', '8/6/2026', '09:00', 'Consultorios Externos', 'Traumatología', 'DRA. PRUEBA LUNA', 'OSDE', '0020-1123', 'Consulta especialista', '420201');
        $filas[] = $this->fila($turno, $this->numero('880301', '20260608090011', 0, 'C'), 25000, 0, 19000, self::COBERTURA);
        $filas[] = $this->fila($turno, $this->numero('880301', '20260608090314', 0, 'C'), 25000, 0, 19000, self::COBERTURA);
        $filas[] = $this->fila($turno, $this->numero('880301', '20260608090013', 0, 'P'), 6000, 6000, 6000, self::BONO);

        $turno = $this->turno('URQUIZA BEATRIZ', '20111021', '8/6/2026', '10:30', 'Laboratorio', 'Bioquímica', 'DR. INVENTADO SOSA', 'OSEP', '0021-4486', 'Hemograma completo', '660101');
        $filas[] = $this->fila($turno, $this->numero('880302', '20260608103005', 0, 'C'), 12000, 0, 9500, self::COBERTURA);
        $filas[] = $this->fila($turno, $this->numero('880302', '20260608103340', 0, 'C'), 12000, 0, 9500, self::COBERTURA);

        $turno = $this->turno('VEGA HORACIO', '20111022', '8/6/2026', '12:15', 'Consultorios Externos', 'Cardiología', 'DR. INVENTADO SOSA', 'Swiss Medical', '0022-8809', 'Consulta especialista', '420201');
        $filas[] = $this->fila($turno, $this->numero('880303', '20260608121520', 0, 'P'), 6000, 6000, 6000, self::BONO);
        $filas[] = $this->fila($turno, $this->numero('880303', '20260608121602', 0, 'P'), 6000, 6000, 6000, self::BONO);

        return $filas;
    }

    private function turno(string $paciente, string $dni, string $fecha, string $hora, string $depto, string $esp, string $medico, string $cob, string $benef, string $prest, string $codigo): array
    {
        return compact('paciente', 'dni', 'fecha', 'hora', 'depto', 'esp', 'medico', 'cob', 'benef', 'prest', 'codigo');
    }

    /**
     * Las dos filas del par: la de la obra social (cubre precio - copago)
     * y la del Bono a Persona (el copago que paga el paciente).
     */
    private function par(
        array $turno,
        int $precio,
        int $copago,
        string $numeroCobertura,
        string $numeroBono,
        string $estadoCobertura = 'ESTADO_CONFIRMADO',
        string $estadoBono = 'ESTADO_CONFIRMADO',
    ): array {
        return [
            $this->fila($turno, $numeroCobertura, $precio, 0, $precio - $copago, self::COBERTURA, $estadoCobertura),
            $this->fila($turno, $numeroBono, $copago, $copago, $copago, self::BONO, $estadoBono),
        ];
    }

    private function fila(array $t, string $numero, int $precio, int $copago, int $total, string $tipo, string $estado = 'ESTADO_CONFIRMADO'): array
    {
        return [
            $t['paciente'], $t['dni'], $t['fecha'], $t['hora'], $t['depto'], $t['esp'], $t['medico'],
            $t['cob'], $t['benef'], $numero, $t['prest'], $t['codigo'],
            1, $precio, $copago, $total, $estado, $tipo,
        ];
    }

    /**
     * NUMERO con el formato del sistema: <prefijo><YYYYMMDDHHMMSS><C|P|S>.
     */
    private function numero(string $base, string $timestamp, int $segundosDespues, string $sufijo): string
    {
        $fecha = \DateTimeImmutable::createFromFormat('YmdHis', $timestamp)->modify("+{$segundosDespues} seconds");

        return $base.$fecha->format('YmdHis').$sufijo;
    }
}
