@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <header class="d-flex justify-content-between align-items-center">
        <h5 class="text-secondary p-3">Dashboard</h5>
        <img src="{{ asset('storage/'. auth()->user()->profileImage->image_path) }}" class="img-fluid rounded p-1 border" style="width: 50px; height: 50px;" alt="">
        </header>
        <div class="container">
            <div class="row g-3">

                <div class="col-md-4">
                    <div class="shadow-sm rounded p-4 bg-white">
                        <p class="mb-1">Total Tasks</p>
                        <h5 class="text-primary">{{ $taskCount }}</h5>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="shadow-sm rounded p-4 bg-white">
                        <p class="mb-1">Completed Tasks</p>
                        <h5 class="text-success">{{ $completedCount }}</h5>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="shadow-sm rounded p-4 bg-white">
                        <p class="mb-1">Pending Tasks</p>
                        <h5 class="text-warning">{{ $pendingCount }}</h5>
                    </div>
                </div>

            </div>

            <div class="mt-5">
                <h5>Productivity (Completed Tasks - Last 7 Days)</h5>
                <canvas id="productivityChart" height="100"></canvas>
            </div>
            <script>
                document.addEventListener("DOMContentLoaded", () => {
                    const ctx = document.getElementById('productivityChart');
                    if (ctx && window.Chart) {
                        new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: window.taskDates,
                                datasets: [{
                                    label: 'Completed Tasks',
                                    data: window.taskCounts,
                                    borderColor: 'rgb(75, 192, 192)',
                                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                    tension: 0.3
                                }]
                            },
                            options: {
                                responsive: true,
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        precision: 0
                                    }
                                }
                            }
                        });
                    }
                });
            </script>

        </div>
    </div>
@endsection