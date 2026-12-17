```html
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $fileName }}</title>

    <style>
        @page {
            margin: 30px 35px 40px 35px;
        }

        * {
            font-family: DejaVu Sans, sans-serif;
            box-sizing: border-box;
        }

        body {
            color: #333333;
            font-size: 11px;
            margin: 0;
        }

        /* Official Letterhead */
        .letterhead {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }

        .letterhead td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .logo {
            width: 90px;
            text-align: center;
        }

        .logo-placeholder {
            width: 75px;
            height: 75px;
            border: 1px dashed #94a3b8;
            color: #94a3b8;
            font-size: 9px;
            text-align: center;
            vertical-align: middle;
        }

        .organization {
            text-align: center;
            padding: 0 5px !important;
        }

        .organization-name {
            font-size: 15px;
            font-weight: bold;
            color: #172554;
            text-transform: uppercase;
            line-height: 1.5;
        }

        .organization-address {
            font-size: 10px;
            color: #334155;
            line-height: 1.7;
        }

        .letterhead-line {
            border: none;
            border-top: 3px solid #1e40af;
            border-bottom: 1px solid #1e40af;
            height: 5px;
            margin-top: 8px;
            margin-bottom: 20px;
        }

        /* Report Title */
        .report-title {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .report-description {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 15px;
        }

        .document-info {
            font-size: 9px;
            color: #64748b;
            text-align: right;
            margin-bottom: 10px;
        }

        /* Summary */
        .summary {
            background-color: #eff6ff;
            padding: 10px;
            margin-bottom: 15px;
            border-left: 3px solid #2563eb;
        }

        .summary-label {
            color: #64748b;
            font-size: 9px;
        }

        .summary-value {
            color: #1e40af;
            font-size: 14px;
            font-weight: bold;
        }

        /* Data Table */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
        }

        .data-table th {
            background-color: #1e40af;
            color: #ffffff;
            font-size: 10px;
            font-weight: bold;
            text-align: left;
            padding: 9px 7px;
            border: 1px solid #1e40af;
        }

        .data-table td {
            font-size: 10px;
            padding: 8px 7px;
            border: 1px solid #e2e8f0;
            color: #334155;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #94a3b8;
        }

        /* Footer */
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            color: #94a3b8;
            font-size: 9px;
            text-align: center;
        }
    </style>
</head>

<body>

    {{-- Official Letterhead --}}
    <table class="letterhead">
        <tr>
            {{-- Logo --}}
            <td width="18%" class="logo">
                <img src="{{ public_path('assets/img/ska.webp') }}" width="75" height="75" alt="SKA VALOR Logo">
            </td>

            {{-- Organization Information --}}
            <td width="82%" class="organization">

                <div class="organization-name">
                    SENTRU KOMUNITÁRIU APRENDIZAJEN
                    LAUTEM OAN RASIK (SKA VALOR)
                </div>

                <div class="organization-address">
                    <strong>POSTU ADMINISTRATIVU LOSPALOS, MUNISÍPIU LAUTÉM</strong>
                    <br>
                    Rua: Villa Antiga, Lospalos
                    <br>
                    No. Kontaktu: +670 75621094
                    <br>
                    E-mail: skavalorlautem@gmail.com
                </div>

            </td>
        </tr>
    </table>

    <hr class="letterhead-line">

    {{-- Report Information --}}
    <div class="report-title">
        {{ $fileName }}
    </div>

    <div class="document-info">
        Data Emisaun: {{ date('d-m-Y H:i') }}
    </div>

    <div class="report-description">
        Relatóriu Dadus Administrativu - SKA VALOR
    </div>

    {{-- Summary --}}
    <div class="summary">
        <span class="summary-label">TOTAL REGISTU</span>
        <br>
        <span class="summary-value">{{ count($rows) }}</span>
    </div>

    {{-- Data Table --}}
    <table class="data-table">
        <thead>
            <tr>
                @foreach ($columns as $column)
                    <th>
                        {{ $column->getLabel() }}
                    </th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($columns as $column)
                        <td>
                            {{ $row[$column->getName()] ?? '-' }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="no-data">
                        La iha dadus atu hatudu.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        Sentru Komunitáriu Aprendizajen Lautem Oan Rasik
        | SKA VALOR
    </div>

</body>

</html>
```
