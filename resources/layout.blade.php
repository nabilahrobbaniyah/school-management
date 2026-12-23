<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>SchoolHub</title>
    <style>
        body {
            font: 16px Arial;
            background: #f4f6fb;
            margin: 0;
            color: #172033
        }

        .nav {
            background: #172554;
            color: white;
            padding: 18px 8%
        }

        .wrap {
            max-width: 1000px;
            margin: 32px auto;
            background: white;
            padding: 28px;
            border-radius: 14px
        }

        a,
        button {
            background: #2563eb;
            color: white;
            padding: 9px 14px;
            border: 0;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer
        }

        input {
            padding: 10px;
            border: 1px solid #ccd2df;
            border-radius: 7px;
            margin: 5px
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px
        }

        td,
        th {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left
        }

        .muted {
            color: #64748b
        }

        .danger {
            background: #dc2626
        }
    </style>
</head>

<body>
    <div class="nav"><b>SchoolHub</b>　<a href="/">Dashboard</a>　<a href="/students">Students</a></div>
    <main class="wrap">@if(session('ok'))<p>{{session('ok')}}</p>@endif @if($errors->any())<p style="color:red">{{ $errors->first() }}</p>@endif @yield('content')</main>
</body>

</html>