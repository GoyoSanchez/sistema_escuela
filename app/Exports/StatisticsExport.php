<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class StatisticsExport implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        Carbon::setLocale('es');
        $rows = [];

        // 1. Resumen
        $rows[] = ['RESUMEN GENERAL'];
        $rows[] = ['Indicador', 'Total', 'Activos', 'Inactivos'];
        $rows[] = ['Estudiantes', $this->data['totalEstudiantes'], $this->data['estudiantesActivos'], $this->data['estudiantesInactivos']];
        $rows[] = ['Personal', $this->data['totalPersonal'], $this->data['personalActivo'], $this->data['personalInactivo']];
        $rows[] = ['Carnets', $this->data['totalCarnets'], $this->data['carnetsActivos'], $this->data['carnetsInactivos']];
        $rows[] = [];

        // 2. Estudiantes por Grado
        $rows[] = ['ESTUDIANTES POR GRADO'];
        $rows[] = ['Grado', 'Total'];
        foreach ($this->data['grados'] as $index => $grado) {
            $rows[] = [$grado, $this->data['cantidadPorGrado'][$index] ?? 0];
        }
        $rows[] = [];

        // 3. Personal por Cargo
        $rows[] = ['PERSONAL POR CARGO'];
        $rows[] = ['Cargo', 'Total'];
        foreach ($this->data['cargos'] as $index => $cargo) {
            $rows[] = [$cargo, $this->data['cantidadPorCargo'][$index] ?? 0];
        }
        $rows[] = [];

        // 4. Carnets por Mes
        $rows[] = ['CARNETS POR MES (Filtro: ' . $this->data['fechaInicio'] . ' - ' . $this->data['fechaFin'] . ')'];
        $rows[] = ['Mes', 'Total'];
        foreach ($this->data['carnetsPorMesRaw'] as $item) {
            $mesLabel = Carbon::create($item->año, $item->mes, 1)->translatedFormat('M Y');
            $rows[] = [$mesLabel, $item->total];
        }
        $rows[] = [];

        // 5. Evolución de Estudiantes
        $rows[] = ['EVOLUCIÓN DE ESTUDIANTES (Últimos 12 meses)'];
        $rows[] = ['Mes', 'Nuevos estudiantes'];
        foreach ($this->data['evolucionEstudiantesRaw'] as $item) {
            $mesLabel = Carbon::create($item->año, $item->mes, 1)->translatedFormat('M Y');
            $rows[] = [$mesLabel, $item->total];
        }
        $rows[] = [];

        // 6. Estudiantes por Género
        $rows[] = ['ESTUDIANTES POR GÉNERO'];
        $rows[] = ['Género', 'Total'];
        foreach ($this->data['generos'] as $index => $genero) {
            $rows[] = [$genero, $this->data['cantidadPorGenero'][$index] ?? 0];
        }
        $rows[] = [];

        // 7. Personal por Estado
        $rows[] = ['PERSONAL POR ESTADO'];
        $rows[] = ['Estado', 'Total'];
        foreach ($this->data['personalEstados'] as $estado => $total) {
            $rows[] = [$estado, $total];
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Estadísticas';
    }

    public function shouldAutoSize(): bool
    {
        return true;
    }

    public function styles(Worksheet $sheet)
    {
        // Aplicar negrita a las filas de título
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A7')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A13')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A19')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A25')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A31')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A37')->getFont()->setBold(true)->setSize(12);

        // Encabezados de tablas
        $sheet->getStyle('A2:B2')->getFont()->setBold(true);
        $sheet->getStyle('A8:B8')->getFont()->setBold(true);
        $sheet->getStyle('A14:B14')->getFont()->setBold(true);
        $sheet->getStyle('A20:B20')->getFont()->setBold(true);
        $sheet->getStyle('A26:B26')->getFont()->setBold(true);
        $sheet->getStyle('A32:B32')->getFont()->setBold(true);
        $sheet->getStyle('A38:B38')->getFont()->setBold(true);

        return $sheet;
    }
}