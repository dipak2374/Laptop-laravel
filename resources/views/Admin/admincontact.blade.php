@include('Admin.AdminLayout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
         :root {
            --primary-green: #12c766;
            --primary-green-dark: #0ea85a;
            --primary-green-light: #f3fdfa;

            --text-black: #000000;
            --text-dark: #333333;
            --text-gray: #666666;
            --text-white: #ffffff;

            --bg-white: #ffffff;
            --bg-light: #12c766;

            --border-light: #eeeeee;

            --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.1);
        }        

        .admin-header{
            color: var(--primary-green-dark);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--primary-green-light);
            padding: 20px;
            border-radius: 16px;
            box-shadow: var(--shadow-soft);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--primary-green);
            color: var(--text-white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-info h4 {
            font-size: 20px;
            margin: 0;
        }

        .stat-info p {
            font-size: 13px;
            color: var(--text-gray);
            margin: 0;
        }

        .card h3 {
            margin-bottom: 15px;
            font-size: 18px;
            color: var(--primary-green-dark);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th, table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-light);
            text-align: left;
        }

        table th {
            background: var(--bg-light);
            color: var(--text-white);
            font-weight: 600;
        }

        table tr:hover {
            background: var(--primary-green-light);
        }

        .pagination {
            margin-top: 20px;
            justify-content: center;
        }

        .alert {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="admin-header">
            <h3>Contact Messages</h3>
        </div>
        <div class="content">
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-envelope"></i></div>
                    <div class="stat-info">
                        <h4>{{ $totalContacts }}</h4>
                        <p>Total Messages</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-user"></i></div>
                    <div class="stat-info">
                        <h4>{{ $uniqueEmails }}</h4>
                        <p>Unique Senders</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-calendar"></i></div>
                    <div class="stat-info">
                        <h4>{{ $recentContacts }}</h4>
                        <p>This Month</p>
                    </div>
                </div>
            </div>
    
            @if ($contacts->count() > 0)
                <div class="card">
                    <h3>All Contact Messages</h3>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($contacts as $contact)
                                    <tr>
                                        <td>{{ $contact->id }}</td>
                                        <td>{{ $contact->name }}</td>
                                        <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
                                        <td>{{ Str::limit($contact->message, 50) }}</td>
                                        <td>{{ $contact->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
    
                    <nav aria-label="Page navigation">
                        {{ $contacts->links() }}
                    </nav>
                </div>
            @else
                <div class="alert alert-info" role="alert">
                    <strong>No contacts found.</strong> There are currently no contact messages.
                </div>
            @endif
        </div>
    </div>
</body>
</html>
@include('Admin.AdminLayout.footer')