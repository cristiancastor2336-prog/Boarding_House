<?php
session_start();
include('admin-php/conn.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin' || !isset($_SESSION['admin_id'])) {
    header("Location: tenant_login.php");
    exit();
}
include('admin-php/admin_dashboard_func.php')
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Dashboard</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="admin-style/admin_dashboard.css?=v1.0">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <header>
        <div class="logo">
            <p style="font-family: cursive; color: #007bff;">LILY LUXURY</p>
        </div>
        <div class="user-profile">
            <div class="user-avatar">
                A
            </div>
            <div class="user-info">
                <span class="user-role">Admin</span>
            </div>
        </div>
    </header>

    <aside class="sidebar">
        <ul class="menu">
            <li>
                <a href="admin_dashboard.php" class="active">
                    <i class="fi fi-tr-house-window"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="accept_property.php">
                    <i class="fi fi-tr-bars-sort"></i>
                    Listing Requests
                </a>
            </li>
            <li>
                <a href="member.php">
                    <i class="fi fi-tr-users-alt"></i>
                    Members
                </a>
            </li>
            <li>
                <a href="cash_in.php">
                    <i class="fi fi-tr-deposit"></i>
                    Cash in
                </a>
            </li>
            <li>
                <a href="admin_review.php">
                    <i class="fi fi-tr-feedback"></i>
                    Review
                </a>
            </li>
        </ul>
        <a style="text-decoration: none; bottom: 0px; position: absolute;" href="../logout.php" class="logout-btn">
            <i class="fi fi-tr-user-logout"></i>
            Logout
        </a>
    </aside>

    <section class="content mt-4">
        <h2>Hello, Admin!</h2>
        
        <div class="stats-cards">
            <div class="stat-card total-income-card">
               
                <div class="income-amount">₱<?php echo number_format($totalIncome, 2); ?></div>
                <div class="stat-label">Total Income</div>
            </div>
            
            <div class="stat-card total-properties-card">
                
                <div class="stat-value"><?php echo $totalProperties; ?></div>
                <div class="stat-label">Total Properties</div>
            </div>
            
            <div class="stat-card total-tenants-card">
               
                <div class="stat-value"><?php echo $totalTenants; ?></div>
                <div class="stat-label">Total Tenants</div>
            </div>
            
            <div class="stat-card total-landlords-card">
               
                <div class="stat-value"><?php echo $totalLandlords; ?></div>
                <div class="stat-label">Total Landlords</div>
            </div>
        </div>

        <div class="chart-container">
            <div class="chart-header">
                <h3 style="text-align: center;" class="chart-title">Total Income all Income</h3>
            </div>
            <div class="chart-wrapper">
                <canvas id="incomeChart"></canvas>
            </div>
            <div class="chart-legend">
                <div class="legend-item">
                    <div class="legend-color" style="background-color: rgba(54, 162, 235, 0.7);"></div>
                    <span>Monthly Income</span>
                </div>
            </div>
        </div>
        
    </section>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartLabels = <?php echo json_encode($chartLabels); ?>;
            const chartData = <?php echo json_encode($chartData); ?>;
            
            const ctx = document.getElementById('incomeChart').getContext('2d');
            const incomeChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartLabels,
                    datasets: [
                        {
                            label: 'Monthly Income',
                            data: chartData,
                            backgroundColor: 'rgba(54, 162, 235, 0.7)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1,
                            borderRadius: 6,
                            hoverBackgroundColor: 'rgba(54, 162, 235, 0.9)',
                            hoverBorderColor: 'rgba(54, 162, 235, 1)',
                            hoverBorderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                boxWidth: 12,
                                padding: 15,
                                usePointStyle: true,
                                pointStyle: 'rectRounded'
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Income: ₱' + context.parsed.y.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                                }
                            },
                            backgroundColor: 'rgba(0, 0, 0, 0.7)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            borderColor: 'rgba(54, 162, 235, 0.5)',
                            borderWidth: 1,
                            cornerRadius: 6
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            title: {
                                display: true,
                                text: 'Month',
                                color: '#6c757d',
                                font: {
                                    weight: 'bold',
                                    size: 12
                                },
                                padding: {top: 10}
                            },
                            ticks: {
                                color: '#6c757d',
                                font: {
                                    size: 11
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                drawBorder: false
                            },
                            title: {
                                display: true,
                                text: 'Amount (₱)',
                                color: '#6c757d',
                                font: {
                                    weight: 'bold',
                                    size: 12
                                },
                                padding: {bottom: 10}
                            },
                            ticks: {
                                color: '#6c757d',
                                font: {
                                    size: 11
                                },
                                callback: function(value) {
                                    if (value >= 1000000) {
                                        return '₱' + (value / 1000000).toFixed(1) + 'M';
                                    } else if (value >= 1000) {
                                        return '₱' + (value / 1000).toFixed(0) + 'K';
                                    }
                                    return '₱' + value.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                                }
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    elements: {
                        bar: {
                            borderWidth: 0,
                            borderRadius: 8
                        }
                    },
                    animation: {
                        duration: 1000,
                        easing: 'easeOutQuart'
                    },
                    hover: {
                        mode: 'nearest',
                        intersect: true
                    }
                }
            });

            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-1px)';
                    this.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.15)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.08)';
                });
            });
        });
    </script>
</body>

</html>