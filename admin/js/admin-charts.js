// Admin Charts JavaScript

document.addEventListener('DOMContentLoaded', function() {
    const chartColors = {
        primary: '#558b2f',
        secondary: '#689f38',
        success: '#7cb342',
        danger: '#d32f2f',
        warning: '#f57c00',
        info: '#0288d1',
        purple: '#7b1fa2',
        pink: '#c2185b',
        teal: '#00897b',
        orange: '#ef6c00'
    };

    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#c5e1a5',
                    padding: 15,
                    font: { size: 12 }
                }
            },
            tooltip: {
                backgroundColor: 'rgba(26, 58, 26, 0.95)',
                titleColor: '#c5e1a5',
                bodyColor: '#aed581',
                borderColor: '#8bc34a',
                borderWidth: 1,
                padding: 12,
                cornerRadius: 8
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(139, 195, 74, 0.1)'
                },
                ticks: {
                    color: '#aed581'
                }
            },
            x: {
                grid: {
                    color: 'rgba(139, 195, 74, 0.1)'
                },
                ticks: {
                    color: '#aed581'
                }
            }
        }
    };

    // User Statistics Chart
    const userStatsCtx = document.getElementById('userStatsChart');
    if (userStatsCtx) {
        fetch('api/get-user-stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error loading user stats:', data.error);
                    return;
                }
                new Chart(userStatsCtx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Pengguna Aktif',
                            data: data.activeUsers,
                            borderColor: chartColors.primary,
                            backgroundColor: 'rgba(85, 139, 47, 0.2)',
                            tension: 0.4,
                            fill: true,
                            borderWidth: 3,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        }, {
                            label: 'Pengguna Baru',
                            data: data.newUsers,
                            borderColor: chartColors.success,
                            backgroundColor: 'rgba(124, 179, 66, 0.2)',
                            tension: 0.4,
                            fill: true,
                            borderWidth: 3,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        }]
                    },
                    options: chartOptions
                });
            });
    }

    // Game Popularity Chart
    const gamePopularityCtx = document.getElementById('gamePopularityChart');
    if (gamePopularityCtx) {
        fetch('api/get-game-stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error loading game stats:', data.error);
                    return;
                }
                new Chart(gamePopularityCtx, {
                    type: 'doughnut',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            data: data.values,
                            backgroundColor: [
                                chartColors.primary,
                                chartColors.success,
                                chartColors.warning,
                                chartColors.danger,
                                chartColors.purple,
                                chartColors.info
                            ],
                            borderWidth: 3,
                            borderColor: 'rgba(26, 58, 26, 0.8)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#c5e1a5',
                                    padding: 15,
                                    font: { size: 12 }
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(26, 58, 26, 0.95)',
                                titleColor: '#c5e1a5',
                                bodyColor: '#aed581',
                                borderColor: '#8bc34a',
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 8
                            }
                        }
                    }
                });
            });
    }

    // Daily Activity Chart
    const dailyActivityCtx = document.getElementById('dailyActivityChart');
    if (dailyActivityCtx) {
        fetch('api/get-daily-activity.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error loading daily activity:', data.error);
                    return;
                }
                new Chart(dailyActivityCtx, {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Total Aktivitas',
                            data: data.values,
                            backgroundColor: 'rgba(85, 139, 47, 0.8)',
                            borderColor: chartColors.primary,
                            borderWidth: 2,
                            borderRadius: 8
                        }]
                    },
                    options: chartOptions
                });
            });
    }

    // User Growth Chart
    const userGrowthCtx = document.getElementById('userGrowthChart');
    if (userGrowthCtx) {
        fetch('api/get-user-growth.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error loading user growth:', data.error);
                    return;
                }
                new Chart(userGrowthCtx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Total Pengguna',
                            data: data.values,
                            borderColor: chartColors.info,
                            backgroundColor: 'rgba(2, 136, 209, 0.2)',
                            tension: 0.4,
                            fill: true,
                            borderWidth: 3,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        }]
                    },
                    options: chartOptions
                });
            });
    }

    // Achievement Chart
    const achievementCtx = document.getElementById('achievementChart');
    if (achievementCtx) {
        fetch('api/get-achievement-stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error loading achievement stats:', data.error);
                    return;
                }
                new Chart(achievementCtx, {
                    type: 'polarArea',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            data: data.values,
                            backgroundColor: [
                                'rgba(85, 139, 47, 0.7)',
                                'rgba(124, 179, 66, 0.7)',
                                'rgba(245, 124, 0, 0.7)',
                                'rgba(211, 47, 47, 0.7)',
                                'rgba(123, 31, 162, 0.7)',
                                'rgba(2, 136, 209, 0.7)',
                                'rgba(194, 24, 91, 0.7)',
                                'rgba(0, 137, 123, 0.7)'
                            ],
                            borderWidth: 2,
                            borderColor: 'rgba(26, 58, 26, 0.8)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#c5e1a5',
                                    padding: 15,
                                    font: { size: 11 }
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(26, 58, 26, 0.95)',
                                titleColor: '#c5e1a5',
                                bodyColor: '#aed581',
                                borderColor: '#8bc34a',
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 8
                            }
                        },
                        scales: {
                            r: {
                                grid: {
                                    color: 'rgba(139, 195, 74, 0.2)'
                                },
                                ticks: {
                                    color: '#aed581',
                                    backdropColor: 'transparent'
                                }
                            }
                        }
                    }
                });
            });
    }

    // Play Time Chart
    const playTimeCtx = document.getElementById('playTimeChart');
    if (playTimeCtx) {
        fetch('api/get-playtime-stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error loading playtime stats:', data.error);
                    return;
                }
                new Chart(playTimeCtx, {
                    type: 'radar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Waktu (Menit)',
                            data: data.values,
                            backgroundColor: 'rgba(245, 124, 0, 0.2)',
                            borderColor: chartColors.warning,
                            borderWidth: 3,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: chartColors.warning
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#c5e1a5',
                                    padding: 15,
                                    font: { size: 12 }
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(26, 58, 26, 0.95)',
                                titleColor: '#c5e1a5',
                                bodyColor: '#aed581',
                                borderColor: '#8bc34a',
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 8
                            }
                        },
                        scales: {
                            r: {
                                grid: {
                                    color: 'rgba(139, 195, 74, 0.2)'
                                },
                                ticks: {
                                    color: '#aed581',
                                    backdropColor: 'transparent'
                                },
                                pointLabels: {
                                    color: '#c5e1a5',
                                    font: { size: 11 }
                                }
                            }
                        }
                    }
                });
            });
    }

    // Province Chart
    const provinceCtx = document.getElementById('provinceChart');
    if (provinceCtx) {
        fetch('api/get-province-stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error loading province stats:', data.error);
                    return;
                }
                new Chart(provinceCtx, {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Jumlah Pembelajaran',
                            data: data.values,
                            backgroundColor: 'rgba(123, 31, 162, 0.8)',
                            borderColor: chartColors.purple,
                            borderWidth: 2,
                            borderRadius: 8
                        }]
                    },
                    options: {
                        ...chartOptions,
                        indexAxis: 'y'
                    }
                });
            });
    }

    // Rating Chart
    const ratingCtx = document.getElementById('ratingChart');
    if (ratingCtx) {
        fetch('api/get-rating-stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error loading rating stats:', data.error);
                    return;
                }
                new Chart(ratingCtx, {
                    type: 'pie',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            data: data.values,
                            backgroundColor: [
                                'rgba(211, 47, 47, 0.8)',
                                'rgba(245, 124, 0, 0.8)',
                                'rgba(245, 158, 11, 0.8)',
                                'rgba(124, 179, 66, 0.8)',
                                'rgba(85, 139, 47, 0.8)'
                            ],
                            borderWidth: 3,
                            borderColor: 'rgba(26, 58, 26, 0.8)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#c5e1a5',
                                    padding: 15,
                                    font: { size: 12 }
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(26, 58, 26, 0.95)',
                                titleColor: '#c5e1a5',
                                bodyColor: '#aed581',
                                borderColor: '#8bc34a',
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 8
                            }
                        }
                    }
                });
            });
    }

    // Game Performance Chart
    const gamePerformanceCtx = document.getElementById('gamePerformanceChart');
    if (gamePerformanceCtx) {
        fetch('api/get-game-performance.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error loading game performance:', data.error);
                    return;
                }
                new Chart(gamePerformanceCtx, {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Skor Rata-rata',
                            data: data.avgScores,
                            backgroundColor: 'rgba(85, 139, 47, 0.8)',
                            borderColor: chartColors.primary,
                            borderWidth: 2,
                            borderRadius: 8
                        }, {
                            label: 'Skor Maksimal',
                            data: data.maxScores,
                            backgroundColor: 'rgba(124, 179, 66, 0.8)',
                            borderColor: chartColors.success,
                            borderWidth: 2,
                            borderRadius: 8
                        }, {
                            label: 'Skor Minimal',
                            data: data.minScores,
                            backgroundColor: 'rgba(211, 47, 47, 0.8)',
                            borderColor: chartColors.danger,
                            borderWidth: 2,
                            borderRadius: 8
                        }]
                    },
                    options: chartOptions
                });
            });
    }
});
