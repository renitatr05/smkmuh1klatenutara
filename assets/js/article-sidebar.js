document.addEventListener("DOMContentLoaded", () => {
    const articles = Array.from(document.querySelectorAll(".article-card"));

    // ================= TOPICS =================
    const topicWrap = document.getElementById("topicList");
    if (topicWrap) {
        const map = {};
        articles.forEach(a => {
            const topic = a.dataset.topic || "Others";
            map[topic] = (map[topic] || 0) + 1;
        });

        topicWrap.innerHTML = Object.keys(map).map(t =>
            `<div class="flex justify-between p-2 rounded hover:bg-secondary">
                <span>${t}</span>
                <span class="text-xs bg-muted px-2 py-0.5 rounded">${map[t]}</span>
            </div>`
        ).join("");
    }

    // ================= RECENT =================
    const recentWrap = document.getElementById("recentList");
    if (recentWrap) {
        const recent = articles.slice(0,3);
        recentWrap.innerHTML = recent.map(a => {
            const title = a.querySelector("h3")?.innerText || "Tanpa Judul";
            const date  = a.querySelector(".article-date")?.innerText || "-";
            return `<div>
                        <p class="font-medium text-foreground">${title}</p>
                        <p class="text-xs text-muted-foreground">${date}</p>
                    </div>`;
        }).join("");
    }
});
