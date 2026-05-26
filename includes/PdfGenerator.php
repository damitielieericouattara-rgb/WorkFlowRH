<?php
declare(strict_types=1);

/**
 * Générateur PDF minimal sans dépendance externe (HTML → impression PDF via navigateur + export fichier HTML)
 * Pour fiches de paie et contrats - format HTML téléchargeable, compatible XAMPP
 */
class PdfGenerator
{
    public static function payslip(array $payroll, array $company): string
    {
        $months = months_list();
        $monthName = $months[(int) $payroll['period_month']] ?? '';
        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Fiche de paie</title>
        <style>
        body{font-family:Arial,sans-serif;margin:40px;color:#111}
        .header{display:flex;justify-content:space-between;border-bottom:2px solid #2563eb;padding-bottom:20px;margin-bottom:30px}
        .logo{font-size:24px;font-weight:bold;color:#2563eb}
        table{width:100%;border-collapse:collapse;margin:20px 0}
        th,td{padding:10px;border:1px solid #e5e7eb;text-align:left}
        th{background:#f3f4f6}
        .total{font-size:18px;font-weight:bold;color:#2563eb}
        .footer{margin-top:40px;font-size:12px;color:#6b7280;text-align:center}
        @media print{body{margin:0}}
        </style></head><body>';
        $html .= '<div class="header"><div class="logo">' . Security::escape($company['name']) . '</div>';
        $html .= '<div><strong>FICHE DE PAIE</strong><br>' . $monthName . ' ' . $payroll['period_year'] . '</div></div>';
        $html .= '<p><strong>' . Security::escape($payroll['first_name'] . ' ' . $payroll['last_name']) . '</strong><br>';
        $html .= 'Matricule: ' . Security::escape($payroll['employee_number'] ?? '-') . '<br>';
        $html .= 'CNPS: ' . Security::escape($payroll['cnps_number'] ?? '-') . '</p>';
        $html .= '<table><tr><th>Libellé</th><th>Montant (XOF)</th></tr>';
        $html .= '<tr><td>Salaire de base</td><td>' . number_format((float)$payroll['base_salary'], 0, ',', ' ') . '</td></tr>';
        $html .= '<tr><td>Heures supplémentaires (' . $payroll['overtime_hours'] . 'h)</td><td>' . number_format((float)$payroll['overtime_amount'], 0, ',', ' ') . '</td></tr>';
        $html .= '<tr><td>Primes</td><td>' . number_format((float)$payroll['bonuses'], 0, ',', ' ') . '</td></tr>';
        $html .= '<tr><td><strong>Salaire brut</strong></td><td><strong>' . number_format((float)$payroll['gross_salary'], 0, ',', ' ') . '</strong></td></tr>';
        $html .= '<tr><td>CNPS</td><td>-' . number_format((float)$payroll['cnps_amount'], 0, ',', ' ') . '</td></tr>';
        $html .= '<tr><td>Impôts</td><td>-' . number_format((float)$payroll['tax_amount'], 0, ',', ' ') . '</td></tr>';
        $html .= '<tr><td>Retenues diverses</td><td>-' . number_format((float)$payroll['deductions'], 0, ',', ' ') . '</td></tr>';
        $html .= '<tr><td class="total">NET À PAYER</td><td class="total">' . number_format((float)$payroll['net_salary'], 0, ',', ' ') . ' XOF</td></tr>';
        $html .= '</table>';
        $html .= '<p>Jours travaillés: ' . $payroll['worked_days'] . '</p>';
        $html .= '<div class="footer">' . Security::escape($company['address']) . ' — Document confidentiel — ' . date('d/m/Y') . '</div>';
        $html .= '<script>window.onload=function(){window.print()}</script></body></html>';
        return $html;
    }

    public static function savePayslipHtml(int $payrollId, string $html): string
    {
        $dir = app_config('paths')['payslips'];
        $filename = 'payslip_' . $payrollId . '_' . time() . '.html';
        file_put_contents($dir . '/' . $filename, $html);
        Database::update('payrolls', ['pdf_path' => $filename], 'id = ?', [$payrollId]);
        return $filename;
    }

    public static function leaveDocument(array $leave): string
    {
        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Autorisation congé</title>
        <style>body{font-family:Arial;margin:50px}h1{color:#2563eb}</style></head><body>';
        $html .= '<h1>AUTORISATION DE CONGÉ</h1>';
        $html .= '<p>Nous autorisons <strong>' . Security::escape($leave['first_name'] . ' ' . $leave['last_name']) . '</strong></p>';
        $html .= '<p>Type: ' . Security::escape($leave['leave_type_name']) . '</p>';
        $html .= '<p>Période: du ' . format_date($leave['start_date']) . ' au ' . format_date($leave['end_date']) . ' (' . $leave['days_count'] . ' jours)</p>';
        $html .= '<p>Statut: Approuvé</p><br><br><p>Signature RH: _______________</p>';
        $html .= '<script>window.onload=function(){window.print()}</script></body></html>';
        return $html;
    }
}
