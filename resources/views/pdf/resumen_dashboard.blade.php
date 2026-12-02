@php
    $clp = fn ($v) => '$'.number_format(round((float) $v), 0, ',', '.');
    $income = (float) $kpis['total_income'];
    $expense = (float) $kpis['total_expense'];
    $net = (float) $kpis['net_balance'];
    $flowTotal = $income + $expense;
    $incomePct = $flowTotal > 0 ? round($income / $flowTotal * 100) : 100;
    $expensePct = 100 - $incomePct;

    $ts = $tribute_status['summary'];
    $tsTotal = max(1, (int) $ts['total_clubs']);
    $tsPct = round($ts['paid_count'] / $tsTotal * 100);

    $chart = $kpis['monthly_chart'];
    $chartMax = max(1, ...array_map(fn ($m) => max($m['income'], $m['expense']), $chart ?: [['income' => 1, 'expense' => 1]]));
    $chartIncome = array_sum(array_column($chart, 'income'));
    $chartExpense = array_sum(array_column($chart, 'expense'));

    $cat = $kpis['categories'];
    $arfa = $kpis['arfa_distribution'];
    $categoryRows = [
        ['Tributos mensuales', 'Cuota club + aporte selección', $cat['tributo']],
        ['Fondo solidario', 'Auxilio a clubes', $cat['fondo_solidario']],
        ['Inscripciones de jugadores', '100% Asociación', $cat['inscripcion']],
        ['Inscripción campeonato', 'Bases y torneos', $cat['inscripcion_campeonato']],
        ['Pases / transferencias', 'Cobrado '.$clp($cat['pase']).' · ARFA '.$clp($arfa['total_arfa_pases']).' · AFC '.$clp($arfa['total_afc_pases']), $cat['pase']],
        ['Apelaciones y multas', 'Tribunal de penas', $cat['apelacion'] + $cat['multa']],
        ['Otros ingresos', 'Donaciones, proyectos, auspicios', $cat['otro_ingreso']],
    ];
    $categoryTotal = array_sum(array_column($categoryRows, 2));
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen Financiero - {{ $periodTitle }}</title>
    <style>
        @page { margin: 26px 32px 40px 32px; }
        body { font-family: 'Helvetica', Arial, sans-serif; color: #0f172a; font-size: 9.5px; line-height: 1.35; }
        .section-title { background-color: #eff6ff; padding: 5px 9px; font-size: 9.5px; font-weight: bold; text-transform: uppercase; margin: 14px 0 7px 0; border-left: 4px solid #1e3a8a; color: #1e40af; }
        .kpi { border-radius: 6px; padding: 8px 9px; vertical-align: top; }
        .kpi-label { font-size: 7.5px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.4px; display: block; }
        .kpi-value { font-size: 14px; font-weight: bold; display: block; margin-top: 3px; }
        .kpi-sub { font-size: 7.5px; color: #475569; display: block; margin-top: 2px; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th { background-color: #1e3a8a; color: #ffffff; text-align: left; padding: 5px 6px; font-size: 8px; text-transform: uppercase; }
        .data-table td { padding: 4px 6px; border-bottom: 1px solid #e2e8f0; }
        .data-table tfoot td { border-top: 1.5px solid #1e3a8a; border-bottom: 1.5px solid #1e3a8a; background-color: #eff6ff; font-weight: bold; }
        .right, .data-table th.right { text-align: right; }
        .center { text-align: center; }
        .muted { color: #64748b; font-size: 8px; }
        .inc { color: #047857; font-weight: bold; }
        .exp { color: #b91c1c; font-weight: bold; }
        .bar-track { background-color: #f1f5f9; height: 6px; width: 100%; }
        .bar { height: 6px; }
        .badge { padding: 2px 6px; border-radius: 8px; font-size: 7.5px; font-weight: bold; }
        .footer { position: fixed; bottom: -26px; left: 0; right: 0; font-size: 7.5px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 4px; }
    </style>
</head>
<body>
    <div class="footer">
        <table style="width: 100%;"><tr>
            <td>{{ $institutional['association_name'] ?? 'Asociación de Fútbol Catemu' }} · Resumen financiero · {{ $periodTitle }}</td>
            <td class="right">Generado el {{ $generatedAt }}</td>
        </tr></table>
    </div>

    {{-- ENCABEZADO --}}
    <table style="width: 100%; border-bottom: 3px solid #1e3a8a; padding-bottom: 8px; margin-bottom: 12px;">
        <tr>
            <td style="width: 60px; vertical-align: middle;">
                @if(!empty($institutional['logo_url']))
                    <img src="{{ $institutional['logo_url'] }}" style="max-width: 55px; max-height: 55px;">
                @else
                    <div style="width: 48px; height: 48px; background: #1e3a8a; color: #ffffff; font-weight: bold; font-size: 16px; text-align: center; line-height: 48px; border-radius: 8px;">AFC</div>
                @endif
            </td>
            <td style="vertical-align: middle; padding-left: 8px;">
                <div style="font-size: 15px; font-weight: bold; color: #1e3a8a; text-transform: uppercase;">
                    {{ $institutional['association_name'] ?? 'ASOCIACIÓN DE FÚTBOL CATEMU' }}
                </div>
                <div style="font-size: 8.5px; color: #475569; margin-top: 2px; font-weight: bold;">
                    RUT: {{ $institutional['association_rut'] ?? '' }} · {{ $institutional['association_address'] ?? '' }}
                </div>
                <div style="font-size: 11px; font-weight: bold; margin-top: 3px; text-transform: uppercase;">
                    Resumen Financiero Ejecutivo
                </div>
            </td>
            <td style="width: 165px; text-align: right; vertical-align: middle;">
                <div style="background-color: #eff6ff; border: 1.5px solid #1e3a8a; border-radius: 8px; padding: 5px 8px; text-align: center;">
                    <span style="font-size: 7.5px; font-weight: bold; color: #1e40af; text-transform: uppercase; display: block;">Período</span>
                    <span style="font-size: 10.5px; font-weight: bold; color: #1e3a8a; display: block; margin-top: 1px;">{{ $periodTitle }}</span>
                </div>
            </td>
        </tr>
    </table>

    {{-- 1. INDICADORES PRINCIPALES --}}
    <div class="section-title" style="margin-top: 0;">1. Indicadores principales</div>
    <table style="width: 100%; border-collapse: separate; border-spacing: 5px 0; margin-left: -5px; width: 102%;">
        <tr>
            <td class="kpi" style="width: 25%; background-color: #eff6ff; border: 1.5px solid #3b82f6;">
                <span class="kpi-label" style="color: #1d4ed8;">Saldo disponible</span>
                <span class="kpi-value" style="color: {{ $net >= 0 ? '#1e40af' : '#b91c1c' }};">{{ $clp($net) }}</span>
                <span class="kpi-sub">Ingresos menos egresos del período</span>
            </td>
            <td class="kpi" style="width: 25%; background-color: #f0fdf4; border: 1.5px solid #10b981;">
                <span class="kpi-label" style="color: #047857;">Total ingresos</span>
                <span class="kpi-value" style="color: #059669;">{{ $clp($income) }}</span>
                <span class="kpi-sub">Tributos, pases, inscripciones y varios</span>
            </td>
            <td class="kpi" style="width: 25%; background-color: #fef2f2; border: 1.5px solid #ef4444;">
                <span class="kpi-label" style="color: #b91c1c;">Total egresos</span>
                <span class="kpi-value" style="color: #dc2626;">{{ $clp($expense) }}</span>
                <span class="kpi-sub">Salidas respaldadas con boleta</span>
            </td>
            <td class="kpi" style="width: 25%; background-color: #faf5ff; border: 1.5px solid #a855f7;">
                <span class="kpi-label" style="color: #7e22ce;">Tributos {{ $tribute_status['period_month'] }}</span>
                <span class="kpi-value" style="color: #6b21a8;">{{ $tsPct }}%</span>
                <span class="kpi-sub">{{ $ts['paid_count'] }} de {{ $ts['total_clubs'] }} clubes al día</span>
            </td>
        </tr>
    </table>

    {{-- Proporción ingresos / egresos --}}
    <table style="width: 100%; margin-top: 9px;">
        <tr>
            <td style="width: 26%; font-size: 8.5px; font-weight: bold;">Proporción ingresos / egresos</td>
            <td>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        @if($incomePct > 0)
                            <td style="width: {{ $incomePct }}%; background-color: #10b981; color: #fff; font-size: 7.5px; font-weight: bold; padding: 3px 5px;">Ingresos {{ $incomePct }}%</td>
                        @endif
                        @if($expensePct > 0)
                            <td style="width: {{ $expensePct }}%; background-color: #f43f5e; color: #fff; font-size: 7.5px; font-weight: bold; padding: 3px 5px; text-align: right;">Egresos {{ $expensePct }}%</td>
                        @endif
                    </tr>
                </table>
            </td>
            <td style="width: 24%; text-align: right; font-size: 8.5px; font-weight: bold; color: {{ $net >= 0 ? '#047857' : '#b91c1c' }};">
                {{ $net >= 0 ? 'Superávit' : 'Déficit' }}: {{ $clp(abs($net)) }}
            </td>
        </tr>
    </table>

    {{-- 2. FLUJO MENSUAL --}}
    <div class="section-title">2. Flujo de caja mensual · Temporada 2026</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 16%;">Mes</th>
                <th class="right" style="width: 15%;">Ingresos</th>
                <th class="right" style="width: 15%;">Egresos</th>
                <th class="right" style="width: 15%;">Neto</th>
                <th style="width: 39%;">Comparativo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($chart as $row)
                <tr>
                    <td><strong>{{ $row['month'] }}</strong></td>
                    <td class="right inc">+{{ $clp($row['income']) }}</td>
                    <td class="right exp">-{{ $clp($row['expense']) }}</td>
                    <td class="right" style="font-weight: bold; color: {{ $row['balance'] >= 0 ? '#1e40af' : '#b91c1c' }};">{{ $clp($row['balance']) }}</td>
                    <td>
                        <div class="bar-track" style="margin-bottom: 2px;"><div class="bar" style="width: {{ round($row['income'] / $chartMax * 100) }}%; background-color: #10b981;"></div></div>
                        <div class="bar-track"><div class="bar" style="width: {{ round($row['expense'] / $chartMax * 100) }}%; background-color: #f43f5e;"></div></div>
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td>Total temporada</td>
                <td class="right inc">+{{ $clp($chartIncome) }}</td>
                <td class="right exp">-{{ $clp($chartExpense) }}</td>
                <td class="right">{{ $clp($chartIncome - $chartExpense) }}</td>
                <td class="muted">Verde: ingresos · Rojo: egresos</td>
            </tr>
        </tfoot>
    </table>

    {{-- 3. RECAUDACIÓN POR CATEGORÍA --}}
    <div class="section-title">3. Recaudación por categoría</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 32%;">Categoría</th>
                <th style="width: 40%;">Detalle</th>
                <th class="right" style="width: 16%;">Monto</th>
                <th class="right" style="width: 12%;">% del total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categoryRows as [$label, $detail, $amount])
                <tr>
                    <td><strong>{{ $label }}</strong></td>
                    <td class="muted">{{ $detail }}</td>
                    <td class="right inc">{{ $clp($amount) }}</td>
                    <td class="right">{{ $categoryTotal > 0 ? round($amount / $categoryTotal * 100) : 0 }}%</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">Total recaudado por categorías</td>
                <td class="right inc">{{ $clp($categoryTotal) }}</td>
                <td class="right">100%</td>
            </tr>
        </tfoot>
    </table>

    {{-- 4. ARFA --}}
    <div class="section-title">4. Distribución ARFA V Región vs Asociación</div>
    <table style="width: 102%; margin-left: -5px; border-collapse: separate; border-spacing: 5px 0;">
        <tr>
            <td class="kpi" style="width: 33.3%; background-color: #fffbeb; border: 1.5px solid #f59e0b;">
                <span class="kpi-label" style="color: #92400e;">Corresponde a ARFA V Región</span>
                <span class="kpi-value" style="color: #78350f;">{{ $clp($arfa['total_arfa_overall']) }}</span>
                <span class="kpi-sub">Pases: {{ $clp($arfa['total_arfa_pases']) }} · Inscripciones: {{ $clp($arfa['total_arfa_inscripciones']) }}</span>
            </td>
            <td class="kpi" style="width: 33.3%; background-color: #f0fdf4; border: 1.5px solid #10b981;">
                <span class="kpi-label" style="color: #047857;">Queda para la Asociación</span>
                <span class="kpi-value" style="color: #065f46;">{{ $clp($arfa['total_afc_overall']) }}</span>
                <span class="kpi-sub">Margen pases: {{ $clp($arfa['total_afc_pases']) }} · Inscripciones: {{ $clp($arfa['total_afc_inscripciones']) }}</span>
            </td>
            @php $arfaBal = $kpis['arfa_balance']; @endphp
            <td class="kpi" style="width: 33.3%; background-color: {{ $arfaBal['pending'] > 0 ? '#fff1f2' : '#f8fafc' }}; border: 1.5px solid {{ $arfaBal['pending'] > 0 ? '#f43f5e' : '#cbd5e1' }};">
                <span class="kpi-label" style="color: {{ $arfaBal['pending'] > 0 ? '#9f1239' : '#475569' }};">Pendiente por pagar a ARFA</span>
                <span class="kpi-value" style="color: {{ $arfaBal['pending'] > 0 ? '#be123c' : '#334155' }};">{{ $clp($arfaBal['pending']) }}</span>
                <span class="kpi-sub">Acumulado · Corresponde: {{ $clp($arfaBal['owed']) }} · Pagado: {{ $clp($arfaBal['paid']) }}</span>
            </td>
        </tr>
    </table>

    {{-- FIRMAS --}}
    <table style="width: 100%; margin-top: 45px; text-align: center; page-break-inside: avoid;">
        <tr>
            <td style="width: 50%; padding: 0 30px;">
                <div style="border-top: 1.5px solid #1e3a8a; margin-bottom: 4px;"></div>
                <strong style="text-transform: uppercase; font-size: 9px;">{{ $institutional['treasurer_name'] ?? 'Tesorero General' }}</strong><br>
                <span class="muted">Tesorero General</span>
            </td>
            <td style="width: 50%; padding: 0 30px;">
                <div style="border-top: 1.5px solid #1e3a8a; margin-bottom: 4px;"></div>
                <strong style="text-transform: uppercase; font-size: 9px;">{{ $institutional['president_name'] ?? 'Presidente General' }}</strong><br>
                <span class="muted">Presidente General</span>
            </td>
        </tr>
    </table>
</body>
</html>
