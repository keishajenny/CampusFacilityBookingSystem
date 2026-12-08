
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Campus Facility Booking</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
        }

        header {
            background: #1e3a8a;
            color: white;
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        header h1 {
            font-size: 20px;
        }

        .logout {
            background: white;
            color: #1e3a8a;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        main {
            max-width: 1100px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h2 {
            margin-bottom: 10px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            max-width: 450px;
        }

        .card h3 {
            margin-bottom: 12px;
        }

        .card p {
            color: #64748b;
            margin-bottom: 22px;
            line-height: 1.5;
        }

        .button {
            display: inline-block;
            background: #1e40af;
            color: white;
            padding: 11px 18px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <header>
        <h1>Campus Facility Booking System</h1>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout" type="submit">Logout</button>
        </form>
    </header>

    <main>
        <section class="welcome">
            <h2>Welcome, {{ auth()->user()->name }}!</h2>
            <p>You are logged in as an Administrator.</p>
        </section>

        <section class="card">
            <h3>User Management</h3>
            <p>
                Create, view, update, and manage student
                and administrator accounts.
            </p>

            <a href="{{ route('users.index') }}" class="button">
                Manage Users
            </a>
        </section>
    </main>

</body>
</html>
