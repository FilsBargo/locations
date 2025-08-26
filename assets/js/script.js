document.addEventListener("DOMContentLoaded", function () {
  // Initialiser les tooltips Bootstrap
  const tooltipTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
  );
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // Gestion des tableaux avec DataTables
  const tables = document.querySelectorAll("table[data-datatables]");
  tables.forEach((table) => {
    new simpleDatatables.DataTable(table, {
      perPage: 10,
      labels: {
        placeholder: "Rechercher...",
        perPage: "{select} éléments par page",
        noRows: "Aucun élément trouvé",
        info: "Affichage de {start} à {end} sur {rows} éléments",
        noResults: "Aucun résultat correspondant trouvé",
      },
    });
  });

  // Initialiser les graphiques
  const chartElements = document.querySelectorAll(".chart-container");
  chartElements.forEach((element) => {
    const ctx = element.querySelector("canvas").getContext("2d");
    const chartType = element.dataset.chartType || "bar";
    const labels = JSON.parse(element.dataset.labels || "[]");
    const data = JSON.parse(element.dataset.data || "[]");

    new Chart(ctx, {
      type: chartType,
      data: {
        labels: labels,
        datasets: [
          {
            label: element.dataset.label || "Données",
            data: data,
            backgroundColor: getBackgroundColors(chartType, data.length),
            borderColor: getBorderColors(chartType, data.length),
            borderWidth: 1,
          },
        ],
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: "top",
          },
        },
        scales: {
          y: {
            beginAtZero: true,
          },
        },
      },
    });
  });

  // Fonction pour générer des couleurs
  function getBackgroundColors(type, count) {
    const colors = [];
    const hueStep = 360 / count;

    for (let i = 0; i < count; i++) {
      const hue = i * hueStep;
      if (type === "pie" || type === "doughnut") {
        colors.push(`hsl(${hue}, 70%, 60%)`);
      } else {
        colors.push("rgba(52, 152, 219, 0.7)");
      }
    }

    return colors;
  }

  function getBorderColors(type, count) {
    const colors = [];
    const hueStep = 360 / count;

    for (let i = 0; i < count; i++) {
      const hue = i * hueStep;
      if (type === "pie" || type === "doughnut") {
        colors.push(`hsl(${hue}, 70%, 40%)`);
      } else {
        colors.push("rgba(52, 152, 219, 1)");
      }
    }

    return colors;
  }

  // Gestion de l'export Excel
  document.querySelectorAll(".btn-export").forEach((btn) => {
    btn.addEventListener("click", function () {
      const tableId = this.dataset.tableTarget;
      const table = document.getElementById(tableId);

      if (table) {
        const ws = XLSX.utils.table_to_sheet(table);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Feuille1");
        XLSX.writeFile(wb, "export.xlsx");
      }
    });
  });
});
