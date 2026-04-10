<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Clinic Dashboard</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|fraunces:600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="clinic-dashboard-shell">
        <main class="clinic-dashboard">
            <header class="clinic-topbar">
                <div>
                    <p class="clinic-kicker">Clinic overview</p>
                    <h1>Hello, {{ auth()->user()->name }}.</h1>
                    <p class="clinic-copy">
                        Manage appointments, prescriptions, sales, and inventory from one place.
                    </p>
                </div>

                <div class="clinic-topbar-actions">
                    <div class="clinic-total-sales">
                        <span>Total Sales</span>
                        <strong>P {{ $totalSales }}</strong>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="clinic-button clinic-button-secondary">Log Out</button>
                    </form>
                </div>
            </header>

            <section class="clinic-stats-grid">
                @foreach ($stats as $stat)
                    <article class="clinic-stat-card">
                        <span>{{ $stat['label'] }}</span>
                        <strong>{{ $stat['value'] }}</strong>
                        <p>{{ $stat['hint'] }}</p>
                    </article>
                @endforeach
            </section>

            <section class="clinic-content-grid">
                <article class="clinic-surface-card">
                    <div class="clinic-section-heading">
                        <div>
                            <p class="clinic-kicker">Recent activity</p>
                            <h2>Latest pharmacy sales</h2>
                        </div>
                    </div>

                    <div class="clinic-table-wrap">
                        <table class="clinic-table">
                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Staff</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentSales as $sale)
                                    <tr>
                                        <td>{{ $sale->patient?->user?->name ?? 'Unknown' }}</td>
                                        <td>{{ $sale->staff?->user?->name ?? 'Unknown' }}</td>
                                        <td>{{ $sale->sale_date?->format('M d, Y h:i A') }}</td>
                                        <td>P {{ number_format((float) $sale->total_amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">No sales recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </article>

                <aside class="clinic-surface-card clinic-side-panel">
                    <div class="clinic-section-heading">
                        <div>
                            <p class="clinic-kicker">Quick pointers</p>
                            <h2>What to check today</h2>
                        </div>
                    </div>

                    <ul class="clinic-checklist">
                        <li>Confirm today’s appointments before opening clinic hours.</li>
                        <li>Review medicines nearing low stock and restock early.</li>
                        <li>Validate pending prescriptions before pharmacy release.</li>
                        <li>Track end-of-day sales totals against dispensed items.</li>
                    </ul>
                </aside>
            </section>
        </main>
    </body>
</html>
