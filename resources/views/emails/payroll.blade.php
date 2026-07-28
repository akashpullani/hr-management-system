<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

</head>

<body>

    <h2>Hello {{ $payroll->full_name }},</h2>

    <p>

        Your payroll for
        <strong>

            {{ sprintf('%02d', $payroll->month) }}/{{ $payroll->year }}

        </strong>

        has been generated successfully.

    </p>

    <table cellpadding="6">

        <tr>

            <td><strong>Employee Code</strong></td>

            <td>{{ $payroll->employee_code }}</td>

        </tr>

        <tr>

            <td><strong>Gross Salary</strong></td>

            <td>₹{{ number_format($payroll->monthly_salary, 2) }}</td>

        </tr>

        <tr>

            <td><strong>Net Salary</strong></td>

            <td>₹{{ number_format($payroll->net_salary, 2) }}</td>

        </tr>

        <tr>

            <td><strong>Working Days</strong></td>

            <td>{{ $payroll->working_days }}</td>

        </tr>

        <tr>

            <td><strong>Paid Leave</strong></td>

            <td>{{ $payroll->paid_leave_days }}</td>

        </tr>

        <tr>

            <td><strong>Unpaid Leave</strong></td>

            <td>{{ $payroll->unpaid_leave_days }}</td>

        </tr>

        <tr>

            <td><strong>Deduction</strong></td>

            <td>₹{{ number_format($payroll->deduction, 2) }}</td>

        </tr>

    </table>

    <br>

    <p>

        Your salary slip is attached as an Excel file.

    </p>

    <br>

    <p>

        Regards,

        <br>

        HR Department

    </p>

</body>

</html>