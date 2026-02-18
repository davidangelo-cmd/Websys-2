<!DOCTYPE html>
<html>
<head>
    <title>Student Information System</title>
</head>
<body>
    <center>
    <h1>Student Information System</h1>
    <hr>
    @if($page == 'student')
        <h2>Student Profile Page</h2>
        <p><strong>Student ID:</strong> {{ $id }}</p>
        <p><strong>Student Name:</strong> {{ $name }}</p>
    @endif

    @if($page == 'course')
        <h2>Course Enrollment Page</h2>
        <p><strong>Course:</strong> {{ $course }}</p>
        <p><strong>Year Level:</strong> {{ $year }}</p>
    @endif

    @if($page == 'ojt')
        <h2>OJT Company Information Page</h2>
        <p><strong>Company Name:</strong> {{ $company }}</p>
        <p><strong>City:</strong> {{ $city }}</p>
        <p><strong>Allowance:</strong> {{ $allowance }}</p>
    @endif

    @if($page == 'event')
        <h2>Event Registration Page</h2>
        <p><strong>Event Name:</strong> {{ $event }}</p>
        <p><strong>Participant Name:</strong> {{ $participant }}</p>
        <p><strong>Year Level:</strong> {{ $year }}</p>
    @endif
</center>
</body>
</html>
