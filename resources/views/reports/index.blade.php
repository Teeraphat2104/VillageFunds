<x-app-layout>
    <x-slot name="header">Financial Reports</x-slot>

    <div x-data="reportsPage()" x-init="init()">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 text-left">
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Portfolio Yield</p>
                <p class="text-2xl font-bold text-gray-900" x-text="formatCurrency(stats.interest_revenue)"></p>
            </div>
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">NPL Ratio</p>
                <p class="text-2xl font-bold text-rose-600" x-text="stats.npl_ratio"></p>
            </div>
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Active Portfolio</p>
                <p class="text-2xl font-bold text-primary-600" x-text="formatCurrency(stats.active_loan_portfolio)"></p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8 text-left">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Capital Growth Trends</h3>
            <div class="h-80">
                <canvas x-ref="reportChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        function reportsPage() {
            return {
                stats: { interest_revenue: 0, npl_ratio: '0%', active_loan_portfolio: 0 },
                chartInstance: null,

                async init() {
                    const res = await fetch('/api/reports/dashboard', {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    this.stats = { ...data.financials, ...data.metrics };
                    this.initChart(data.growth_trends);
                },

                initChart(growthData) {
                    const ctx = this.$refs.reportChart.getContext('2d');
                    this.chartInstance = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: growthData.map(d => d.month).reverse(),
                            datasets: [{
                                label: 'Net Change',
                                data: growthData.map(d => d.net_change).reverse(),
                                backgroundColor: '#3b82f6',
                                borderRadius: 4
                            }]
                        },
                        options: { 
                            responsive: true, 
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: { y: { beginAtZero: true, grid: { color: '#f3f4f6' } }, x: { grid: { display: false } } }
                        }
                    });
                }
            }
        }
    </script>
</x-app-layout>
