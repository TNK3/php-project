let barChart = null;
let pieChart = null;

document.getElementById("workDate").addEventListener("change", loadDashboard);
document.getElementById("ring").addEventListener("change", loadDashboard);

function loadDashboard() {
    const date = document.getElementById("workDate").value;
    const ring = document.getElementById("ring").value;
    if (!date) return;

    // KPI DATA
    fetch(`fetch_daily.php?date=${date}&ring=${ring}`)
        .then(res => res.json())
        .then(d => {
            tsd.innerText = d.tsd || 0;
            tar.innerText = d.tar || 0;
            cc.innerText = d.cc || 0;
            chambers.innerText = d.chambers || 0;
            overlap.innerText = d.overlap || 0;
            nonoverlap.innerText = d.non_overlap || 0;
            hdd.innerText = d.hdd || 0;
            ot.innerText = d.ot || 0;
        });

    // CHART DATA (ALL RINGS)
    fetch(`fetch_ring_chart.php?date=${date}`)
        .then(res => res.json())
        .then(drawCharts)
        .catch(err => console.error("Chart fetch error:", err));
}

function drawCharts(data) {
    if (!data || data.length === 0) {
        console.warn("No chart data available");
        return;
    }

    const rings = data.map(r => r.network_ring);
    const tsd = data.map(r => Number(r.tsd));
    const tar = data.map(r => Number(r.tar));
    const cc  = data.map(r => Number(r.cc));

    // Destroy old charts
    if (barChart) barChart.destroy();
    if (pieChart) pieChart.destroy();

    // BAR CHART
    barChart = new Chart(document.getElementById("barChart"), {
        type: "bar",
        data: {
            labels: rings,
            datasets: [
                { label: "TSD", data: tsd, backgroundColor: "#2563eb" },
                { label: "TAR", data: tar, backgroundColor: "#22c55e" },
                { label: "CC",  data: cc,  backgroundColor: "#f59e0b" }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: "top" }
            }
        }
    });

    // PIE CHART (TSD contribution)
    pieChart = new Chart(document.getElementById("pieChart"), {
        type: "pie",
        data: {
            labels: rings,
            datasets: [{
                data: tsd,
                backgroundColor: ["#2563eb", "#9333ea", "#22c55e"]
            }]
        }
    });
}
