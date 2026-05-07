$(function () {
  var salesOverviewEl = document.querySelector("#sales-overview");

  if (salesOverviewEl) {
    // Ambil data dari attribute
    const kelas = JSON.parse(salesOverviewEl.dataset.kelas);
    const semester1 = JSON.parse(salesOverviewEl.dataset.semester1);
    const semester2 = JSON.parse(salesOverviewEl.dataset.semester2);

    var options_nilai_semester = {
      series: [
        { name: "Semester 1", data: semester1 },
        { name: "Semester 2", data: semester2 },
      ],
      chart: {
        type: "bar",
        height: 275,
        toolbar: { show: false },
        foreColor: "#adb0bb",
        fontFamily: "inherit",
      },
      grid: {
        show: false,
        borderColor: "transparent",
        padding: { left: 0, right: 0, bottom: 0 },
      },
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: "25%",
          endingShape: "rounded",
          borderRadius: 5,
        },
      },
      colors: ["var(--bs-primary)", "var(--bs-secondary)"],
      dataLabels: { enabled: false },
      yaxis: {
        show: true,
        min: 70,
        max: 100,
        tickAmount: 3,
      },
      stroke: {
        show: true,
        width: 5,
        lineCap: "butt",
        colors: ["transparent"],
      },
      xaxis: {
        type: "category",
        categories: kelas, // 🔑 pakai data kelas dari controller
        axisBorder: { show: false },
      },
      fill: { opacity: 1 },
      tooltip: { theme: "dark" },
      legend: { show: true },
    };

    new ApexCharts(salesOverviewEl, options_nilai_semester).render();
  }
});
