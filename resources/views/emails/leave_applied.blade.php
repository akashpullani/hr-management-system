<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Leave Request</title>
</head>

<body style="font-family: Arial, Helvetica, sans-serif; background-color:#f4f4f4; padding:20px;">

    <div style="max-width:650px; margin:auto; background:#ffffff; border-radius:8px; padding:25px;">

        <h2 style="color:#2c3e50;">
            New Leave Request Submitted
        </h2>

        <p>Dear HR,</p>

        <p>
            A new leave request has been submitted by an employee.
            Please review the details below.
        </p>

        <table style="width:100%; border-collapse:collapse;">

            <tr>
                <td><strong>Employee Name</strong></td>
                <td>{{ $leave->employee_name }}</td>
            </tr>

            <tr>
                <td><strong>Employee Code</strong></td>
                <td>{{ $leave->employee_code }}</td>
            </tr>

            <tr>
                <td><strong>Leave Type</strong></td>
                <td>{{ $leave->leave_type }}</td>
            </tr>

            <tr>
                <td><strong>Start Date</strong></td>
                <td>{{ $leave->start_date }}</td>
            </tr>

            <tr>
                <td><strong>End Date</strong></td>
                <td>{{ $leave->end_date }}</td>
            </tr>

            <tr>
                <td><strong>Total Leave Days</strong></td>
                <td>{{ $leave->total_leave_days }}</td>
            </tr>

            <tr>
                <td><strong>Reason</strong></td>
                <td>{{ $leave->reason }}</td>
            </tr>

        </table>

        <br>

        <p>
            Please log in to the Employee Management System
            to approve or reject this request.
        </p>

        <hr>

        <p style="font-size:12px; color:#777;">
            Employee Management System
        </p>

    </div>

</body>

</html>