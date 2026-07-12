const today = new Date();
today.setHours(0, 0, 0, 0);

const monthLabel = document.getElementById("monthLabel");
const searchInput = document.getElementById("searchInput");

const monthNames = [
  "Januari","Februari","Maret","April","Mei","Juni",
  "Juli","Agustus","September","Oktober","November","Desember"
];

monthLabel.textContent =
  monthNames[today.getMonth()] + " " + today.getFullYear();

const events = scheduleData;

let currentFilter = "today";

searchInput.addEventListener("input", () => {
  render(currentFilter);
});

document.querySelectorAll(".tabs button").forEach(btn => {
  btn.addEventListener("click", () => {
    document.querySelectorAll(".tabs button")
      .forEach(b => b.classList.remove("active"));

    btn.classList.add("active");

    currentFilter = btn.dataset.filter;
    render(currentFilter);
  });
});

render("today");

function render(filter) {
  currentFilter = filter;

  const list = document.getElementById("eventList");
  list.innerHTML = "";

  const keyword = searchInput.value.toLowerCase();

  const activeEvents = [];
  const doneEvents = [];

  events.forEach(e => {
    const d = new Date(e.date);
    d.setHours(0, 0, 0, 0);

    if (!matchFilter(d, filter)) return;

    if (
      keyword &&
      !e.title.toLowerCase().includes(keyword) &&
      !e.division.toLowerCase().includes(keyword) &&
      !e.description.toLowerCase().includes(keyword)
    ) {
      return;
    }

    const status =
      d.getTime() === today.getTime()
        ? "today"
        : d < today
        ? "done"
        : "upcoming";

    const cardHTML = `
      <div class="event-card ${status}">
        <div class="event-date">
          <div class="date-day">${d.getDate()}</div>
          <div class="date-month">
            ${d.toLocaleDateString("id-ID",{month:"short"})}
          </div>
          <div class="date-weekday">
            ${d.toLocaleDateString("id-ID",{weekday:"long"})}
          </div>
        </div>

        <div class="event-content">
          <div class="event-header">
            <h3>${highlight(e.title, keyword)}</h3>
            ${
              status !== "upcoming"
                ? `<span class="status-badge ${status}">
                    ${status === "today" ? "TODAY" : "Selesai"}
                  </span>`
                : ""
            }
          </div>

          <p class="event-time">${e.start} – ${e.end}</p>

          <p class="event-desc">
            ${highlight(e.description, keyword)}
          </p>

          <span class="division-badge">
            ${highlight(e.division, keyword)}
          </span>
        </div>
      </div>
    `;

    if (status === "done") {
      doneEvents.push(cardHTML);
    } else {
      activeEvents.push(cardHTML);
    }
  });

  if (activeEvents.length === 0 && doneEvents.length === 0) {
    list.innerHTML = `<p>Tidak ada kegiatan yang sesuai.</p>`;
    return;
  }

  list.innerHTML =
    activeEvents.join("") +
    doneEvents.join("");
}

function highlight(text, keyword) {
  if (!keyword) return text;

  const regex = new RegExp(`(${keyword})`, "gi");
  return text.replace(regex, `<mark>$1</mark>`);
}

function matchFilter(date, filter) {
  if (filter === "today")
    return date.getTime() === today.getTime();

  if (filter === "week") {
    const start = new Date(today);
    start.setDate(today.getDate() - today.getDay() + 1);

    const end = new Date(start);
    end.setDate(start.getDate() + 6);

    return date >= start && date <= end;
  }

  if (filter === "month") {
    return (
      date.getMonth() === today.getMonth() &&
      date.getFullYear() === today.getFullYear()
    );
  }

  return true;
}