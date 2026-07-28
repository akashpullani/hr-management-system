<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Leave Rejected</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;">

<div style="max-width:650px; margin:auto; background:white; padding:25px; border-radius:8px;">

<h2 style="color:red;">
    Leave Request Rejected
</h2>

<p>Dear {{ $leave->employee_name }},</p>

<p>
We regret to inform you that your leave request has been
<strong>rejected</strong>.
</p>

<table style="width:100%; border-collapse: collapse;">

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
<td><strong>Total Days</strong></td>
<td>{{ $leave->total_leave_days }}</td>
</tr>

<tr>
<td><strong>Reason</strong></td>
<td>{{ $leave->rejection_reason }}</td>
</tr>

</table>

<br>

<p>
If you have any questions, please contact HR.
</p>

<hr>

<p style="font-size:12px;">
Employee Management System
</p>

</div>

</body>

</html>