<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Official Examination Report - {{ $user->getFullNameAttribute() }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11px; color: #000; }
        .container { width: 100%; padding: 0 30px; }
        .header-table { width: 100%; margin-bottom: 20px; border: none; }
        .header-table td { vertical-align: top; width: 50%; line-height: 1.4; }
        .address-right { text-align: right; }
        .logo-container { text-align: center; margin: 20px 0; }
        .logo-container img { width: 130px; }
        .main-title { text-align: center; font-weight: bold; font-size: 14px; margin-bottom: 5px; }
        .sub-title { text-align: center; font-weight: bold; font-size: 12px; margin-bottom: 25px; text-decoration: underline; }
        .letter-body { margin-bottom: 15px; line-height: 1.6; text-align: justify; }
        .results-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 10px; }
        .results-table th, .results-table td { border: 1px solid #000; padding: 7px; text-align: left; }
        .results-table th { font-weight: bold; background-color: #efefef; }
        .footer-note { margin-top: 25px; line-height: 1.5; }
        .signature { margin-top: 40px; }
        .bold { font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">

        <table class="header-table">
            <tr>
                <td>
                    <span class="bold">TELEPHONE:</span> 01478000<br>
                    <span class="bold">FAX:</span> 01 478 220<br>
                    <span class="bold">Date:</span> {{ date('jS F Y') }}<br>
                    
                    @if($user->gender == 'Female')
                        Ms {{ strtoupper($user->getFullNameAttribute()) }}<br>
                    @else
                        Mr {{ strtoupper($user->getFullNameAttribute()) }}<br>
                    @endif

                    {{ $user->student_id }}<br>
                    C/O MUST
                </td>
                <td class="address-right">
                    <span class="bold">Malawi University of Science and<br>
                    Technology</span><br>
                    P.O. Box 5196, Limbe<br>
                    Malawi
                </td>
            </tr>
        </table>

        <div class="logo-container">
            <img src="{{ public_path('img/must_logo.png') }}" alt="MUST Logo">
        </div>

        {{-- =================================================== --}}
        {{-- ==           UPDATED SALUTATION (FULL NAME)        == --}}
        {{-- =================================================== --}}
        <p class="letter-body">Dear 
            @if($user->gender == 'Female')
                Ms
            @else
                Mr
            @endif
            {{ strtoupper($user->getFullNameAttribute()) }},
        </p>
        {{-- =================================================== --}}

        <p class="main-title">CONFIDENTIAL</p>
        <p class="sub-title">EXAMINATION REPORT</p>

        <p class="letter-body">{{ $letterBody }}</p>

        <table class="results-table">
            <thead>
                <tr>
                    <th style="width: 30px;">No.</th>
                    <th>Academic Period</th>
                    <th style="width: 100px;">Module Code</th>
                    <th>Module Name</th>
                    <th style="width: 50px;">Grade</th>
                    <th style="width: 50px;">Class</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grades as $grade)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $grade->academic_year }} Sem {{ $grade->semester }}</td>
                    <td>{{ $grade->module->code }}</td>
                    <td>{{ $grade->module->name }}</td>
                    <td style="text-align: center;">{{ $grade->score }}</td>
                    <td style="text-align: center;">{{ $grade->class }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center;">No results available.</td>
                </tr>
                @endforelse
            </tbody>
            @if($grades->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="4" class="bold" style="text-align: right;">Overall Average</td>
                    <td class="bold" style="text-align: center;">{{ $averageScore }}</td>
                    <td class="bold" style="text-align: center;">{{ $averageClass }}</td>
                </tr>
            </tfoot>
            @endif
        </table>

        <p class="footer-note">{{ $footerNote }}</p>

        @if(!empty($closingRemark))
            <p>{{ $closingRemark }}</p>
        @endif

        <div class="signature">
            <p>Yours Faithfully</p>
            <br><br><br>
            <p class="bold">The Registrar</p>
        </div>

    </div>
</body>
</html>